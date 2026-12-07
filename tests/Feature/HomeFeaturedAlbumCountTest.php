<?php

namespace Tests\Feature;

use App\Models\MediaAsset;
use App\Models\PhotoAlbum;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeFeaturedAlbumCountTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_album_card_counts_every_published_photo(): void
    {
        $album = PhotoAlbum::create(['title' => 'JMS 2026', 'is_published' => true]);

        foreach (range(1, 7) as $i) {
            MediaAsset::create([
                'title' => "photo $i", 'type' => 'image', 'placement' => 'gallery',
                'album_id' => $album->id, 'file_path' => "media/p$i.jpg",
                'is_published' => true, 'sort_order' => $i,
            ]);
        }
        // A hidden photo must not be counted
        MediaAsset::create([
            'title' => 'hidden', 'type' => 'image', 'placement' => 'gallery',
            'album_id' => $album->id, 'file_path' => 'media/hidden.jpg', 'is_published' => false,
        ]);

        SiteSetting::set('home_featured_album_id', $album->id);

        $this->get('/')
            ->assertOk()
            ->assertSee('Album · 7 photos')
            ->assertDontSee('Album · 4 photos');

        $this->assertSame(7, $album->fresh()->photo_count);
    }
}
