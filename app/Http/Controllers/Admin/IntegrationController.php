<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Audit;
use App\Support\IntegrationTester;
use App\Support\Settings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class IntegrationController extends Controller
{
    private const TABS = ['chip', 'r2', 'smtp', 'whatsapp'];

    public function index(Request $request, Settings $settings): Response
    {
        $tab = in_array($request->query('tab'), self::TABS, true) ? $request->query('tab') : 'chip';

        return Inertia::render('Integrations', [
            'tab' => $tab,
            'values' => $settings->values($tab),
            'hasSecret' => $settings->hasSecret($tab),
            'status' => $settings->status($tab),
            'states' => collect(self::TABS)->mapWithKeys(fn (string $service) => [$service => $settings->status($service)['state']]),
        ]);
    }

    public function update(Request $request, Settings $settings, string $service): RedirectResponse
    {
        $this->known($service);

        $secret = Settings::SECRETS[$service];
        $data = $request->validate([
            ...$this->rules($service),
            $secret => [$settings->hasSecret($service) ? 'nullable' : 'required', 'string', 'max:2000'],
        ]);

        if (blank($data[$secret] ?? null)) {
            unset($data[$secret]);

            // Tanpa ini, sesiapa yang boleh mengubah alamat pelayan boleh menghantar kata laluan yang disimpan ke pelayan mereka sendiri.
            if ($service === 'smtp' && $data !== Arr::only($settings->values('smtp'), array_keys($data))) {
                throw ValidationException::withMessages([$secret => __('admin.integrations.password_again')]);
            }
        }

        $changes = $settings->save($service, $data);

        if ($changes) {
            Audit::security('integration_saved', $service, $changes);

            // Webhook milik akaun lama tidak berguna untuk akaun baharu.
            if ($service === 'chip') {
                $settings->forget('chip_webhook');
            }
        }

        Inertia::flash('done', 'saved');

        return back();
    }

    public function test(Request $request, Settings $settings, IntegrationTester $tester, string $service): RedirectResponse
    {
        $this->known($service);
        abort_unless($settings->hasSecret($service), 404);

        [$ok, $detail] = $tester->run($service, $request->user('staff')->email);

        $settings->recordTest($service, $ok, $detail);
        Audit::security('integration_tested', $service, status: $ok ? 'ok' : 'bad');
        Inertia::flash('done', $ok ? 'test_ok' : 'test_failed');

        return back();
    }

    public function destroy(Settings $settings, string $service): RedirectResponse
    {
        $this->known($service);

        $settings->forget($service);

        if ($service === 'chip') {
            $settings->forget('chip_webhook');
        }

        Audit::security('integration_removed', $service, status: 'bad');
        Inertia::flash('done', 'disconnected');

        return back();
    }

    private function known(string $service): void
    {
        abort_unless(in_array($service, self::TABS, true), 404);
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function rules(string $service): array
    {
        return match ($service) {
            'chip' => ['brand_id' => ['required', 'uuid']],
            'r2' => [
                'account_id' => ['required', 'regex:/^[0-9a-f]{32}$/'],
                'bucket' => ['required', 'regex:/^[a-z0-9][a-z0-9-]{1,61}[a-z0-9]$/'],
                'key' => ['required', 'alpha_num:ascii', 'max:128'],
            ],
            'smtp' => [
                'host' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z0-9.-]+$/'],
                'port' => ['required', 'integer:strict', 'between:1,65535'],
                'username' => ['required', 'string', 'max:255'],
            ],
            'whatsapp' => ['phone_id' => ['required', 'regex:/^\d{5,25}$/']],
        };
    }
}
