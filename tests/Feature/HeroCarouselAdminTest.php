<?php

namespace Tests\Feature;

use App\Models\HeroSlide;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** The home carousel shows what the admin "Carrousel Hero" page manages. */
class HeroCarouselAdminTest extends TestCase
{
    use RefreshDatabase;

    private const PHOTO = 'images/hero/7I0F6l1lmLkgswXMdTDm4ayucFaHUgcMJcnzn0im.webp';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware([ThrottleRequests::class, ValidateCsrfToken::class]);
        // Old migrations seed demo slides; start each test from an empty carousel
        HeroSlide::query()->delete();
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

    private function slide(array $attributes): HeroSlide
    {
        return HeroSlide::create(array_merge([
            'type' => 'image', 'image_path' => self::PHOTO, 'is_active' => true, 'sort_order' => 0,
        ], $attributes));
    }

    public function test_home_shows_the_admin_slides_in_order(): void
    {
        $this->slide(['lines_fr' => "Deuxième\nslide", 'copy_fr' => 'Carte deux', 'link' => 'karma', 'sort_order' => 2]);
        $this->slide(['lines_fr' => 'Première', 'lines_en' => 'First', 'copy_fr' => 'Carte une', 'copy_en' => 'Card one', 'link' => 'https://example.org/x', 'sort_order' => 1]);
        $this->slide(['lines_fr' => 'Slide cachée', 'is_active' => false]);
        $this->slide(['type' => 'video', 'image_path' => 'images/carousel/Video Project 1.mp4', 'lines_fr' => 'Slide vidéo']);

        $this->get('/')->assertOk()
            ->assertSeeInOrder(['Carte une', 'Première', 'Carte deux', 'Deuxième', 'slide'])
            ->assertSee('https://example.org/x', false)
            ->assertSee(route('karma'), false)
            ->assertDontSee('Slide cachée')
            ->assertDontSee('Slide vidéo')
            ->assertDontSee('Une entreprise minière à ancrage national');

        // English: English texts where given, French otherwise, English page links
        $this->get('/en')->assertOk()
            ->assertSeeInOrder(['Card one', 'First', 'Carte deux', 'Deuxième'])
            ->assertSee(route('english.karma'), false);
    }

    public function test_home_falls_back_to_built_in_slides_when_none_is_visible(): void
    {
        $this->slide(['lines_fr' => 'Slide cachée', 'is_active' => false]);

        $this->get('/')->assertOk()->assertSee('Une entreprise minière à ancrage national')->assertDontSee('Slide cachée');
    }

    public function test_admin_adds_a_slide_with_a_light_webp_photo(): void
    {
        Storage::fake('public');

        $this->asAdmin()->post(route('admin.hero.store'), [
            'image' => UploadedFile::fake()->image('jms.jpg', 3200, 1800),
            'lines_fr' => "Jeux miniers\nsportifs",
            'copy_fr' => 'Les JMS 2026 en images',
            'link_choice' => 'gallery',
            'is_active' => '1',
        ])->assertRedirect(route('admin.hero.index'))->assertSessionHasNoErrors();

        $slide = HeroSlide::sole();
        $this->assertSame("Jeux miniers\nsportifs", $slide->lines_fr);
        $this->assertSame('gallery', $slide->link);
        $this->assertTrue($slide->is_active);
        Storage::disk('public')->assertExists($slide->image_path);

        if (function_exists('imagewebp')) {
            $this->assertStringEndsWith('.webp', $slide->image_path);
            $size = getimagesizefromstring(Storage::disk('public')->get($slide->image_path));
            $this->assertSame(2400, $size[0]);
        }

        $this->get('/')->assertSee('Jeux miniers')->assertSee(route('gallery'), false);
    }

    public function test_admin_form_explains_what_is_wrong(): void
    {
        $this->asAdmin()->from(route('admin.hero.create'))
            ->post(route('admin.hero.store'), ['link_choice' => 'custom', 'link_custom' => ''])
            ->assertRedirect(route('admin.hero.create'))
            ->assertSessionHasErrors(['image', 'link_custom']);

        $this->asAdmin()->post(route('admin.hero.store'), [
            'image' => UploadedFile::fake()->image('a.jpg', 800, 450),
            'link_choice' => 'custom', 'link_custom' => 'javascript:alert(1)',
        ])->assertSessionHasErrors('link_custom');

        $this->assertSame(0, HeroSlide::count());
    }

    public function test_editing_texts_keeps_the_photo_and_a_video_slide_needs_a_photo(): void
    {
        $slide = $this->slide(['lines_fr' => 'Ancien titre']);

        $this->asAdmin()->put(route('admin.hero.update', $slide), [
            'lines_fr' => 'Nouveau titre', 'link_choice' => 'custom', 'link_custom' => '/actualites', 'is_active' => '1',
        ])->assertRedirect(route('admin.hero.index'))->assertSessionHasNoErrors();

        $slide->refresh();
        $this->assertSame('Nouveau titre', $slide->lines_fr);
        $this->assertSame('/actualites', $slide->link);
        $this->assertSame(self::PHOTO, $slide->image_path);

        $video = $this->slide(['type' => 'video', 'image_path' => 'images/carousel/Video Project 1.mp4']);
        $this->asAdmin()->put(route('admin.hero.update', $video), ['lines_fr' => 'X'])
            ->assertSessionHasErrors('image');
    }

