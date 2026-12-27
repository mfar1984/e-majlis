<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Permissions;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Modul yang belum dibina. Halaman ini hilang satu demi satu apabila modul sebenar siap.
 */
class ModuleController extends Controller
{
    public function __invoke(Request $request, string $module): Response
    {
        $options = Permissions::modules()[$module] ?? null;
        abort_if($options === null || $options['ready'], 404);
        abort_unless($request->user('staff')->allows("$module.view"), 403);

        return Inertia::render('Soon', ['module' => $module, 'icon' => $options['icon']]);
    }
}
