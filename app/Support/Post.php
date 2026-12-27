<?php

namespace App\Support;

use Illuminate\Notifications\Notification;
use Throwable;

/**
 * E-mel kepada pelanggan. Kegagalan pelayan e-mel tidak boleh menggagalkan kerja yang sudah disimpan.
 */
class Post
{
    public static function ready(): bool
    {
        return app()->runningUnitTests() || ! in_array(config('mail.default'), ['log', 'array'], true);
    }

    /**
     * @param  object{email: ?string}  $to  Model dengan Notifiable
     */
    public static function send(object $to, Notification $message): bool
    {
        if (! $to->email || ! self::ready()) {
            return false;
        }

        try {
            $to->notify($message);

            return true;
        } catch (Throwable $error) {
            report($error);

            return false;
        }
    }
}
