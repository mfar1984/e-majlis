<?php

namespace App\Support;

use App\Models\WebhookCall;
use Illuminate\Support\Str;
use Throwable;

/**
 * Memproses satu panggilan webhook yang sudah disahkan. Boleh dijalankan semula dari panel admin.
 */
class ChipWebhook
{
    public function __construct(private readonly Sales $sales) {}

    public function run(WebhookCall $call): void
    {
        if ($call->status === WebhookCall::DONE) {
            return;
        }

        $call->attempts++;

        try {
            $payload = $call->payload;
            $order = match (true) {
                $call->event === 'payment.refunded' => $this->sales->applyRefund($payload),
                str_starts_with($call->event, 'purchase.') => $this->sales->apply($payload),
                default => null,
            };

            $call->order_id = $order?->id;
            $call->status = $order ? WebhookCall::DONE : WebhookCall::IGNORED;
            $call->error = null;
        } catch (Throwable $error) {
            report($error);
            $call->status = WebhookCall::FAILED;
            $call->error = Str::limit($error->getMessage(), 240);
        }

        $call->save();
    }
}
