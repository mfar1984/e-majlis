<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

/**
 * Koleksi kad digital. Setiap folder dalam public/koleksi-kad ialah satu kad,
 * jadi menambah kad bermaksud menambah folder. Lihat public/koleksi-kad/README.md.
 */
class CardCatalog
{
    public const FONTS = ['klasik', 'skrip', 'anggun', 'moden'];

    public const OPENINGS = ['pintu', 'tirai', 'sampul'];

    public const ENTRANCES = ['mekar', 'tumbuh', 'turun', 'naik', 'kiri', 'kanan', 'pudar', 'lukis', 'pusing', 'lambung', 'diam'];

    public const MOTIONS = ['buai', 'apung', 'hanyut', 'kelip', 'nyala', 'pusing', 'diam'];

    private const COLOURS = [
        'dinding' => 'wall', 'teks' => 'text', 'kertas' => 'paper', 'tulisan' => 'ink', 'garis' => 'line',
        'pintu' => 'door', 'hiasan' => 'foil', 'butang' => 'button', 'atas_butang' => 'on', 'muka' => 'cover',
    ];

    private ?Collection $cards = null;

    private ?array $themes = null;

    public function __construct(private readonly string $path) {}

    /**
     * Semua kad mengikut slug, disusun mengikut kod. Folder yang rosak dilaporkan
     * dalam log dan dilangkau, supaya satu kesilapan tidak menutup seluruh kedai.
     */
    public function all(): Collection
    {
        return $this->cards ??= collect(glob("{$this->path}/*/kad.json"))
            ->mapWithKeys(function (string $file) {
                try {
                    $card = $this->read($file);

                    return [$card['slug'] => $card];
                } catch (Throwable $error) {
                    report($this->problem(basename(dirname($file)), 'dilangkau', $error));

                    return [];
                }
            })
            ->sortBy('code');
    }

    /**
     * Susunan lalai katalog: satu kad daripada setiap tema bergilir-gilir, supaya baris pertama pelbagai.
     */
    public function mixed(): Collection
    {
        return $this->all()->groupBy('theme')
            ->flatMap(fn (Collection $cards) => $cards->sortBy(fn (array $card) => $card['art'] === null)->values()->map(fn (array $card, int $turn) => [...$card, 'turn' => $turn]))
            ->sortBy('turn');
    }

    public function find(string $slug): ?array
    {
        return $this->all()->get($slug);
    }

    /**
     * @param  array<int, string>  $slugs
     */
    public function only(array $slugs): Collection
    {
        return collect($slugs)->map(fn (string $slug) => $this->find($slug))->filter()->keyBy('slug');
    }

    /**
     * Nama tema dalam bahasa semasa, mengikut kunci.
     *
     * @return array<string, string>
     */
    public function themes(): array
    {
        $this->themes ??= json_decode(file_get_contents("{$this->path}/tema.json"), true, flags: JSON_THROW_ON_ERROR);

        return array_map($this->localised(...), $this->themes);
    }

    /**
     * Kad lain yang paling hampir: tema yang sama dahulu, kemudian jenis majlis yang sama.
     */
    public function related(array $card, int $count): Collection
    {
        return $this->all()->except($card['slug'])
            ->sortByDesc(fn (array $other) => ($other['theme'] === $card['theme'] ? 10 : 0) + count(array_intersect($other['events'], $card['events'])))
            ->take($count);
    }

    /**
     * Isi contoh untuk satu kad pada satu suasana (site.events), atau pada majlis yang lebih khusus
     * di bawahnya (site.occasions). Pasangan contoh milik kad kekal untuk semua majlis perkahwinan.
     */
    public function sample(string $event, ?array $card = null, ?string $occasion = null): array
    {
        $preset = config("site.cards.$event");
        $own = $event === ($card['sample']['majlis'] ?? 'wedding') ? ($card['sample'] ?? []) : [];

        if ($occasion && $event !== 'wedding') {
            $own = [];
        }

        $name = $own['nama'] ?? ($occasion && Lang::has("occasions.$occasion.card") ? __("occasions.$occasion.card") : __("events.$event.card"));

        return [
            'event' => $event,
            'design' => $card['slug'] ?? $preset['design'],
            'initials' => $own['singkatan'] ?? $preset['initials'],
            'at' => $preset['at'],
            'image' => $preset['image'],
            'focus' => $preset['focus'],
            'name' => $name,
            'stacked' => str_replace(' & ', "\n&\n", $name),
            'date' => __("events.$event.date"),
            'kind' => match (true) {
                isset($own['jenis']) => $this->localised($own['jenis']),
                $occasion !== null => __("occasions.$occasion"),
                default => __("kad.$event.kind"),
            },
            'by' => $own['oleh'] ?? __("kad.$event.by"),
            ...collect(['host', 'invite', 'venue', 'place'])->mapWithKeys(fn ($part) => [$part => __("kad.$event.$part")]),
            'programme' => collect($preset['times'])->map(fn ($time, $i) => ['time' => $time, 'what' => __("kad.$event.p".($i + 1))])->all(),
        ];
    }

