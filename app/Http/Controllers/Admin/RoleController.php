<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Support\Audit;
use App\Support\Permissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class RoleController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Roles', [
            'total' => count(Permissions::modules()),
            'roles' => Role::query()->withCount('staff')->orderByDesc('is_administrator')->orderBy('name')->get()->map(function (Role $role) {
                $granted = $role->granted();

                return [
                    'id' => $role->id,
                    'name' => $role->name,
                    'locked' => $role->is_administrator,
                    'staff' => $role->staff_count,
                    'modules' => array_values(array_filter(array_keys(Permissions::modules()), fn (string $module) => in_array("$module.view", $granted, true))),
                    'special' => array_values(array_filter(config('admin.special'), fn (string $special) => in_array("special.$special", $granted, true))),
                ];
            }),
        ]);
    }

    public function create(Request $request): Response
    {
        return $this->form($request, null);
    }

    public function edit(Request $request, Role $role): Response
    {
        return $this->form($request, $role);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $role = Role::query()->create($data);

        Audit::activity('role_created', $role->name, Permissions::diff([], $role->permissions));

        Inertia::flash('done', 'saved');

        return to_route('admin.roles');
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        abort_if($role->is_administrator || ! $this->editable($request, $role), 403);

        $data = $this->validated($request, $role);
        $changes = Permissions::diff($role->granted(), $data['permissions']);

        if ($role->name !== $data['name']) {
            array_unshift($changes, ['field' => 'name', 'old' => $role->name, 'new' => $data['name']]);
        }

        $role->update($data);

        if ($changes) {
            Audit::activity('role_updated', $role->name, $changes);
        }

        Inertia::flash('done', 'saved');

        return to_route('admin.roles');
    }

    public function destroy(Request $request, Role $role): RedirectResponse
    {
        abort_if($role->is_administrator || ! $this->editable($request, $role), 403);

        if ($role->staff()->exists()) {
            throw ValidationException::withMessages(['role' => __('admin.roles.in_use')]);
        }

        $role->delete();
        Audit::activity('role_deleted', $role->name, Permissions::diff($role->granted(), []));

        Inertia::flash('done', 'deleted');

        return to_route('admin.roles');
    }

    private function form(Request $request, ?Role $role): Response
    {
        return Inertia::render('RoleForm', [
            'role' => $role ? [
                'id' => $role->id,
                'name' => $role->name,
                'locked' => $role->is_administrator,
                'staff' => $role->staff()->count(),
                'permissions' => $role->granted(),
            ] : null,
            'editable' => $role ? ! $role->is_administrator && $request->user('staff')->allows('roles.edit') && $this->editable($request, $role) : true,
            'grantable' => $request->user('staff')->role->granted(),
            'groups' => collect(config('admin.groups'))->map(fn (array $modules, string $group) => [
                'group' => $group,
                'modules' => collect($modules)->map(fn (array $module, string $key) => ['key' => $key, 'icon' => $module['icon'], 'actions' => $module['actions']])->values(),
            ])->values(),
            'actions' => config('admin.actions'),
            'special' => config('admin.special'),
        ]);
    }

    /**
     * Staf bukan Administrator tidak boleh mengubah kumpulan mereka sendiri atau kumpulan yang lebih berkuasa.
     */
    private function editable(Request $request, Role $role): bool
    {
        $me = $request->user('staff');

        return $me->mayManageRole($role) && ($me->isAdministrator() || ! $me->role->is($role));
    }

    /**
     * @return array{name: string, permissions: array<int, string>}
     */
    private function validated(Request $request, ?Role $role = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60', Rule::unique('roles')->ignore($role)],
            'permissions' => ['present', 'array'],
            'permissions.*' => ['string', Rule::in(Permissions::all())],
        ]);

        $data['permissions'] = Permissions::clean($data['permissions']);
        abort_unless($request->user('staff')->mayGrant($data['permissions']), 403);

        return $data;
    }
}
