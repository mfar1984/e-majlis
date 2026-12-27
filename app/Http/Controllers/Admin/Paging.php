<?php

namespace App\Http\Controllers\Admin;

use Closure;
use Illuminate\Pagination\LengthAwarePaginator;

class Paging
{
    /**
     * Bentuk yang dibaca oleh <Pager> dalam panel.
     *
     * @return array<string, mixed>
     */
    public static function of(LengthAwarePaginator $page, Closure $row): array
    {
        return [
            'rows' => collect($page->items())->map($row),
            'total' => $page->total(),
            'from' => $page->firstItem(),
            'to' => $page->lastItem(),
            'previous' => $page->previousPageUrl(),
            'next' => $page->nextPageUrl(),
        ];
    }
}