    /**
     * Semua majlis dalam menu, mengikut kunci => suasana.
     *
     * @return array<string, string>
     */
    public function occasions(?array $card = null): array
    {
        $all = array_merge(...array_column(config('site.occasions'), 'items'));

        return $card ? array_filter($all, fn (string $event) => in_array($event, $card['events'], true)) : $all;
    }

    /**
     * Teks muka depan kad bagi setiap majlis yang sesuai, supaya katalog boleh menukarnya apabila ditapis.
     */
    public function faces(array $card): array
    {
        return collect($this->occasions($card))->map(function (string $event, string $occasion) use ($card) {
            $sample = $this->sample($event, $card, $occasion);

            return [
                'kind' => $sample['kind'],
                'name' => $sample[$card['art'] ? 'stacked' : 'name'],
                'date' => $sample['date'],
                'main' => $event === $card['events'][0],
                ...($card['art'] ? [] : ['image' => asset("images/kecil-{$sample['image']}.webp"), 'focus' => $sample['focus']]),
            ];
        })->all();
    }

    /**
     * CSS untuk kad yang diberi: warna dan corak, diikuti gaya.css folder itu jika ada.
     */
    public function css(iterable $cards): string
    {
        return collect($cards)->map(function (array $card) {
            $rules = collect($card['colours'])->map(fn ($value, $name) => "--k-$name:$value")->values()
                ->push("--k-motif:{$card['motif']}", "--k-cut:{$card['cut']}", "--k-top:{$card['space'][0]}%", "--k-bottom:{$card['space'][1]}%")
                ->implode(';');

            return "[data-design='{$card['slug']}']{{$rules}}{$card['css']}";
        })->implode("\n");
    }

    private function read(string $file): array
    {
        $folder = dirname($file);
        $slug = basename($folder);
        $data = json_decode(file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);
        $locales = array_keys(config('site.locales'));

        Validator::make([...$data, 'folder' => $slug], [
            'folder' => 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/',
            'kod' => 'required|string|max:12',
            'harga' => 'required|integer|min:0',
            'tema' => 'required|in:'.implode(',', array_keys($this->themes())),
            'majlis' => 'required|array|min:1',
            'majlis.*' => 'in:'.implode(',', array_keys(config('site.events'))),
            'huruf' => 'required|in:'.implode(',', self::FONTS),
            'bukaan' => 'required|in:'.implode(',', self::OPENINGS),
            'bentuk_gambar' => 'nullable|regex:/^[\d.%rem ]+$/',
            'ruang_tulisan.atas' => 'nullable|integer|between:0,80',
            'ruang_tulisan.bawah' => 'nullable|integer|between:0,80',
            'warna' => 'required|array:'.implode(',', array_keys(self::COLOURS)),
            ...collect(self::COLOURS)->keys()->mapWithKeys(fn ($name) => ["warna.$name" => ($name === 'muka' ? 'nullable' : 'required').'|hex_color']),
            ...collect($locales)->flatMap(fn ($locale) => ["nama.$locale" => 'required|string', "cerita.$locale" => 'required|string']),
        ])->validate();

        $motif = "$folder/corak.svg";
        $style = "$folder/gaya.css";

        return [
            'slug' => $slug,
            'code' => $data['kod'],
            'price' => $data['harga'],
            'names' => $data['nama'],
            'stories' => $data['cerita'],
            'theme' => $data['tema'],
            'events' => $data['majlis'],
            'font' => $data['huruf'],
            'opening' => $data['bukaan'],
            'art' => is_file("$folder/depan.webp") ? $this->asset("$folder/depan.webp") : null,
            'thumb' => is_file("$folder/kecil.webp") ? $this->asset("$folder/kecil.webp") : null,
            'motion' => $this->motion("$folder/gerak", $slug),
            'sample' => $data['contoh'] ?? [],
            'space' => [$data['ruang_tulisan']['atas'] ?? 30, $data['ruang_tulisan']['bawah'] ?? 30],
            'cut' => $data['bentuk_gambar'] ?? '.5rem',
            'colours' => collect(self::COLOURS)->mapWithKeys(fn ($css, $name) => [$css => $data['warna'][$name] ?? $data['warna']['tulisan']])->all(),
            'motif' => is_file($motif) ? 'url("data:image/svg+xml;base64,'.base64_encode(file_get_contents($motif)).'")' : 'none',
            'css' => is_file($style) ? trim(file_get_contents($style)) : '',
        ];
    }

