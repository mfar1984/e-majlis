<?php

namespace App\Support;

use Illuminate\Http\Client\Response;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

/**
 * Ujian sebenar bagi setiap sambungan, menggunakan butiran yang disimpan.
 */
class IntegrationTester
{
    /**
     * @return array{0: bool, 1: string|null} Berjaya atau tidak, dan butiran ringkas daripada perkhidmatan itu
     */
    public function run(string $service, string $staffEmail): array
    {
        try {
            return [true, match ($service) {
                'chip' => $this->chip(),
                'r2' => $this->r2(),
                'smtp' => $this->smtp($staffEmail),
                'whatsapp' => $this->whatsapp(),
            }];
        } catch (Throwable $error) {
            return [false, Str::limit($this->withoutSecrets($service, $error->getMessage()), 240)];
        }
    }

    /**
     * Senarai kaedah bayaran memerlukan kunci dan brand yang betul, dan tidak mencipta sebarang bayaran.
     */
    private function chip(): string
    {
        $response = Http::withToken(config('services.chip.secret'))->acceptJson()->timeout(15)
            ->get(config('services.chip.url').'/payment_methods/', ['brand_id' => config('services.chip.brand_id'), 'currency' => 'MYR', 'amount' => 1000]);

        $this->check($response);

        $names = array_values((array) $response->json('names'));
        $methods = $names ?: (array) $response->json('available_payment_methods');

        if ($methods === []) {
            throw new RuntimeException('CHIP: no payment methods are active for this brand.');
        }

        return implode(', ', array_slice(array_filter($methods, 'is_string'), 0, 12));
    }

    /**
     * Tulis, baca dan padam satu fail kecil.
     */
    private function r2(): string
    {
        $disk = Storage::disk('r2');
        $path = 'ujian-sambungan/'.Str::uuid().'.txt';
        $disk->put($path, 'e-majlis');

        try {
            if ($disk->get($path) !== 'e-majlis') {
                throw new RuntimeException('R2: the test file could not be read back.');
            }
        } finally {
            $disk->delete($path);
        }

        return (string) config('filesystems.disks.r2.bucket');
    }

    private function smtp(string $to): string
    {
        Mail::mailer('smtp')->raw(__('admin.mail.test.line', ['site' => config('site.name')]), fn (Message $message) => $message
            ->to($to)
            ->subject(__('admin.mail.test.subject', ['site' => config('site.name')])));

        return $to;
    }

    private function whatsapp(): string
    {
        $response = Http::withToken(config('services.whatsapp.token'))->acceptJson()->timeout(15)
            ->get(config('services.whatsapp.url').'/'.config('services.whatsapp.phone_id'), ['fields' => 'display_phone_number,verified_name']);

        $this->check($response);

        return trim($response->json('verified_name').', '.$response->json('display_phone_number'), ', ');
    }

    private function check(Response $response): void
    {
        if ($response->successful()) {
            return;
        }

        $message = $response->json('error.message') ?? $response->json('__all__.0.message') ?? $response->json('__all__.message') ?? $response->reason();

        throw new RuntimeException('HTTP '.$response->status().': '.(is_string($message) ? $message : ''));
    }

    private function withoutSecrets(string $service, string $message): string
    {
        $secret = (string) config(Settings::FIELDS[$service][Settings::SECRETS[$service]]);

        return $secret === '' ? $message : str_replace([$secret, base64_encode($secret)], '••••', $message);
    }
}
