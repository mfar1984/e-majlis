<?php

namespace App\Models;

use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'phone', 'locale', 'note'])]
class Customer extends Model implements HasLocalePreference
{
    use Notifiable;

    protected function casts(): array
    {
        return ['blocked_at' => 'datetime', 'last_seen_at' => 'datetime'];
    }

    protected function email(): Attribute
    {
        return Attribute::set(fn (?string $email) => mb_strtolower(trim((string) $email)) ?: null);
    }

    protected function phone(): Attribute
    {
        return Attribute::set(self::normalise(...));
    }

    /**
     * Nombor telefon dalam bentuk antarabangsa tanpa +, contohnya 60123456789.
     */
    public static function normalise(?string $phone): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);

        return match (true) {
            $digits === '' => null,
            str_starts_with($digits, '0') => "6$digits",
            default => $digits,
        };
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function payments(): HasManyThrough
    {
        return $this->hasManyThrough(Payment::class, Order::class);
    }

    public function preferredLocale(): string
    {
        return isset(site_locales()[$this->locale]) ? $this->locale : 'ms';
    }
}
