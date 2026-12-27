<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Notifications\TicketReply;
use App\Support\Audit;
use App\Support\People;
use App\Support\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class TicketController extends Controller
{
    private const TABS = [Ticket::NEW, Ticket::REPLIED, Ticket::RESOLVED, Ticket::CORPORATE];

    public function index(Request $request): Response
    {
        $tab = in_array($request->query('tab'), self::TABS, true) ? $request->query('tab') : Ticket::NEW;
        $text = trim((string) $request->string('q'));
        $tickets = $this->tab($tab)->with('firstMessage')->when($text, fn (Builder $query) => $query->search($text));

        // Tiket baru: yang paling lama menunggu di atas. Yang lain: yang terbaru di atas.
        match ($tab) {
            Ticket::NEW => $tickets->orderBy('last_at')->orderBy('id'),
            Ticket::CORPORATE => $tickets->orderByRaw('case status when ? then 0 when ? then 1 else 2 end', [Ticket::NEW, Ticket::REPLIED])->orderByDesc('last_at'),
            default => $tickets->orderByDesc('last_at')->orderByDesc('id'),
        };

        return Inertia::render('Tickets', [
            'tab' => $tab,
            'query' => $text,
            'counts' => collect(self::TABS)->mapWithKeys(fn (string $key) => [$key => $this->tab($key)->count()]),
            'tickets' => Paging::of($tickets->paginate(50)->withQueryString(), self::row(...)),
            'locales' => array_map(fn (array $locale) => $locale['name'], config('site.locales')),
            'kinds' => Ticket::KINDS,
        ]);
    }

    public function customers(Request $request): JsonResponse
    {
        return response()->json(People::search((string) $request->string('q')));
    }

    /**
     * Pertanyaan yang sampai melalui telefon atau WhatsApp, dicatat oleh staf bagi pihak pelanggan.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->merge(['phone' => Customer::normalise($request->input('phone'))]);
        $data = $request->validate([
            'customer_id' => ['nullable', 'integer', Rule::exists('customers', 'id')],
            'name' => ['required_without:customer_id', 'nullable', 'string', 'max:80'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'digits_between:9,15'],
            'locale' => ['required_without:customer_id', 'nullable', Rule::in(array_keys(config('site.locales')))],
            'kind' => ['required', Rule::in(Ticket::KINDS)],
            'subject' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:4000'],
        ]);

        if (isset($data['customer_id'])) {
            $data = [...$data, ...Customer::query()->findOrFail($data['customer_id'])->only(['name', 'email', 'phone', 'locale'])];
        } elseif (! ($data['email'] ?? null) && ! ($data['phone'] ?? null)) {
            return back()->withErrors(['email' => __('admin.customers.contact_needed')]);
        }

        $ticket = Ticket::open([...collect($data)->except('body'), 'staff_id' => $request->user('staff')->id], $data['body']);
        Audit::activity('ticket_created', self::label($ticket));
        Inertia::flash('done', 'saved');

        return to_route('admin.tickets.show', $ticket);
    }

    public function show(Ticket $ticket): Response
    {
        $ticket->load(['customer', 'staff']);

        return Inertia::render('Ticket', [
            'ticket' => [
                ...self::row($ticket),
                ...$ticket->only(['email', 'phone', 'locale']),
                'created' => $ticket->created_at->toIso8601String(),
                'staff' => $ticket->staff?->name,
                'url' => $ticket->url(),
            ],
            'messages' => $ticket->messages()->with('staff')->oldest('id')->get()->map(fn (TicketMessage $message) => [
                'id' => $message->id,
                'fromStaff' => $message->from_staff,
                'name' => $message->from_staff ? $message->staff?->name : $ticket->name,
                'body' => $message->body,
                'emailed' => $message->emailed_at !== null,
                'at' => $message->created_at->toIso8601String(),
            ]),
            'customer' => $ticket->customer ? People::contact($ticket->customer) : null,
            'others' => $ticket->email ? Ticket::query()->where('email', $ticket->email)->whereKeyNot($ticket->id)->latest('last_at')->limit(5)->get()->map(self::row(...)) : [],
            'mail' => Post::ready(),
            'language' => config("site.locales.$ticket->locale.name"),
        ]);
    }

    public function reply(Request $request, Ticket $ticket): RedirectResponse
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:4000']]);
        $message = $ticket->answer($data['body'], $request->user('staff'));
        $sent = Post::send($ticket, new TicketReply($message));

        if ($sent) {
            $message->update(['emailed_at' => now()]);
        }

        Audit::activity('ticket_replied', self::label($ticket));
        Inertia::flash('done', $sent ? 'replied' : 'replied_unsent');

        return back();
    }

    public function resolve(Ticket $ticket): RedirectResponse
    {
        $done = $ticket->status === Ticket::RESOLVED;
        $last = $done ? $ticket->messages()->latest('id')->first() : null;
        $ticket->forceFill(['status' => match (true) {
            ! $done => Ticket::RESOLVED,
            (bool) $last?->from_staff => Ticket::REPLIED,
            default => Ticket::NEW,
        }])->save();
        Audit::activity($done ? 'ticket_reopened' : 'ticket_resolved', self::label($ticket));
        Inertia::flash('done', $done ? 'reopened' : 'resolved');

        return back();
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        $ticket->delete();
        Audit::activity('ticket_deleted', self::label($ticket));
        Inertia::flash('done', 'deleted');

        return to_route('admin.tickets');
    }

    /**
     * @return array<string, mixed>
     */
    public static function row(Ticket $ticket): array
    {
        return [
            ...$ticket->only(['id', 'number', 'kind', 'status', 'subject', 'name']),
            'excerpt' => $ticket->relationLoaded('firstMessage') ? Str::limit(Str::squish((string) $ticket->firstMessage?->body), 120) : null,
            'at' => $ticket->last_at->toIso8601String(),
        ];
    }

    private static function label(Ticket $ticket): string
    {
        return "$ticket->number, $ticket->subject";
    }

    /**
     * @return Builder<Ticket>
     */
    private function tab(string $tab): Builder
    {
        return $tab === Ticket::CORPORATE
            ? Ticket::query()->where('kind', Ticket::CORPORATE)
            : Ticket::query()->where('kind', Ticket::SUPPORT)->where('status', $tab);
    }
}
