<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Support\Audit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Pautan jemputan staf baru. Pautan yang sama digunakan untuk menetapkan semula kata laluan.
 */
class InvitationController extends Controller
{
    public function show(string $token): Response
    {
        $staff = Staff::findByLink($token);

        return Inertia::render('Invitation', [
            'token' => $token,
            'staff' => $staff ? ['name' => $staff->name, 'email' => $staff->email, 'isNew' => $staff->status === Staff::INVITED] : null,
        ]);
    }

    public function store(Request $request, string $token): RedirectResponse
    {
        $staff = Staff::findByLink($token);

        if (! $staff) {
            return redirect()->route('admin.invitation', $token);
        }

        $data = $request->validate(['password' => ['required', 'confirmed', Password::min(10), 'max:72']]);
        $isNew = $staff->status === Staff::INVITED;

        $staff->forceFill([
            'password' => $data['password'],
            'status' => Staff::ACTIVE,
            'invite_token' => null,
            'invite_expires_at' => null,
            'remember_token' => Str::random(60),
        ])->save();

        Auth::guard('staff')->login($staff);
        $request->session()->regenerate();
        Audit::security($isNew ? 'invitation_accepted' : 'password_reset');

        return redirect()->route('admin.overview');
    }
}
