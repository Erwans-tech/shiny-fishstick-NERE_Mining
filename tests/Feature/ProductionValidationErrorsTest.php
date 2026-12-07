<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * In production a form that fails validation used to show the generic 500 page
 * (and nothing was logged). It must go back to the form with the messages.
 */
class ProductionValidationErrorsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->app['env'] = 'production';
        $this->withoutMiddleware([ThrottleRequests::class, ValidateCsrfToken::class]);
    }

    public function test_public_form_errors_go_back_to_the_form(): void
    {
        $this->from('https://localhost/contact')
            ->post('https://localhost/contact', [
                'name' => '',
                'form_ts' => Crypt::encryptString((string) now()->subMinute()->timestamp),
            ])
            ->assertRedirect('https://localhost/contact')
            ->assertSessionHasErrors('name');
    }

    public function test_bulk_upload_names_the_rejected_image(): void
    {
        Storage::fake('public');
        $admin = User::firstOrCreate(
            ['email' => 'admin-test@nere-mining.bf'],
            ['name' => 'Admin Test', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        $files = [
            UploadedFile::fake()->image('&-1.jpg', 800, 600),
            UploadedFile::fake()->create('&-23.jpg', 12000, 'image/jpeg'), // over 10 MB
        ];

        $session = [
            'admin_logged_in' => true, 'admin_id' => $admin->id,
            'admin_role' => 'admin', 'admin_session_renewed' => true,
        ];

        // Plain form: the good image is kept, the refused one is named
        $this->withSession($session)
            ->from('https://localhost/gestion-nm/media/upload-multiple')
            ->post('https://localhost/gestion-nm/media/upload-multiple', ['files' => $files, 'placement' => 'gallery'])
            ->assertRedirect(route('admin.media.index'))
            ->assertSessionHas('success');
        $this->assertStringContainsString('&-23.jpg', implode(' ', session('errors')->all()));
        $this->assertSame(1, \App\Models\MediaAsset::count());

        // Batched page (JSON): same per-image answer
        $this->withSession($session)
            ->postJson('https://localhost/gestion-nm/media/upload-multiple', [
                'files' => [UploadedFile::fake()->image('ok.jpg', 400, 300), UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf')],
                'placement' => 'gallery',
            ])
            ->assertOk()
            ->assertJson(['uploaded' => 1, 'rejected' => ['notes.pdf']]);
        $this->assertSame(2, \App\Models\MediaAsset::count());
    }
}
