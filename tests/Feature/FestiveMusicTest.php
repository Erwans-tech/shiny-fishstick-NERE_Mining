<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/** The Independence Day music is offered on public pages until 12 December 2026 only. */
class FestiveMusicTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_music_is_on_public_pages_until_the_12th_included(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-12 23:30:00', 'Africa/Ouagadougou'));

        $this->get('/')->assertOk()->assertSee('id="festive-music"', false)->assertSee('Écouter la musique');
        $this->get('/en')->assertOk()->assertSee('Play the music');
        $this->get(route('contact'))->assertOk()->assertSee('id="festive-music"', false);
    }

    public function test_music_is_gone_from_the_13th(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-13 00:00:01', 'Africa/Ouagadougou'));

        $this->get('/')->assertOk()->assertDontSee('id="festive-music"', false);
        $this->get(route('contact'))->assertOk()->assertDontSee('festive-music-btn', false);
    }

    public function test_team_karma_video_slide_follows_the_flag_slides(): void
    {
        $this->get('/')->assertOk()->assertSeeInOrder([
            'fete-independance-drapeau-video.webp',
            'fete-independance-drapeau.webp',
            'fete-independance-team-karma-video.webp',
        ], false)->assertSee('videos/hero/fete-independance-team-karma.mp4', false);
    }
}
