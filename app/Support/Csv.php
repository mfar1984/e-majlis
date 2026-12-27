<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Symfony\Component\HttpFoundation\StreamedResponse;

class Csv
{
    /**
     * @param  array<int, string>  $header
     * @param  iterable<int, array<int, mixed>>  $rows
     */
    public static function download(string $name, array $header, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($header, $rows) {
            $out = fopen('php://output', 'w');
            // BOM supaya Excel membaca nama dalam Unicode dengan betul.
            fwrite($out, "\u{FEFF}");
            fputcsv($out, $header, escape: '');

            foreach ($rows as $row) {
                fputcsv($out, array_map(self::cell(...), $row), escape: '');
            }

            fclose($out);
        }, "$name-".now(config('admin.timezone'))->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Excel menganggap sel yang bermula dengan = + - @ sebagai formula.
     */
    private static function cell(mixed $value): string
    {
        return is_string($value) && preg_match('/^[=+\-@\t\r]/', $value) ? "'$value" : (string) $value;
    }

    public static function time(?\DateTimeInterface $time): string
    {
        return $time ? CarbonImmutable::instance($time)->setTimezone(config('admin.timezone'))->format('Y-m-d H:i:s') : '';
    }
}