    public function test_admin_pages_render_and_reorder_saves(): void
    {
        $a = $this->slide(['lines_fr' => 'A', 'sort_order' => 0]);
        $b = $this->slide(['lines_fr' => 'B', 'sort_order' => 1]);
        $this->slide(['type' => 'video', 'image_path' => 'images/carousel/Video Project 1.mp4']);

        $this->asAdmin()->get(route('admin.hero.index'))->assertOk()->assertSee('Non affichée');
        $this->asAdmin()->get(route('admin.hero.create'))->assertOk();
        $this->asAdmin()->get(route('admin.hero.edit', $a))->assertOk()->assertSee('A');

        $this->asAdmin()->postJson(route('admin.hero.reorder'), ['order' => [
            ['id' => $b->id, 'order' => 0], ['id' => $a->id, 'order' => 1],
        ]])->assertOk()->assertJson(['success' => true]);

        $this->assertSame(['B', 'A'], HeroSlide::active()->where('type', 'image')->pluck('lines_fr')->all());
    }

    public function test_video_slide_plays_over_its_poster_on_the_home_page(): void
    {
        $this->slide([
            'type' => 'video', 'image_path' => 'images/hero/fete-independance-team-karma.webp',
            'video_url' => 'videos/hero/fete-independance-11-decembre.mp4', 'copy_fr' => 'Carte vidéo', 'show_whole' => true,
        ]);
        $this->slide(['copy_fr' => 'Carte photo', 'sort_order' => 1]);

        $this->get('/')->assertOk()
            ->assertSee('data-hero-video="' . asset('videos/hero/fete-independance-11-decembre.mp4') . '"', false)
            ->assertSee('is-whole', false)
            ->assertSee('hero-layer-whole', false)
            ->assertSeeInOrder(['Carte vidéo', 'Carte photo']);
    }

    public function test_admin_uploads_and_removes_a_video(): void
    {
        Storage::fake(config('filesystems.default'));
        $disk = Storage::disk(config('filesystems.default'));

        $this->asAdmin()->post(route('admin.hero.store'), [
            'image' => UploadedFile::fake()->image('affiche.jpg', 1920, 1080),
            'video' => UploadedFile::fake()->create('clip.mp4', 2048, 'video/mp4'),
            'copy_fr' => 'Avec vidéo', 'is_active' => '1', 'show_whole' => '1',
        ])->assertRedirect(route('admin.hero.index'))->assertSessionHasNoErrors();

        $slide = HeroSlide::where('copy_fr', 'Avec vidéo')->firstOrFail();
        $this->assertTrue($slide->isVideo());
        $this->assertTrue($slide->show_whole);
        $this->assertStringEndsWith('.mp4', $slide->video_url);
        $disk->assertExists($slide->video_url);
        $this->assertNotNull($slide->video_src);
        $this->asAdmin()->get(route('admin.hero.edit', $slide))->assertOk()->assertSee('Retirer la vidéo');
        $this->asAdmin()->get(route('admin.hero.index'))->assertOk()->assertSee('🎬 Vidéo');

        $video = $slide->video_url;
        $this->asAdmin()->put(route('admin.hero.update', $slide), ['copy_fr' => 'Avec vidéo', 'remove_video' => '1', 'is_active' => '1'])
            ->assertSessionHasNoErrors();
        $slide->refresh();
        $this->assertTrue($slide->isImage());
        $this->assertNull($slide->video_url);
        $disk->assertMissing($video);

        $this->asAdmin()->post(route('admin.hero.store'), [
            'image' => UploadedFile::fake()->image('affiche.jpg', 1200, 800),
            'video' => UploadedFile::fake()->create('clip.avi', 100, 'video/x-msvideo'),
        ])->assertSessionHasErrors(['video' => 'La vidéo doit être un fichier MP4 ou WebM.']);
    }

    public function test_adding_a_poster_to_an_old_video_slide_keeps_the_video(): void
    {
        Storage::fake(config('filesystems.default'));
        $old = $this->slide(['type' => 'video', 'image_path' => 'images/carousel/Video Project 1.mp4']);

        $this->asAdmin()->put(route('admin.hero.update', $old), [
            'image' => UploadedFile::fake()->image('affiche.jpg', 1920, 1080), 'is_active' => '1',
        ])->assertSessionHasNoErrors();

        $old->refresh();
        $this->assertTrue($old->isVideo());
        $this->assertSame('images/carousel/Video Project 1.mp4', $old->video_url);
        $this->assertTrue($old->showsOnHome());
    }
}
