<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Song;
use App\Models\SongCategory;
use App\Models\SongLicence;
use App\Support\Audit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SongController extends Controller
{
    private const TABS = ['songs', 'categories', 'licences'];

    public function index(Request $request): Response
    {
        $tab = in_array($request->query('tab'), self::TABS, true) ? $request->query('tab') : 'songs';

        return Inertia::render('Songs', [
            'tab' => $tab,
            'counts' => ['songs' => Song::query()->count(), 'categories' => SongCategory::query()->count(), 'licences' => SongLicence::query()->count()],
            'songs' => $tab === 'songs' ? Song::query()->with(['category', 'licence'])->orderBy('title')->get()->map(fn (Song $song) => [
                'id' => $song->id,
                'title' => $song->title,
                'style' => $song->style,
                'category' => $song->category->name(),
                'categoryId' => $song->song_category_id,
                'licenceId' => $song->song_licence_id,
                'seconds' => $song->seconds,
                'published' => $song->published,
                'licensed' => $song->licence?->valid() ?? false,
                'audio' => route('admin.songs.audio', [$song, 'v' => $song->updated_at->timestamp]),
            ]) : [],
            'categories' => SongCategory::query()->withCount('songs')->get()->map(fn (SongCategory $category) => [
                'id' => $category->id,
                'name' => $category->name(),
                'names' => $category->names,
                'songs' => $category->songs_count,
            ]),
            'licences' => SongLicence::query()->withCount('songs')->orderBy('name')->get()->map(fn (SongLicence $licence) => [
                ...$licence->only(['id', 'name', 'holder', 'reference']),
                'expires_on' => $licence->expires_on?->toDateString(),
                'valid' => $licence->valid(),
                'songs' => $licence->songs_count,
            ]),
            'locales' => array_map(fn (array $locale) => $locale['name'], config('site.locales')),
        ]);
    }

    /**
     * Fail lagu disimpan di luar folder awam, jadi ia tidak boleh dimuat turun melalui pautan terus.
     */
    public function audio(Song $song): BinaryFileResponse
    {
        abort_unless(Storage::disk('local')->exists($song->path), 404);

        return response()->file(Storage::disk('local')->path($song->path), ['Cache-Control' => 'private, max-age=86400']);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, null);
        $song = Song::query()->create([...$data, 'path' => $request->file('audio')->store('lagu', 'local')]);

        Audit::activity('song_created', $song->title);

        return $this->done('saved');
    }

    public function update(Request $request, Song $song): RedirectResponse
    {
        $data = $this->validated($request, $song);
        $before = $this->loggable($song);
        $old = $song->path;

        if ($request->hasFile('audio')) {
            $data['path'] = $request->file('audio')->store('lagu', 'local');
        }

        $song->update($data);
        $changes = Audit::diff($before, $this->loggable($song->fresh()));

        if ($song->path !== $old) {
            Storage::disk('local')->delete($old);
            $changes[] = ['field' => 'audio', 'old' => null, 'new' => $request->file('audio')->getClientOriginalName()];
        }

        if ($changes) {
            Audit::activity('song_updated', $song->title, $changes);
        }

        return $this->done('saved');
    }

    public function destroy(Song $song): RedirectResponse
    {
        $song->delete();
        Storage::disk('local')->delete($song->path);
        Audit::activity('song_deleted', $song->title);

        return $this->done('deleted');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $category = SongCategory::query()->create($this->names($request));
        Audit::activity('song_category_created', $category->names['ms']);

        return $this->done('saved');
    }

    public function updateCategory(Request $request, SongCategory $category): RedirectResponse
    {
        $before = ['name' => implode(', ', $category->names)];
        $category->update($this->names($request));

        if ($changes = Audit::diff($before, ['name' => implode(', ', $category->names)])) {
            Audit::activity('song_category_updated', $category->names['ms'], $changes);
        }

        return $this->done('saved');
    }

    public function destroyCategory(SongCategory $category): RedirectResponse
    {
        return $this->remove($category, 'song_category_deleted', $category->names['ms']);
    }

    public function storeLicence(Request $request): RedirectResponse
    {
        $licence = SongLicence::query()->create($this->licence($request));
        Audit::activity('song_licence_created', $licence->name);

        return $this->done('saved');
    }

    public function updateLicence(Request $request, SongLicence $licence): RedirectResponse
    {
        $fields = ['name', 'holder', 'reference', 'expires_on'];
        $before = array_replace(array_flip($fields), $licence->only($fields), ['expires_on' => $licence->expires_on?->toDateString()]);
        $data = $this->licence($request);
        $licence->update($data);

        if ($changes = Audit::diff($before, $data)) {
            Audit::activity('song_licence_updated', $licence->name, $changes);
        }

        return $this->done('saved');
    }

    public function destroyLicence(SongLicence $licence): RedirectResponse
    {
        return $this->remove($licence, 'song_licence_deleted', $licence->name);
    }

    private function remove(SongCategory|SongLicence $record, string $event, string $name): RedirectResponse
    {
        if ($record->songs()->exists()) {
            throw ValidationException::withMessages(['record' => __('admin.songs.in_use')]);
        }

        $record->delete();
        Audit::activity($event, $name);

        return $this->done('deleted');
    }

    private function done(string $toast): RedirectResponse
    {
        Inertia::flash('done', $toast);

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Song $song): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'style' => ['nullable', 'string', 'max:100'],
            'song_category_id' => ['required', 'exists:song_categories,id'],
            'song_licence_id' => ['nullable', 'exists:song_licences,id'],
            // Pelayar membaca panjang lagu semasa fail dipilih.
            'seconds' => ['required', 'integer', 'between:1,900'],
            'published' => ['required', 'boolean'],
            'audio' => [$song ? 'nullable' : 'required', 'file', 'mimetypes:audio/mpeg,audio/mp4,audio/x-m4a,video/mp4', 'extensions:mp3,m4a', 'max:15360'],
        ]);

        if ($data['published'] && ! SongLicence::query()->find($data['song_licence_id'] ?? null)?->valid()) {
            throw ValidationException::withMessages(['song_licence_id' => __('admin.songs.needs_licence')]);
        }

        return [...$data, 'style' => $data['style'] ?? null, 'song_licence_id' => $data['song_licence_id'] ?? null, 'published' => (bool) $data['published']];
    }

    /**
     * @return array<string, mixed>
     */
    private function loggable(Song $song): array
    {
        return [
            'title' => $song->title,
            'style' => $song->style,
            'song_category_id' => $song->category->names['ms'],
            'song_licence_id' => $song->licence?->name,
            'published' => $song->published,
        ];
    }

    /**
     * @return array{names: array<string, string>}
     */
    private function names(Request $request): array
    {
        return $request->validate(collect(array_keys(config('site.locales')))->mapWithKeys(fn (string $locale) => ["names.$locale" => ['required', 'string', 'max:40']])->all());
    }

    /**
     * @return array<string, string|null>
     */
    private function licence(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'holder' => ['present', 'nullable', 'string', 'max:120'],
            'reference' => ['present', 'nullable', 'string', 'max:200'],
            'expires_on' => ['present', 'nullable', 'date_format:Y-m-d'],
        ]);
    }
}
