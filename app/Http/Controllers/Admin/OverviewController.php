<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Staff;
use App\Support\CardCatalog;
use App\Support\Settings;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Ringkasan hanya memaparkan angka sebenar. Widget jualan dan majlis ditambah apabila modulnya siap.
 */
class OverviewController extends Controller
{
    private const DAYS = 14;

    public function __invoke(Request $request, CardCatalog $catalog): Response
    {
        $me = $request->user('staff');
        $cards = $catalog->all();
        $logs = $me->allows('logs.view');

        return Inertia::render('Overview', [
            'cards' => [
                'total' => $cards->count(),
                'min' => $cards->min('price'),
                'max' => $cards->max('price'),
                'themes' => $cards->countBy('theme')->sortDesc()->values(),
                'themeNames' => $cards->countBy('theme')->sortDesc()->keys(),
            ],
            'staff' => $me->allows('users.view') ? [
                'active' => Staff::query()->where('status', Staff::ACTIVE)->count(),
                'invited' => Staff::query()->where('status', Staff::INVITED)->count(),
                'suspended' => Staff::query()->where('status', Staff::SUSPENDED)->count(),
                'recent' => Staff::query()->with('role')->whereNotNull('last_seen_at')->orderByDesc('last_seen_at')->limit(6)->get()
                    ->map(fn (Staff $staff) => ['id' => $staff->id, 'name' => $staff->name, 'role' => $staff->role->name, 'seen' => $staff->last_seen_at->toIso8601String()]),
            ] : null,
            'signins' => $logs ? $this->signins() : null,
            'activity' => $logs ? $this->latest(AuditLog::ACTIVITY) : null,
            'security' => $logs ? $this->latest(AuditLog::SECURITY) : null,
            'setup' => $me->isAdministrator() ? $this->setup($cards->isNotEmpty()) : null,
        ]);
    }

    /**
     * @return array<int, array{date: string, ok: int, bad: int}>
     */
    private function signins(): array
    {
        $today = CarbonImmutable::now(config('admin.timezone'))->startOfDay();
        $days = collect(range(self::DAYS - 1, 0))->map(fn (int $ago) => $today->subDays($ago));

        // Satu pertanyaan sahaja: setiap hari ialah satu lajur bagi setiap hasil.
        $query = AuditLog::query()->toBase()
            ->whereIn('event', ['login', 'invitation_accepted', 'password_reset', 'login_failed', 'login_suspended'])
            ->where('created_at', '>=', $days->first()->utc());

        foreach ($days as $index => $day) {
            foreach (['ok', 'bad'] as $status) {
                $query->selectRaw(
                    "sum(case when status = ? and created_at >= ? and created_at < ? then 1 else 0 end) as {$status}_{$index}",
                    [$status, $day->utc()->toDateTimeString(), $day->addDay()->utc()->toDateTimeString()],
                );
            }
        }

        $row = $query->first();

        return $days->map(fn (CarbonImmutable $day, int $index) => [
            'date' => $day->toDateString(),
            'ok' => (int) $row->{"ok_$index"},
            'bad' => (int) $row->{"bad_$index"},
        ])->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function latest(string $channel): array
    {
        return AuditLog::query()->where('channel', $channel)->orderByDesc('created_at')->orderByDesc('id')->limit(6)->get()
            ->map(LogController::row(...))->all();
    }

    /**
     * Perkara yang mesti siap sebelum sistem dibuka kepada pelanggan.
     *
     * @return array<int, array{key: string, done: bool, link: string}>
     */
    private function setup(bool $hasCards): array
    {
        $company = collect(['company', 'ssm', 'address', 'email', 'whatsapp'])->every(fn (string $key) => filled(config("site.$key")));

        $ok = fn (string $service) => app(Settings::class)->status($service)['state'] === 'connected';

        return [
            ['key' => 'cards', 'done' => $hasCards, 'link' => 'cards'],
            ['key' => 'company', 'done' => $company, 'link' => 'settings?tab=company'],
            ['key' => 'https', 'done' => str_starts_with((string) config('app.url'), 'https://'), 'link' => 'settings'],
            ['key' => 'email', 'done' => $ok('smtp'), 'link' => 'integrations?tab=smtp'],
            ['key' => 'chip', 'done' => $ok('chip'), 'link' => 'integrations'],
            ['key' => 'storage', 'done' => $ok('r2'), 'link' => 'integrations?tab=r2'],
        ];
    }
}
