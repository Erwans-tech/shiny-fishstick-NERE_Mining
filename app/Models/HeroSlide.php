<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class HeroSlide extends Model
{
    protected $fillable = [
        'type',
        'title',
        'caption',
        'lines_fr',
        'lines_en',
        'copy_fr',
        'copy_en',
        'link',
        'image_path',
        'video_url',
        'is_active',
        'show_whole',
        'sort_order',
    ];

    /**
     * Pages a slide can link to: key => [admin label, French route, English route].
     * Any other value of `link` is used as a plain address.
     */
    public const LINKS = [
        'company'        => ['Qui sommes-nous ?', 'company', 'english.company'],
        'karma'          => ['Karma', 'karma', 'english.karma'],
        'projects'       => ['Nos projets', 'projects', 'english.projects'],
        'sustainability' => ['Développement durable', 'sustainability', 'english.sustainability'],
        'news'           => ['Actualités', 'news.index', 'english.news'],
        'gallery'        => ['Médiathèque', 'gallery', 'english.gallery'],
        'reports'        => ['Publications et documents', 'reports', 'english.reports'],
        'careers'        => ['Carrières', 'careers', 'english.careers'],
        'contact'        => ['Contact', 'contact', 'english.contact'],
    ];

    protected function casts(): array
    {
        return [
            'is_active'  => 'boolean',
            'show_whole' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /** Slide de type image ? */
    public function isImage(): bool
    {
        return ($this->type ?? 'image') === 'image';
    }

    /** Slide de type vidéo ? */
    public function isVideo(): bool
    {
        return $this->type === 'video';
    }

    /** Video files the home carousel can play (no sound, in a loop). */
    public const VIDEO_EXTENSIONS = ['mp4', 'webm'];

    public static function isVideoFile(?string $path): bool
    {
        $ext = strtolower(pathinfo(parse_url((string) $path, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION));

        return in_array($ext, ['mp4', 'webm', 'mov', 'm4v'], true);
    }

    /**
     * Shown on the home carousel? Every slide needs a photo; a video slide uses it
     * as the poster while the video loads (and instead of it for reduced motion).
     */
    public function showsOnHome(): bool
    {
        return $this->image_path && ! self::isVideoFile($this->image_path) && $this->url !== '';
    }

    /** Old video slides stored the video where the photo goes and have no poster. */
    public function needsPoster(): bool
    {
        return self::isVideoFile($this->image_path);
    }

    /** Address of the video the home carousel plays, or null. */
    public function getVideoSrcAttribute(): ?string
    {
        $path = trim((string) $this->video_url);
        if (! $this->isVideo() || $path === '' || ! in_array(strtolower(pathinfo(parse_url($path, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION)), self::VIDEO_EXTENSIONS, true)) {
            return null;
        }

        if (preg_match('~^https?://~i', $path)) {
            return $path;
        }

        // Videos shipped with the site (public/videos, public/images)
        if (str_starts_with($path, 'videos/') || str_starts_with($path, 'images/')) {
            return is_file(public_path($path)) ? asset($path) : null;
        }

        $diskName = config('filesystems.default', 'public');
        if (! Storage::disk($diskName)->exists($path)) {
            return null;
        }
        $baseUrl = rtrim((string) config("filesystems.disks.{$diskName}.url", ''), '/');

        return $baseUrl . '/' . ltrim($path, '/');
    }

    /**
     * URL d'embed pour les vidéos YouTube/Vimeo.
     * Retourne null si ce n'est pas une vidéo hébergée.
     */
    public function getEmbedUrlAttribute(): ?string
    {
        if (! $this->isVideo() || ! $this->video_url) {
            return null;
        }

        $url = $this->video_url;

        if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|shorts\/))([A-Za-z0-9_\-]{11})/', $url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1]
                . '?autoplay=1&mute=1&loop=1&playlist=' . $m[1]
                . '&controls=0&showinfo=0&rel=0';
        }

        if (preg_match('/vimeo\.com\/(\d+)/', $url, $m)) {
            return 'https://player.vimeo.com/video/' . $m[1]
                . '?autoplay=1&muted=1&loop=1&background=1';
        }

        return null;
    }

    /**
     * URL publique du média (image ou vidéo locale).
     */
    public function getUrlAttribute(): string
    {
        if (! $this->image_path) {
            return $this->video_url ?? '';
        }

        if (str_starts_with($this->image_path, 'images/')) {
            return url($this->image_path);
        }

        $diskName = config('filesystems.default', 'public');
        $disk = Storage::disk($diskName);
        $path = $this->image_path;

        if ($disk->exists($path)) {
            $diskConfig = config('filesystems.disks');
            $baseUrl = rtrim((string) ($diskConfig[$diskName]['url'] ?? ''), '/');
            return $baseUrl . '/' . ltrim($path, '/');
        }

        return '';
    }

    /**
     * Image used on the home page: the light WebP copy in public/images/hero
     * when one exists for this file, otherwise the uploaded file.
     */
    public function getDisplayUrlAttribute(): string
    {
        if ($this->image_path && ! str_ends_with(strtolower($this->image_path), '.webp')) {
            $webp = 'images/hero/' . pathinfo($this->image_path, PATHINFO_FILENAME) . '.webp';
            if (is_file(public_path($webp))) {
                return asset($webp);
            }
        }

        return $this->url;
    }

    /** Big title lines for a language (English falls back to French). */
    public function linesFor(bool $en): array
    {
        $text = $en ? ($this->lines_en ?: $this->lines_fr) : $this->lines_fr;

        return array_values(array_filter(
            array_map(fn ($line) => self::frenchSpacing(trim($line)), preg_split('/\R/', (string) $text)),
            fn ($line) => $line !== ''
        ));
    }

    /** Keeps "!", "?", ":", ";" and "%" on the same line as the word before them. */
    private static function frenchSpacing(string $text): string
    {
        return preg_replace('/ +([!?:;%»])/u', "\u{00A0}$1", $text);
    }

    /** Card text for a language (English falls back to French). */
    public function copyFor(bool $en): ?string
    {
        $text = $en ? ($this->copy_en ?: $this->copy_fr) : $this->copy_fr;

        return filled($text) ? self::frenchSpacing(trim($text)) : null;
    }

    /** Address the card leads to, in the visitor's language. */
    public function linkFor(bool $en): ?string
    {
        if (blank($this->link)) {
            return null;
        }

        if (isset(self::LINKS[$this->link])) {
            return route(self::LINKS[$this->link][$en ? 2 : 1]);
        }

        return $this->link;
    }

    /** Scope : slides actives triées par ordre d'affichage. */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Slides for the home carousel, in the shape the home view expects.
     * Falls back to the built-in slides when none can be shown.
     */
    public static function forHome(bool $en): Collection
    {
        try {
            $slides = static::active()->get()
                ->filter(fn (self $slide) => $slide->showsOnHome())
                ->map(fn (self $slide) => [
                    'url'   => $slide->display_url,
                    'video' => $slide->video_src,
                    'whole' => (bool) $slide->show_whole,
                    'copy'  => $slide->copyFor($en),
                    'lines' => $slide->linesFor($en),
                    'link'  => $slide->linkFor($en),
                ])
                ->values();
        } catch (\Throwable $e) {
            report($e);
            $slides = collect();
        }

        return $slides->isNotEmpty() ? $slides : static::homeDefaults($en);
    }

    /** Built-in slides, shown only if the admin has no visible image slide. */
    public static function homeDefaults(bool $en): Collection
    {
        $slide = fn (string $file, string $copy, array $lines, string $link) => [
            'url'   => asset("images/hero/{$file}.webp"),
            'video' => null,
            'whole' => false,
            'copy'  => $copy,
            'lines' => $lines,
            'link'  => route(self::LINKS[$link][$en ? 2 : 1]),
        ];

        return collect([
            $slide('7I0F6l1lmLkgswXMdTDm4ayucFaHUgcMJcnzn0im',
                $en ? 'A mining company rooted in the national economy' : 'Une entreprise minière à ancrage national',
                $en ? ['Burkinabè gold group:', 'Néré Mining'] : ['Groupe aurifère burkinabè :', 'Néré Mining'],
                'company'),
            $slide('H7eEolBtJlKwU8I1VCj8iU4g6G0cNthAfc55kopr',
                $en ? 'An operating mine: Riverstone Karma' : 'Une mine en exploitation : Riverstone Karma',
                ['Riverstone', 'Karma'],
                'karma'),
            $slide('UCrXfKr1OeYXovqWbAyM48WdKySdWoGQgpc99SGs',
                $en ? 'Exploration activities and a development portfolio' : "Des activités d'exploration et un portefeuille en développement",
                $en ? ['A portfolio', 'in development'] : ['Un portefeuille', 'en développement'],
                'projects'),
            $slide('Aqlk75ywPYBXsQWFa0Z7pRFKAdLsajbcqDPSY3FV',
                $en ? 'An ambition based on performance, responsibility and shared value creation' : 'Une ambition fondée sur la performance, la responsabilité et la création de valeur partagée',
                $en ? ['Shared', 'value'] : ['Une valeur', 'partagée'],
                'sustainability'),
        ]);
    }
}
