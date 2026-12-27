<?php

namespace App\Support;

use App\Models\AuditLog;
use App\Models\Staff;
use Illuminate\Support\Facades\Auth;

class Audit
{
    /**
     * Perubahan data: siapa, apa, nilai lama dan nilai baru.
     *
     * @param  array<int, array{field: string, old: mixed, new: mixed}>  $changes
     */
    public static function activity(string $event, ?string $subject = null, array $changes = []): void
    {
        self::write(AuditLog::ACTIVITY, $event, $subject, $changes, null, null);
    }

    /**
     * Medan yang bertukar antara dua keadaan, dalam bentuk yang disimpan dalam log.
     *
     * @param  array<string, mixed>  $before
     * @param  array<string, mixed>  $after
     * @return array<int, array{field: string, old: mixed, new: mixed}>
     */
    public static function diff(array $before, array $after): array
    {
        return collect($after)
            ->filter(fn (mixed $value, string $field) => ($before[$field] ?? null) !== $value)
            ->map(fn (mixed $value, string $field) => ['field' => $field, 'old' => $before[$field] ?? null, 'new' => $value])
            ->values()->all();
    }

    /**
     * Log masuk, kata laluan dan perubahan akses.
     *
     * @param  array<int, array{field: string, old: mixed, new: mixed}>  $changes
     */
    public static function security(string $event, ?string $subject = null, array $changes = [], string $status = 'ok', ?Staff $staff = null): void
    {
        self::write(AuditLog::SECURITY, $event, $subject, $changes, $status, $staff);
    }

    /**
     * @param  array<int, array{field: string, old: mixed, new: mixed}>  $changes
     */
    private static function write(string $channel, string $event, ?string $subject, array $changes, ?string $status, ?Staff $staff): void
    {
        $staff ??= Auth::guard('staff')->user();

        AuditLog::query()->create([
            'channel' => $channel,
            'event' => $event,
            'status' => $status,
            'staff_id' => $staff?->id,
            'actor' => $staff?->name,
            'subject' => $subject,
            'changes' => $changes ?: null,
            'ip' => app()->runningInConsole() && ! app()->runningUnitTests() ? null : request()->ip(),
            'device' => self::device((string) request()->userAgent()),
        ]);
    }

    public static function device(string $agent): ?string
    {
        $first = function (array $names) use ($agent): ?string {
            foreach ($names as $needle => $name) {
                if (str_contains($agent, $needle)) {
                    return $name;
                }
            }

            return null;
        };

        // Turutan penting: Edge dan Opera turut menyebut Chrome, Chrome turut menyebut Safari.
        $browser = $first(['Edg' => 'Edge', 'OPR/' => 'Opera', 'SamsungBrowser' => 'Samsung Internet', 'Firefox' => 'Firefox', 'FxiOS' => 'Firefox', 'CriOS' => 'Chrome', 'Chrome' => 'Chrome', 'Safari' => 'Safari']);
        $system = $first(['iPhone' => 'iPhone', 'iPad' => 'iPad', 'Android' => 'Android', 'Windows' => 'Windows', 'Mac OS X' => 'Mac', 'Linux' => 'Linux']);

        return implode(', ', array_filter([$browser, $system])) ?: null;
    }
}
