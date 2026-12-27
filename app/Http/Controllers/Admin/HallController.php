<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FloorPlan;
use App\Support\Audit;
use App\Support\FloorItems;
use App\Support\Settings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class HallController extends Controller
{
    private const TABS = ['layouts', 'tables', 'markers', 'protocol'];

    public function index(Request $request): Response
    {
        return Inertia::render('Halls', [
            'tab' => in_array($request->query('tab'), self::TABS, true) ? $request->query('tab') : 'layouts',
            'plans' => FloorPlan::query()->orderBy('name')->get(['id', 'name', 'tables', 'seats', 'published', 'items']),
            'floor' => config('site.floor'),
            'markers' => FloorItems::MARKERS,
        ]);
    }

    public function create(Request $request): Response
    {
        $from = FloorPlan::query()->find($request->integer('from'));

        return $this->form(null, ['name' => '', 'published' => false, 'items' => $from?->items ?? []]);
    }

    public function edit(FloorPlan $plan): Response
    {
        return $this->form($plan->id, $plan->only(['name', 'published', 'items']));
    }

    public function store(Request $request): RedirectResponse
    {
        $plan = FloorPlan::query()->create($this->validated($request));
        Audit::activity('hall_created', $plan->name);
        Inertia::flash('done', 'saved');

        return to_route('admin.halls.edit', $plan);
    }

    public function update(Request $request, FloorPlan $plan): RedirectResponse
    {
        $fields = ['name', 'tables', 'seats', 'published'];
        $before = $plan->only($fields);
        $plan->fill($this->validated($request));
        $moved = $plan->isDirty('items');
        $plan->save();
        $changes = Audit::diff($before, $plan->only($fields));

        if ($changes || $moved) {
            Audit::activity('hall_updated', $plan->name, $changes);
        }

        Inertia::flash('done', 'saved');

        return back();
    }

    public function destroy(FloorPlan $plan): RedirectResponse
    {
        $plan->delete();
        Audit::activity('hall_deleted', $plan->name);
        Inertia::flash('done', 'deleted');

        return to_route('admin.halls');
    }

    /**
     * Nilai permulaan yang dipakai semua pelan baharu.
     */
    public function defaults(Request $request, Settings $settings): RedirectResponse
    {
        $data = $request->validate([
            ...collect(FloorItems::SHAPES)->mapWithKeys(fn (string $shape) => ["{$shape}_seats" => ['sometimes', 'required', 'integer:strict', 'between:1,30']]),
            'markers' => ['sometimes', 'array'],
            'markers.*' => ['distinct', Rule::in(FloorItems::MARKERS)],
            'seat_numbers' => ['sometimes', 'required', 'boolean:strict'],
            'lock_reserved' => ['sometimes', 'required', 'boolean:strict'],
        ]);

        if (isset($data['markers'])) {
            $data['markers'] = array_values(array_intersect(FloorItems::MARKERS, $data['markers']));
        }

        if ($changes = $settings->save('floor', $data)) {
            Audit::activity('hall_defaults_updated', null, $changes);
        }

        Inertia::flash('done', 'saved');

        return back();
    }

    /**
     * @param  array<string, mixed>  $values
     */
    private function form(?int $id, array $values): Response
    {
        return Inertia::render('HallForm', ['id' => $id, 'values' => $values, 'floor' => config('site.floor')]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:80'], 'published' => ['required', 'boolean:strict']]);
        $items = FloorItems::validate($request);

        return [...$data, 'items' => $items, ...FloorItems::totals($items)];
    }
}
