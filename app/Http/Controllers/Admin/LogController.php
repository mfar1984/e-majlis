<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Staff;
use App\Support\Audit;
use App\Support\Csv;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LogController extends Controller
{
    public function index(Request $request): Response
    {
        $logs = $this->query($request)->paginate(50)->withQueryString();

        return Inertia::render('Logs', [
            'tab' => $this->channel($request),
            'staffId' => $request->integer('staff') ?: null,
            'staff' => Staff::query()->orderBy('name')->get(['id', 'name']),
            'logs' => collect($logs->items())->map(self::row(...)),
            'total' => $logs->total(),
            'from' => $logs->firstItem(),
            'to' => $logs->lastItem(),
            'previous' => $logs->previousPageUrl(),
            'next' => $logs->nextPageUrl(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $channel = $this->channel($request);
        $query = $this->query($request);
        Audit::security('logs_exported', $channel);

        return Csv::download("log-$channel", ['time', 'staff', 'event', 'subject', 'result', 'changes', 'ip', 'device'], $query->lazy(500)->map(fn (AuditLog $log) => [
            Csv::time($log->created_at), $log->actor, $log->event, $log->subject, $log->status,
            $log->changes ? json_encode($log->changes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '',
            $log->ip, $log->device,
        ]));
    }

    /**
     * @return array<string, mixed>
     */
    public static function row(AuditLog $log): array
    {
        return [
            'id' => $log->id,
            'event' => $log->event,
            'status' => $log->status,
            'actor' => $log->actor,
            'subject' => $log->subject,
            'changes' => $log->changes ?? [],
            'ip' => $log->ip,
            'device' => $log->device,
            'at' => $log->created_at->toIso8601String(),
        ];
    }

    private function channel(Request $request): string
    {
        return $request->query('tab') === AuditLog::SECURITY ? AuditLog::SECURITY : AuditLog::ACTIVITY;
    }

    /**
     * @return Builder<AuditLog>
     */
    private function query(Request $request): Builder
    {
        return AuditLog::query()
            ->where('channel', $this->channel($request))
            ->when($request->integer('staff'), fn (Builder $query, int $staff) => $query->where('staff_id', $staff))
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }
}
