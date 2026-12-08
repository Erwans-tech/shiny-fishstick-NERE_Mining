<?php

namespace Tests\Feature;

use App\Models\Partner;
use App\Models\SiteContent;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Partners and careers figures shown on the site come from the admin. */
class PartnersAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware([ThrottleRequests::class, ValidateCsrfToken::class]);
    }

    private function asAdmin(): static
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin-test@nere-mining.bf'],
            ['name' => 'Admin Test', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        return $this->withSession([
            'admin_logged_in' => true, 'admin_id' => $admin->id,
            'admin_role' => 'admin', 'admin_session_renewed' => true,
        ]);
    }

    public function test_migration_moves_the_built_in_partners_to_the_database(): void
    {
        $this->assertDatabaseHas('partners', ['name' => 'État burkinabè', 'name_en' => 'Government of Burkina Faso', 'is_published' => true]);
        $this->assertDatabaseHas('partners', ['name' => 'Chambre des mines du Burkina', 'website_url' => 'https://www.chambredesmines.bf']);
    }

    public function test_home_and_partners_pages_show_only_published_partners_in_both_languages(): void
    {
        Partner::query()->delete();
        Partner::create(['name' => 'Partenaire Deux', 'category' => 'Technique', 'sort_order' => 2, 'is_published' => true]);
        Partner::create(['name' => 'Partenaire Un', 'name_en' => 'Partner One', 'category' => 'Institutionnel', 'category_en' => 'Institutional',
            'website_url' => 'https://example.org', 'logo_path' => 'images/partners/chambre-des-mines-burkina.png', 'sort_order' => 1, 'is_published' => true]);
        Partner::create(['name' => 'Partenaire Masqué', 'is_published' => false]);

        $this->get('/')->assertOk()
            ->assertSeeInOrder(['Partenaire Un', 'Partenaire Deux'])
            ->assertSee('href="https://example.org"', false)
            ->assertDontSee('Partenaire Masqué');

        $this->get('/en')->assertOk()->assertSee('Partner One')->assertSee('Institutional')->assertSee('Partenaire Deux');

        $this->get(route('partners'))->assertOk()
            ->assertSeeInOrder(['Partenaire Un', 'Partenaire Deux'])
            ->assertSee(asset('images/partners/chambre-des-mines-burkina.png'), false)
            ->assertDontSee('Partenaire Masqué')
            ->assertDontSee('NEEMBA');

        $this->get(route('english.partners'))->assertOk()->assertSee('Partner One')->assertDontSee('Partenaire Masqué');
    }

    public function test_home_hides_the_partner_band_when_none_is_published(): void
    {
        Partner::query()->update(['is_published' => false]);

        $this->get('/')->assertOk()->assertDontSee('id="partenaires"', false);
    }

    public function test_admin_creates_and_updates_a_partner_with_english_texts(): void
    {
        Storage::fake(config('filesystems.default'));

        $this->asAdmin()->post(route('admin.partners.store'), [
            'name' => 'Nouveau', 'name_en' => 'New one', 'category' => 'Technique', 'category_en' => 'Technical',
            'website_url' => 'https://example.com', 'is_published' => '1', 'sort_order' => '5',
            'logo' => UploadedFile::fake()->image('logo.png', 200, 100),
        ])->assertRedirect(route('admin.partners.index'));

        $partner = Partner::where('name', 'Nouveau')->firstOrFail();
        $this->assertSame('New one', $partner->name_en);
        $this->assertSame('Technical', $partner->category_en);
        Storage::disk(config('filesystems.default'))->assertExists($partner->logo_path);

        $this->asAdmin()->put(route('admin.partners.update', $partner), [
            'name' => 'Nouveau nom', 'name_en' => '', 'is_published' => '0',
        ])->assertRedirect(route('admin.partners.index'));

        $partner->refresh();
        $this->assertSame('Nouveau nom', $partner->nameFor(true), 'English falls back to French');
        $this->assertFalse($partner->is_published);
        $this->assertNotNull($partner->logo_path, 'Logo is kept when none is sent');

        $this->asAdmin()->get(route('admin.partners.edit', $partner))->assertOk()->assertSee('Nom (anglais)');
    }

    public function test_admin_partner_validation_messages_are_in_french(): void
    {
        $this->asAdmin()->from(route('admin.partners.create'))->post(route('admin.partners.store'), [
            'name' => '', 'website_url' => 'pas-une-adresse',
        ])->assertSessionHasErrors(['name' => 'Le nom du partenaire est obligatoire.', 'website_url']);
    }

    public function test_careers_figures_follow_the_admin_key_figures(): void
    {
        SiteContent::where('section', 'home_stats')->where('key', 'direct-employees')->update(['value_fr' => '420', 'value_en' => '420']);

        $this->get(route('careers'))->assertOk()
            ->assertSee('420 femmes et hommes')
            ->assertDontSee('414 femmes');
    }
}