    /**
     * Lapisan yang bergerak pada muka depan, daripada gerak/gerak.json. Folder menyatakan gambar, kedudukan
     * dan masa sahaja; kesan gerakan itu sendiri dikongsi semua kad dalam app.css.
     */
    private function motion(string $folder, string $slug): ?array
    {
        if (! is_file("$folder/gerak.json")) {
            return null;
        }

        try {
            return $this->readMotion($folder);
        } catch (Throwable $error) {
            report($this->problem($slug, 'dipaparkan tanpa gerakan', $error));

            return null;
        }
    }

    private function readMotion(string $folder): array
    {
        $data = json_decode(file_get_contents("$folder/gerak.json"), true, flags: JSON_THROW_ON_ERROR);
        $image = ['regex:/^[a-z0-9-]+\.(webp|png)$/'];

        Validator::make($data, [
            'latar' => ['nullable', ...$image],
            'tulisan' => 'nullable|in:tulis,naik',
            'bahan' => 'required|array',
            'bahan.*.fail' => 'required|array|min:1',
            'bahan.*.fail.*' => $image,
            'bahan.*.paksi' => 'required|array|size:2',
            'bahan.*.paksi.*' => 'numeric',
            'kumpulan' => 'required|array',
            'kumpulan.*.paksi' => 'required|array|size:2',
            'kumpulan.*.paksi.*' => 'numeric',
            'kumpulan.*.buai' => 'required|numeric',
            'kumpulan.*.lapisan' => 'required|array',
            'kumpulan.*.lapisan.*.bahan' => 'required|in:'.implode(',', array_keys($data['bahan'] ?? [])),
            ...collect(['x', 'y', 'lebar', 'putar', 'mula', 'buai'])->mapWithKeys(fn ($field) => ["kumpulan.*.lapisan.*.$field" => 'required|numeric']),
            'kumpulan.*.lapisan.*.masuk' => 'in:'.implode(',', self::ENTRANCES),
            'kumpulan.*.lapisan.*.gerak' => 'in:'.implode(',', self::MOTIONS),
            'kumpulan.*.lapisan.*.masa' => 'numeric|not_in:0',
            'jatuh.arah' => 'in:turun,naik',
            'jatuh.fail' => 'required_with:jatuh|array|min:1',
            'jatuh.fail.*' => $image,
            'jatuh.bilangan' => 'required_with:jatuh|integer|between:1,40',
        ])->validate();

        $link = fn (string $file) => $this->asset("$folder/$file");
        $data['latar'] = isset($data['latar']) ? $link($data['latar']) : null;
        $data['bahan'] = array_map(fn (array $part) => [...$part, 'fail' => array_map($link, $part['fail'])], $data['bahan']);

        if (isset($data['jatuh'])) {
            $data['jatuh']['fail'] = array_map($link, $data['jatuh']['fail']);
        }

        return $data;
    }

    private function problem(string $slug, string $outcome, Throwable $error): RuntimeException
    {
        return new RuntimeException("Kad digital \"$slug\" $outcome: {$error->getMessage()}", previous: $error);
    }

    public function name(array $card): string
    {
        return $this->localised($card['names']);
    }

    public function story(array $card): string
    {
        return $this->localised($card['stories']);
    }

    /**
     * Teks carian: kod dan nama dalam semua bahasa, tema dan jenis majlis.
     */
    public function keywords(array $card): string
    {
        return Str::lower(implode(' ', [
            $card['code'], ...array_values($card['names']), $this->themes()[$card['theme']],
            ...array_map(fn ($occasion) => __("occasions.$occasion"), array_keys($this->occasions($card))),
        ]));
    }

    private function localised(array $text): string
    {
        return $text[app()->getLocale()] ?? $text[config('app.fallback_locale')] ?? reset($text);
    }

    private function asset(string $file): string
    {
        return asset(ltrim(Str::after($file, public_path()), '/')).'?v='.filemtime($file);
    }
}
