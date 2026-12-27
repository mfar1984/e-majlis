<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Staff;
use App\Support\CardCatalog;
use App\Support\CardStudio;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class AdminCardsTest extends TestCase
{
    use RefreshDatabase;

    private string $folder;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->folder = sys_get_temp_dir().'/koleksi-kad-panel-'.uniqid();
        $catalog = new CardCatalog(public_path('koleksi-kad'), $this->folder);
        $this->app->instance(CardCatalog::class, $catalog);
        $this->app->instance(CardStudio::class, new CardStudio($catalog, $this->folder));
        $this->actingAs(Staff::factory()->administrator()->create(), 'staff');
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->folder);
        parent::tearDown();
    }

    private function values(string $slug, array $changes = []): array
    {
        return array_replace(app(CardStudio::class)->values($slug), $changes);
    }

    private function newCard(array $changes = []): array
    {
        return $this->values('mawar-senja', [
            'from' => 'mawar-senja', 'code' => '',
            'names' => ['ms' => 'Melati putih', 'en' => 'White jasmine', 'zh' => '白茉莉'],
            'stories' => ['ms' => 'Melati di waktu pagi.', 'en' => 'Jasmine in the morning.', 'zh' => '清晨的茉莉。'],
            'active' => false, ...$changes,
        ]);
    }

    public function test_a_price_change_reaches_the_shop_and_only_that_field_is_stored(): void
    {
        $this->post('/admin/cards/mawar-senja', $this->values('mawar-senja', ['price' => 33]))->assertSessionHasNoErrors();

        $this->get('/kad-digital/mawar-senja')->assertSee('RM33');
        $this->assertSame(['harga' => 33], File::json("$this->folder/mawar-senja/kad.json"));
        $this->assertSame('price', AuditLog::query()->where('event', 'card_updated')->sole()->changes[0]['field']);
        $this->assertNotNull(app(CardCatalog::class)->find('mawar-senja')['motion']);
    }

    public function test_saving_any_shipped_card_unchanged_stores_nothing(): void
    {
        foreach (app(CardCatalog::class)->all()->keys() as $slug) {
            $this->post("/admin/cards/$slug", $this->values($slug))->assertSessionHasNoErrors();
            $this->assertSame([], File::json("$this->folder/$slug/kad.json"), $slug);
        }

        $this->assertDatabaseMissing('audit_logs', ['event' => 'card_updated']);
    }

    public function test_a_new_card_starts_as_a_draft_only_staff_can_preview(): void
    {
        $this->post('/admin/cards', $this->newCard(['cover' => UploadedFile::fake()->image('muka.png', 900, 1700)]))
            ->assertSessionHasNoErrors()->assertRedirect('/admin/cards/melati-putih');

        $card = app(CardCatalog::class)->everything()['melati-putih'];
        $this->assertMatchesRegularExpression('/^BU\d{3}$/', $card['code']);
        $this->assertSame([800, 1480, IMAGETYPE_WEBP], array_slice(getimagesize("$this->folder/melati-putih/depan.webp"), 0, 3));
        $this->assertSame([480, 888], array_slice(getimagesize("$this->folder/melati-putih/kecil.webp"), 0, 2));

        $this->get('/kad-digital')->assertDontSee('Melati putih');
        $this->get('/kad-digital/melati-putih')->assertNotFound();
        $this->get('/kad-digital/melati-putih/tempah')->assertNotFound();

        $preview = $this->get('/admin/cards/melati-putih')->assertOk()->viewData('page')['props']['card']['preview'];
        $this->get($preview)->assertOk()->assertSee('Melati putih');

        $this->post('/admin/cards/melati-putih', $this->values('melati-putih', ['active' => true]))->assertSessionHasNoErrors();
        $this->get('/kad-digital')->assertSee('Melati putih');
        $this->get('/en/kad-digital/melati-putih/tempah')->assertOk()->assertSee('White jasmine');
    }

    public function test_a_new_cover_replaces_the_animation(): void
    {
        $this->post('/admin/cards/mawar-senja', $this->values('mawar-senja', ['cover' => UploadedFile::fake()->image('muka.jpg', 800, 1480)]))->assertSessionHasNoErrors();

        $this->assertNull(app(CardCatalog::class)->find('mawar-senja')['motion']);
        $this->assertFileDoesNotExist("$this->folder/mawar-senja/muka.jpg");
    }

    public function test_bad_input_is_refused(): void
    {
        $this->post('/admin/cards', $this->newCard([
            'code' => 'bu001', 'price' => -1, 'events' => [], 'theme' => 'tiada',
            'colours' => [...app(CardStudio::class)->values('songket')['colours'], 'dinding' => 'red;}body{display:none'],
            'cover' => UploadedFile::fake()->createWithContent('muka.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script/></svg>'),
        ]))->assertSessionHasErrors(['code', 'price', 'events', 'theme', 'colours.dinding', 'cover']);

        $this->assertDirectoryDoesNotExist($this->folder);
    }

    public function test_home_page_designs_stay_published_and_shipped_cards_cannot_be_deleted(): void
    {
        $this->post('/admin/cards/songket', $this->values('songket', ['active' => false]))->assertSessionHasErrors('active');
        $this->post('/admin/cards/wau-bulan', $this->values('wau-bulan', ['active' => false]))->assertSessionHasNoErrors();
        $this->get('/')->assertOk()->assertDontSee('/kad-digital/wau-bulan', false);
        $this->delete('/admin/cards/wau-bulan')->assertNotFound();

        $this->post('/admin/cards', $this->newCard());
        $this->delete('/admin/cards/melati-putih')->assertRedirect('/admin/cards?tab=drafts');
        $this->assertDirectoryDoesNotExist("$this->folder/melati-putih");
    }

    public function test_themes_can_be_added_renamed_and_removed_when_empty(): void
    {
        $this->post('/admin/cards/themes', ['names' => ['ms' => 'Pantai', 'en' => 'Beach', 'zh' => '海滩']])->assertSessionHasNoErrors();
        $this->get('/en/kad-digital')->assertSee('Beach');

        $this->put('/admin/cards/themes/bunga', ['names' => ['ms' => 'Taman', 'en' => 'Garden', 'zh' => '花园']])->assertSessionHasNoErrors();
        $this->get('/en/kad-digital')->assertSee('Garden');
        $this->delete('/admin/cards/themes/bunga')->assertForbidden();

        $this->delete('/admin/cards/themes/pantai')->assertSessionHasNoErrors();
        $this->get('/en/kad-digital')->assertDontSee('Beach');
    }

    public function test_every_tab_opens_and_viewing_does_not_allow_changing(): void
    {
        foreach (['published', 'drafts', 'themes', 'occasions'] as $tab) {
            $this->get("/admin/cards?tab=$tab")->assertInertia(fn (AssertableInertia $page) => $page->component('Cards')->where('tab', $tab));
        }

        $this->actingAs(Staff::factory()->can(['cards.view'])->create(), 'staff');
        $this->get('/admin/cards/songket')->assertOk();
        $this->get('/admin/cards/create')->assertForbidden();
        $this->post('/admin/cards/songket', $this->values('songket'))->assertForbidden();
        $this->post('/admin/cards', $this->newCard())->assertForbidden();
        $this->delete('/admin/cards/songket')->assertForbidden();
        $this->put('/admin/cards/themes/bunga')->assertForbidden();
    }
}
