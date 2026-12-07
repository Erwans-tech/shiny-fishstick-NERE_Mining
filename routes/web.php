<?php

use App\Models\News;
use App\Models\ContactMessage;
use App\Models\Certification;
use App\Models\JobOffer;
use App\Models\KarmaDepartment;
use App\Models\MediaAsset;
use App\Models\NewsletterSubscriber;
use App\Models\Partner;
use App\Models\LeadershipMember;
use App\Models\PressDocument;
use App\Models\Report;
use App\Models\SiteContent;
use App\Models\SiteSetting;
use App\Http\Controllers\JobOfferController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Admin\AdminUserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/*
|--------------------------------------------------------------------------
| Helpers
|--------------------------------------------------------------------------
*/

/**
 * Serve uploaded files from public/uploads directory
 */
Route::get('/uploads/gallery/{file}', function ($file) {
    $path = public_path("uploads/gallery/{$file}");

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->file($path, [
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('file', '.*')->name('upload.gallery');

Route::get('/uploads/{file}', function ($file) {
    $path = public_path("uploads/{$file}");

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->file($path, [
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('file', '.*')->name('upload.show');

/**
 * Set locale then render the home view with fresh data.
 */
$homeHandler = function (string $locale) {
    App::setLocale($locale);

    // Album mis en avant sur la page d'accueil (via SiteSetting)
    $featuredAlbum = null;
    try {
        $featuredAlbumId = \App\Models\SiteSetting::get('home_featured_album_id');
        if ($featuredAlbumId) {
            $featuredAlbum = \App\Models\PhotoAlbum::published()
                ->with(['publishedMedia' => function ($query) {
                    $query->where('type', 'image')
                        ->orderBy('sort_order')
                        ->limit(4);
                }])
                ->find($featuredAlbumId);
            
            if ($featuredAlbum && $featuredAlbum->publishedMedia->isNotEmpty()) {
                // Count every published image, not just the 4 loaded for the preview
                $featuredAlbum->photo_count = $featuredAlbum->publishedMedia()->where('type', 'image')->count();
                $featuredAlbum->preview_images = $featuredAlbum->publishedMedia->where('type', 'image')->take(4);
            } else {
                $featuredAlbum = null;
            }
        }
    } catch (\Exception $e) {
        \Log::warning('Featured album not available: ' . $e->getMessage());
    }

    // Limiter les actualités : 3 si album présent, 4 sinon
    $newsLimit = $featuredAlbum ? 3 : 4;
    
    $newsItems = News::published()
        ->latest('published_at')
        ->take($newsLimit)
        ->get();

    if ($newsItems->isEmpty()) {
        $newsItems = \App\Http\Controllers\NewsController::defaultNews($locale);
    }

    $news = $newsItems
        ->map(fn($item) => [
            'id'       => $item->id,
            'slug'     => $item->slug ?? null,
            'date'     => $item->published_at->translatedFormat('d M Y'),
            'category' => $item->category,
            'title'    => $item->title,
            'image'    => $item->image_path
                ? \App\Helpers\StorageHelper::uploadUrl($item->image_path)
                : null,
        ]);

    $partners = Partner::where('is_published', true)->orderBy('sort_order')->get();

    // Slides du carrousel hero  - fallback sur les images statiques si table vide
    $slides = \App\Models\HeroSlide::active()->get();

    // Récupère la description SEO pour la page d'accueil
    $descriptions = config('seo.descriptions')[$locale] ?? [];
    $description = $descriptions['home'] ?? '';

    $homeContents = SiteContent::published()->where('section', 'home_stats')->get();
    $stats = $homeContents->isNotEmpty() ? $homeContents->map(fn($item) => [
        'value' => $item->localized('value', $locale),
        'suffix' => $item->suffix,
        'label' => $item->localized('label', $locale),
        'icon' => $item->icon,
    ])->all() : [
        ['value' => '409', 'suffix' => '', 'label' => $locale === 'en' ? 'Direct employees' : 'Emplois directs', 'icon' => '👥'],
    ];

    return view('home', [
        'locale'   => $locale,
        'description' => $description,
        'stats'    => $stats,
        'homeDescription' => SiteSetting::get('home_description'),
        'news'     => $news,
        'partners' => $partners,
        'slides'   => $slides,
        'featuredAlbum' => $featuredAlbum,
        'videos'   => \Illuminate\Support\Facades\Schema::hasTable('videos') ? \App\Models\Video::forSite()->get() : collect(),
    ]);
};

/**
 * Set locale then render the generic page view.
 */
$page = function (string $locale, string $section, array $extra = []) {
    App::setLocale($locale);

    // Récupère la description SEO
    $descriptions = config('seo.descriptions')[$locale] ?? [];
    $description = $descriptions[$section] ?? '';

    return view('page', array_merge([
        'locale'  => $locale,
        'section' => $section,
        'description' => $description,
        'reports' => $section === 'reports' ? Report::published()->latest('published_at')->get() : collect(),
        'jobs'    => $section === 'careers'  ? JobOffer::open()->latest()->get()                : collect(),
        'karmaDepartments' => in_array($section, ['karma', 'karma-organisation'])
            ? KarmaDepartment::published()->get()
            : collect(),
        'certifications' => $section === 'company-identity'
            ? Certification::active()->ordered()->get()
            : collect(),
        'leadership' => $section === 'company-governance'
            ? LeadershipMember::where('is_published', true)->orderBy('hierarchy_level')->orderBy('sort_order')->get()
            : collect(),
        'historyEvents' => $section === 'company-history' ? SiteContent::published()->where('section', 'history')->get() : collect(),
        'karmaStats' => $section === 'karma' ? SiteContent::published()->where('section', 'karma_stats')->get() : collect(),
        'karmaHistoryEvents' => $section === 'karma' ? SiteContent::published()->where('section', 'karma_history')->get() : collect(),
        'sustainabilityStats' => $section === 'sustainability' ? SiteContent::published()->where('section', 'sustainability_stats')->get() : collect(),
        'ceoMessage' => SiteSetting::get('ceo_message_' . $locale),
    ], $extra));
};

/*
|--------------------------------------------------------------------------
| French routes
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => $homeHandler('fr'))->name('home');

Route::get('/qui-sommes-nous',              fn() => $page('fr', 'company'))->name('company');
Route::get('/qui-sommes-nous/mot-du-pdg',  fn() => $page('fr', 'company-ceo'))->name('company.ceo');
Route::get('/qui-sommes-nous/identite',    fn() => $page('fr', 'company-identity'))->name('company.identity');
Route::get('/qui-sommes-nous/histoire',    fn() => $page('fr', 'company-history'))->name('company.history');
Route::get('/qui-sommes-nous/valeurs',     fn() => $page('fr', 'company-values'))->name('company.values');
Route::get('/qui-sommes-nous/gouvernance', fn() => $page('fr', 'company-governance'))->name('company.governance');
Route::get('/karma',                        fn() => $page('fr', 'karma'))->name('karma');
Route::get('/karma/exploitation',           fn() => $page('fr', 'karma-exploitation'))->name('karma.exploitation');
Route::get('/karma/organisation',           fn() => $page('fr', 'karma-organisation'))->name('karma.organisation');
Route::get('/karma/modele-operationnel',    fn() => $page('fr', 'karma-modele'))->name('karma.modele');
Route::get('/karma/impact',                  fn() => $page('fr', 'karma-impact'))->name('karma.impact');
Route::get('/ressources',                   fn() => redirect()->route('karma.resources'))->name('resources');
Route::get('/reserves',                     fn() => redirect()->route('karma.resources'))->name('reserves');
Route::get('/karma/ressources-reserves',    fn() => $page('fr', 'karma-resources-reserves'))->name('karma.resources');
Route::get('/projets',                      fn() => $page('fr', 'projects'))->name('projects');
Route::get('/projets/projet-cil',           fn() => $page('fr', 'cil-project'))->name('projects.cil');
Route::get('/developpement-durable',        fn() => $page('fr', 'sustainability'))->name('sustainability');
Route::get('/developpement-durable/communautes',   fn() => $page('fr', 'communities'))->name('sustainability.communities');
Route::get('/developpement-durable/environnement', fn() => $page('fr', 'environment'))->name('sustainability.environment');
Route::get('/developpement-durable/sante-securite', fn() => $page('fr', 'hse'))->name('sustainability.hse');
Route::get('/developpement-durable/contenu-local', fn() => $page('fr', 'local-content'))->name('sustainability.local-content');

Route::get('/actualites',         [NewsController::class, 'index'])->name('news.index');
Route::get('/actualites/{news}',  [NewsController::class, 'show'])->name('news.show');

Route::get('/mediatheque', function () {
    App::setLocale('fr');
    $descriptions = config('seo.descriptions')['fr'] ?? [];

    // Récupérer les albums publiés avec leurs images
    try {
        $albums = \App\Models\PhotoAlbum::published()
            ->with(['media' => function ($query) {
                $query->where('is_published', true)
                    ->where('type', 'image')
                    ->orderBy('sort_order')
                    ->limit(4);
            }])
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->get();

        // Ajouter les compteurs et preview manuellement
        $albums->each(function ($album) {
            // Compter toutes les photos publiées
            $allMedia = \App\Models\MediaAsset::where('album_id', $album->id)
                ->where('is_published', true)
                ->where('type', 'image')
                ->count();

            $album->photo_count = $allMedia;
            $album->preview_images = $album->media;
        });
    } catch (\Exception $e) {
        // Table pas encore migrée
        \Log::warning('PhotoAlbum not available: ' . $e->getMessage());
        $albums = collect();
    }

    return view('resources', [
        'locale'    => 'fr',
        'section'   => 'gallery',
        'description' => $descriptions['gallery'] ?? '',
        'partners'  => collect(),
        'media'     => collect(), // Hardcoded in view, no DB dependency
        'albums'    => $albums,
        'documents' => collect(),
    ]);
})->name('gallery');

Route::get('/mediatheque/album/{album}', function (\App\Models\PhotoAlbum $album) {
    App::setLocale('fr');

    // Charger les médias de l'album
    $album->load(['publishedMedia' => function ($query) {
        $query->orderBy('sort_order')->orderBy('created_at', 'desc');
    }]);

    return view('gallery.album', [
        'locale' => 'fr',
        'album'  => $album,
        'en'     => false,
    ]);
})->name('gallery.album');

Route::get('/communiques', function () {
    App::setLocale('fr');
    $descriptions = config('seo.descriptions')['fr'] ?? [];
    return view('resources', [
        'locale'    => 'fr',
        'section'   => 'press',
        'description' => $descriptions['press'] ?? '',
        'partners'  => collect(),
        'media'     => collect(),
        'documents' => PressDocument::whereNotNull('published_at')->latest('published_at')->get(),
    ]);
})->name('press');

Route::get('/contact-presse', fn() => $page('fr', 'press-contact'))->name('press.contact');
Route::get('/publications',   [ReportController::class, 'index'])->name('reports.public');
Route::get('/rapports',       fn() => $page('fr', 'reports'))->name('reports');

Route::get('/partenaires', function () {
    App::setLocale('fr');
    $descriptions = config('seo.descriptions')['fr'] ?? [];

    // FORCE hardcoded partners (no database dependency)
    $partners = collect([
        (object) [
            'id' => 1,
            'name' => 'NEEMBA',
            'category' => 'Partenaire Institutionnel',
            'logo_path' => 'images/partners/neemba-logo.jpeg',
            'website_url' => null,
            'is_published' => true,
        ],
    ]);

    return view('resources', [
        'locale'    => 'fr',
        'section'   => 'partners',
        'description' => $descriptions['partners'] ?? '',
        'partners'  => $partners,
        'media'     => collect(),
        'documents' => collect(),
    ]);
})->name('partners');

Route::get('/carrieres',                  [JobOfferController::class, 'index'])->name('careers');
Route::get('/offres-emploi',              [JobOfferController::class, 'jobs'])->name('jobs.index');
Route::get('/offres-emploi/{job:slug}',   [JobOfferController::class, 'show'])->name('jobs.show');
Route::post('/offres-emploi/{job:slug}/postuler', [JobOfferController::class, 'apply'])->name('jobs.apply')->middleware('throttle:job-apply');
Route::get('/candidature-spontanee',     [JobOfferController::class, 'spontaneous'])->name('spontaneous');
Route::post('/candidature-spontanee',    [JobOfferController::class, 'applySpontaneous'])->name('spontaneous.apply')->middleware('throttle:job-apply');
Route::get('/contact',       fn() => $page('fr', 'contact'))->name('contact');

/* Legacy FR redirects */
Route::get('/entreprise',     fn() => redirect()->route('company', status: 301));
Route::get('/rapports-publics', fn() => redirect()->route('reports.public', status: 301));
Route::get('/presse',         fn() => redirect()->route('press', status: 301));
Route::get('/galerie',        fn() => redirect()->route('gallery', status: 301));

/*
|--------------------------------------------------------------------------
| English routes  /en/...
|--------------------------------------------------------------------------
*/
Route::get('/en', fn() => $homeHandler('en'))->name('english');

Route::get('/en/about',              fn() => $page('en', 'company'))->name('english.company');
Route::get('/en/about/ceo-message', fn() => $page('en', 'company-ceo'))->name('english.company.ceo');
Route::get('/en/about/identity',    fn() => $page('en', 'company-identity'))->name('english.company.identity');
Route::get('/en/about/history',     fn() => $page('en', 'company-history'))->name('english.company.history');
Route::get('/en/about/values',      fn() => $page('en', 'company-values'))->name('english.company.values');
Route::get('/en/about/governance',  fn() => $page('en', 'company-governance'))->name('english.company.governance');
Route::get('/en/karma',              fn() => $page('en', 'karma'))->name('english.karma');
Route::get('/en/karma/exploitation', fn() => $page('en', 'karma-exploitation'))->name('english.karma.exploitation');
Route::get('/en/karma/organisation', fn() => $page('en', 'karma-organisation'))->name('english.karma.organisation');
Route::get('/en/karma/operating-model', fn() => $page('en', 'karma-modele'))->name('english.karma.modele');
Route::get('/en/karma/impact',       fn() => $page('en', 'karma-impact'))->name('english.karma.impact');
Route::get('/en/resources',           fn() => redirect()->route('english.karma.resources'))->name('english.resources');
Route::get('/en/reserves',             fn() => redirect()->route('english.karma.resources'))->name('english.reserves');
Route::get('/en/karma/resources-reserves', fn() => $page('en', 'karma-resources-reserves'))->name('english.karma.resources');
Route::get('/en/projects',           fn() => $page('en', 'projects'))->name('english.projects');
Route::get('/en/projects/cil-project', fn() => $page('en', 'cil-project'))->name('english.projects.cil');
Route::get('/en/sustainability',                       fn() => $page('en', 'sustainability'))->name('english.sustainability');
Route::get('/en/sustainability/communities',    fn() => $page('en', 'communities'))->name('english.communities');
Route::get('/en/sustainability/environment',    fn() => $page('en', 'environment'))->name('english.environment');
Route::get('/en/sustainability/health-safety',  fn() => $page('en', 'hse'))->name('english.hse');
Route::get('/en/sustainability/local-content',  fn() => $page('en', 'local-content'))->name('english.local-content');

Route::get('/en/news',       [NewsController::class, 'indexEn'])->name('english.news');
Route::get('/en/news/{news}', [NewsController::class, 'showEn'])->name('english.news.show');

Route::get('/en/media', function () {
    App::setLocale('en');
    $descriptions = config('seo.descriptions')['en'] ?? [];

    // Récupérer les albums publiés avec leurs images
    try {
        $albums = \App\Models\PhotoAlbum::published()
            ->with(['media' => function ($query) {
                $query->where('is_published', true)
                    ->where('type', 'image')
                    ->orderBy('sort_order')
                    ->limit(4);
            }])
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->get();

        // Ajouter les compteurs et preview manuellement
        $albums->each(function ($album) {
            // Compter toutes les photos publiées
            $allMedia = \App\Models\MediaAsset::where('album_id', $album->id)
                ->where('is_published', true)
                ->where('type', 'image')
                ->count();

            $album->photo_count = $allMedia;
            $album->preview_images = $album->media;
        });
    } catch (\Exception $e) {
        // Table pas encore migrée
        \Log::warning('PhotoAlbum not available: ' . $e->getMessage());
        $albums = collect();
    }

    return view('resources', [
        'locale'    => 'en',
        'section'   => 'gallery',
        'description' => $descriptions['gallery'] ?? '',
        'partners'  => collect(),
        'media'     => collect(), // Hardcoded in view, no DB dependency
        'albums'    => $albums,
        'documents' => collect(),
    ]);
})->name('english.gallery');

Route::get('/en/media/album/{album}', function (\App\Models\PhotoAlbum $album) {
    App::setLocale('en');

    // Charger les médias de l'album
    $album->load(['publishedMedia' => function ($query) {
        $query->orderBy('sort_order')->orderBy('created_at', 'desc');
    }]);

    return view('gallery.album', [
        'locale' => 'en',
        'album'  => $album,
        'en'     => true,
    ]);
})->name('english.gallery.album');

Route::get('/en/partners', function () {
    App::setLocale('en');
    $descriptions = config('seo.descriptions')['en'] ?? [];

    // FORCE hardcoded partners (no database dependency)
    $partners = collect([
        (object) [
            'id' => 1,
            'name' => 'NEEMBA',
            'category' => 'Institutional Partner',
            'logo_path' => 'images/partners/neemba-logo.jpeg',
            'website_url' => null,
            'is_published' => true,
        ],
    ]);

    return view('resources', [
        'locale'    => 'en',
        'section'   => 'partners',
        'description' => $descriptions['partners'] ?? '',
        'partners'  => $partners,
        'media'     => collect(),
        'documents' => collect(),
    ]);
})->name('english.partners');

Route::get('/en/press-releases', function () {
    App::setLocale('en');
    $descriptions = config('seo.descriptions')['en'] ?? [];
    return view('resources', [
        'locale'    => 'en',
        'section'   => 'press',
        'description' => $descriptions['press'] ?? '',
        'partners'  => collect(),
        'media'     => collect(),
        'documents' => PressDocument::whereNotNull('published_at')->latest('published_at')->get(),
    ]);
})->name('english.press');

Route::get('/en/press-contact', fn() => $page('en', 'press-contact'))->name('english.press.contact');
Route::get('/en/publications',  [ReportController::class, 'indexEn'])->name('english.reports');

Route::get('/en/careers',                 [JobOfferController::class, 'indexEn'])->name('english.careers');
Route::get('/en/jobs',                    [JobOfferController::class, 'jobsEn'])->name('english.jobs.index');
Route::get('/en/jobs/{job:slug}',         [JobOfferController::class, 'showEn'])->name('english.jobs.show');
Route::post('/en/jobs/{job:slug}/apply',  [JobOfferController::class, 'apply'])->name('english.jobs.apply')->middleware('throttle:job-apply');
Route::get('/en/spontaneous-application',  [JobOfferController::class, 'spontaneousEn'])->name('english.spontaneous');
Route::post('/en/spontaneous-application', [JobOfferController::class, 'applySpontaneous'])->name('english.spontaneous.apply')->middleware('throttle:job-apply');
Route::get('/en/contact',    fn() => $page('en', 'contact'))->name('english.contact');

/* Legacy EN redirects */
Route::get('/en/company',  fn() => redirect()->route('english.company', status: 301));
Route::get('/en/reports',  fn() => redirect()->route('english.reports', status: 301));

/*
|--------------------------------------------------------------------------
| Forms (POST)  - locale-aware responses
|--------------------------------------------------------------------------
*/
Route::post('/newsletter', function (Request $request) {
    $request->validate(['email' => ['required', 'email', 'max:180']]);
    NewsletterSubscriber::firstOrCreate(
        ['email' => strtolower(trim($request->string('email')->toString()))],
        ['subscribed_at' => now()],
    );
    $msg = App::getLocale() === 'en'
        ? 'Thank you. Your newsletter subscription is confirmed.'
        : 'Merci. Votre inscription à la newsletter est confirmée.';
    return back()->with('success', $msg);
})->name('newsletter.store')->middleware('throttle:newsletter');

Route::post('/en/newsletter', function (Request $request) {
    App::setLocale('en');
    $request->validate(['email' => ['required', 'email', 'max:180']]);
    NewsletterSubscriber::firstOrCreate(
        ['email' => strtolower(trim($request->string('email')->toString()))],
        ['subscribed_at' => now()],
    );
    return back()->with('success', 'Thank you. Your newsletter subscription is confirmed.');
})->name('english.newsletter.store')->middleware('throttle:newsletter');

Route::post('/contact', function (Request $request) {
    // Robots get the normal thank-you message, but nothing is saved or e-mailed
    if (\App\Support\SpamGuard::blocks($request)) {
        return redirect()->back()->with('success', App::getLocale() === 'en'
            ? 'Your message has been received. Our team will reply shortly.'
            : 'Votre message a bien été enregistré. Notre équipe vous répondra prochainement.');
    }

    $data = $request->validate([
        'name'    => ['required', 'string', 'max:120'],
        'email'   => ['required', 'email', 'max:180'],
        'subject' => ['nullable', 'string', 'max:180'],
        'message' => ['required', 'string', 'max:5000'],
        'type'    => ['required', 'string', 'max:60'],
    ]);
    
    $contactMessage = ContactMessage::create($data);
    
    // Envoi automatique vers l'adresse de contact si activé
    $contactEmail = config('mail.contact_address');
    $autoForward = \App\Models\SiteSetting::get('hr_auto_forward_messages', 'true') === 'true';
    
    if ($contactEmail && $autoForward) {
        try {
            \Mail::to($contactEmail)->send(new \App\Mail\ContactMessageNotification($contactMessage));
        } catch (\Exception $e) {
            \Log::error('Erreur envoi e-mail contact: ' . $e->getMessage());
        }
    }
    
    $msg = App::getLocale() === 'en'
        ? 'Your message has been received. Our team will reply shortly.'
        : 'Votre message a bien été enregistré. Notre équipe vous répondra prochainement.';
    return redirect()->back()->with('success', $msg);
})->name('contact.store')->middleware('throttle:contact-form');

Route::post('/en/contact', function (Request $request) {
    App::setLocale('en');
    if (\App\Support\SpamGuard::blocks($request)) {
        return redirect()->route('english.contact')->with('success', 'Your message has been received. Our team will reply shortly.');
    }

    $data = $request->validate([
        'name'    => ['required', 'string', 'max:120'],
        'email'   => ['required', 'email', 'max:180'],
        'subject' => ['nullable', 'string', 'max:180'],
        'message' => ['required', 'string', 'max:5000'],
        'type'    => ['required', 'string', 'max:60'],
    ]);
    
    $contactMessage = ContactMessage::create($data);
    
    // Envoi automatique vers l'adresse de contact si activé
    $contactEmail = config('mail.contact_address');
    $autoForward = \App\Models\SiteSetting::get('hr_auto_forward_messages', 'true') === 'true';
    
    if ($contactEmail && $autoForward) {
        try {
            \Mail::to($contactEmail)->send(new \App\Mail\ContactMessageNotification($contactMessage));
        } catch (\Exception $e) {
            \Log::error('Erreur envoi e-mail contact: ' . $e->getMessage());
        }
    }
    
    return redirect()->route('english.contact')->with('success', 'Your message has been received. Our team will reply shortly.');
})->name('english.contact.store')->middleware('throttle:contact-form');

/*
|--------------------------------------------------------------------------
| SEO
|--------------------------------------------------------------------------
*/
Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');

Route::get('/politique-de-confidentialite', function () {
    App::setLocale('fr');
    return view('legal.privacy-policy', ['locale' => 'fr', 'section' => 'privacy']);
})->name('privacy.policy');

Route::get('/politique-cookies', function () {
    App::setLocale('fr');
    return view('legal.cookies-policy', ['locale' => 'fr', 'section' => 'cookies']);
})->name('cookies.policy');

Route::get('/mentions-legales', function () {
    App::setLocale('fr');
    return view('legal.legal-notice', ['locale' => 'fr', 'section' => 'legal']);
})->name('legal.notice');

Route::get('/en/privacy-policy', function () {
    App::setLocale('en');
    return view('legal.privacy-policy', ['locale' => 'en', 'section' => 'privacy']);
})->name('english.privacy.policy');

Route::get('/en/cookies-policy', function () {
    App::setLocale('en');
    return view('legal.cookies-policy', ['locale' => 'en', 'section' => 'cookies']);
})->name('english.cookies.policy');

Route::get('/en/legal-notice', function () {
    App::setLocale('en');
    return view('legal.legal-notice', ['locale' => 'en', 'section' => 'legal']);
})->name('english.legal.notice');

/*
|--------------------------------------------------------------------------
| Administration  - URL masquée
| Accès : /gestion-nm
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminNewsController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminJobController;
use App\Http\Controllers\Admin\AdminPartnerController;
use App\Http\Controllers\Admin\AdminPressController;
use App\Http\Controllers\Admin\AdminMediaController;
use App\Http\Controllers\Admin\AdminPhotoAlbumController;
use App\Http\Controllers\Admin\AdminMessageController;

// Login / logout
Route::prefix('gestion-nm')->name('admin.')->group(function () {

    Route::get('/',           [AdminLoginController::class, 'showLogin'])->name('login');
    Route::get('/connexion',  [AdminLoginController::class, 'showLogin'])->name('login.form');
    Route::post('/connexion', [AdminLoginController::class, 'login'])->name('login.post');
    Route::post('/deconnexion', [AdminLoginController::class, 'logout'])->name('logout');

    // Routes protégées par le middleware admin.auth
    Route::middleware('admin.auth')->group(function () {

        Route::get('/tableau-de-bord', [AdminDashboardController::class, 'index'])->name('dashboard');

        // ── Admin uniquement ─────────────────────────────────────────────
        Route::middleware('role:admin')->group(function () {
            Route::get('/tableau-de-bord-alt', [AdminDashboardController::class, 'dashboardAlt'])->name('dashboard.alt');

            // Paramètres du site
            Route::get('/parametres', [\App\Http\Controllers\Admin\AdminSiteSettingController::class, 'index'])->name('settings.index');
            Route::post('/parametres', [\App\Http\Controllers\Admin\AdminSiteSettingController::class, 'update'])->name('settings.update');
            Route::post('/parametres/test-email', [\App\Http\Controllers\Admin\AdminSiteSettingController::class, 'sendTestEmail'])->name('settings.test-email');

            // Gestion des utilisateurs
            Route::get('/utilisateurs',                  [\App\Http\Controllers\Admin\AdminUserController::class, 'index'])->name('users.index');
            Route::get('/utilisateurs/creer',            [\App\Http\Controllers\Admin\AdminUserController::class, 'create'])->name('users.create');
            Route::post('/utilisateurs',                 [\App\Http\Controllers\Admin\AdminUserController::class, 'store'])->name('users.store');
            Route::get('/utilisateurs/{user}',           [\App\Http\Controllers\Admin\AdminUserController::class, 'show'])->name('users.show');
            Route::get('/utilisateurs/{user}/modifier',  [\App\Http\Controllers\Admin\AdminUserController::class, 'edit'])->name('users.edit');
            Route::put('/utilisateurs/{user}',           [\App\Http\Controllers\Admin\AdminUserController::class, 'update'])->name('users.update');
            Route::delete('/utilisateurs/{user}',        [\App\Http\Controllers\Admin\AdminUserController::class, 'destroy'])->name('users.destroy');
        });

        // ── Admin + Gérant du site ────────────────────────────────────────
        Route::middleware('role:admin,site_manager')->group(function () {

            // Statistiques et analytics
            Route::get('/statistiques', [\App\Http\Controllers\Admin\AdminAnalyticsController::class, 'index'])->name('analytics.index');
            Route::get('/statistiques/export', [\App\Http\Controllers\Admin\AdminAnalyticsController::class, 'export'])->name('analytics.export');

            // Actualités
            Route::get('/actualites',                 [AdminNewsController::class, 'index'])->name('news.index');
            Route::get('/actualites/creer',           [AdminNewsController::class, 'create'])->name('news.create');
            Route::post('/actualites',                [AdminNewsController::class, 'store'])->name('news.store');
            Route::get('/actualites/{news}/modifier', [AdminNewsController::class, 'edit'])->name('news.edit');
            Route::put('/actualites/{news}',          [AdminNewsController::class, 'update'])->name('news.update');
            Route::delete('/actualites/{news}',       [AdminNewsController::class, 'destroy'])->name('news.destroy');

            // Vidéos
            Route::get('/videos',                   [\App\Http\Controllers\Admin\AdminVideoController::class, 'index'])->name('videos.index');
            Route::get('/videos/creer',             [\App\Http\Controllers\Admin\AdminVideoController::class, 'create'])->name('videos.create');
            Route::post('/videos',                  [\App\Http\Controllers\Admin\AdminVideoController::class, 'store'])->name('videos.store');
            Route::get('/videos/{video}/modifier',  [\App\Http\Controllers\Admin\AdminVideoController::class, 'edit'])->name('videos.edit');
            Route::put('/videos/{video}',           [\App\Http\Controllers\Admin\AdminVideoController::class, 'update'])->name('videos.update');
            Route::delete('/videos/{video}',        [\App\Http\Controllers\Admin\AdminVideoController::class, 'destroy'])->name('videos.destroy');

            // Publications
            Route::get('/publications',                   [AdminReportController::class, 'index'])->name('reports.index');
            Route::get('/publications/creer',             [AdminReportController::class, 'create'])->name('reports.create');
            Route::post('/publications',                  [AdminReportController::class, 'store'])->name('reports.store');
            Route::get('/publications/{report}/modifier', [AdminReportController::class, 'edit'])->name('reports.edit');
            Route::put('/publications/{report}',          [AdminReportController::class, 'update'])->name('reports.update');
            Route::delete('/publications/{report}',       [AdminReportController::class, 'destroy'])->name('reports.destroy');

            // Partenaires
            Route::get('/partenaires',                     [AdminPartnerController::class, 'index'])->name('partners.index');
            Route::get('/partenaires/creer',               [AdminPartnerController::class, 'create'])->name('partners.create');
            Route::post('/partenaires',                    [AdminPartnerController::class, 'store'])->name('partners.store');
            Route::get('/partenaires/{partner}/modifier',  [AdminPartnerController::class, 'edit'])->name('partners.edit');
            Route::put('/partenaires/{partner}',           [AdminPartnerController::class, 'update'])->name('partners.update');
            Route::delete('/partenaires/{partner}',        [AdminPartnerController::class, 'destroy'])->name('partners.destroy');

            // Equipe de direction
            Route::get('/equipe-direction',                        [\App\Http\Controllers\Admin\AdminLeadershipController::class, 'index'])->name('leadership.index');
            Route::get('/equipe-direction/creer',                  [\App\Http\Controllers\Admin\AdminLeadershipController::class, 'create'])->name('leadership.create');
            Route::post('/equipe-direction',                       [\App\Http\Controllers\Admin\AdminLeadershipController::class, 'store'])->name('leadership.store');
            Route::get('/equipe-direction/{leadership}/modifier',  [\App\Http\Controllers\Admin\AdminLeadershipController::class, 'edit'])->name('leadership.edit');
            Route::put('/equipe-direction/{leadership}',           [\App\Http\Controllers\Admin\AdminLeadershipController::class, 'update'])->name('leadership.update');
            Route::delete('/equipe-direction/{leadership}',        [\App\Http\Controllers\Admin\AdminLeadershipController::class, 'destroy'])->name('leadership.destroy');

            // Communiqués de presse
            Route::get('/communiques',                          [AdminPressController::class, 'index'])->name('press.index');
            Route::get('/communiques/creer',                    [AdminPressController::class, 'create'])->name('press.create');
            Route::post('/communiques',                         [AdminPressController::class, 'store'])->name('press.store');
            Route::get('/communiques/{pressDocument}/modifier', [AdminPressController::class, 'edit'])->name('press.edit');
            Route::put('/communiques/{pressDocument}',          [AdminPressController::class, 'update'])->name('press.update');
            Route::delete('/communiques/{pressDocument}',       [AdminPressController::class, 'destroy'])->name('press.destroy');

            // Médiathèque
            Route::get('/media',                  [AdminMediaController::class, 'index'])->name('media.index');
            Route::get('/media/creer',            [AdminMediaController::class, 'create'])->name('media.create');
            Route::get('/media/upload-multiple',  [AdminMediaController::class, 'createBulk'])->name('media.bulk');
            Route::post('/media/upload-multiple', [AdminMediaController::class, 'storeBulk'])->name('media.bulk.store');
            Route::delete('/media/bulk-delete',   [AdminMediaController::class, 'bulkDelete'])->name('media.bulk.delete');
            Route::post('/media',                 [AdminMediaController::class, 'store'])->name('media.store');
            Route::get('/media/{media}/modifier', [AdminMediaController::class, 'edit'])->name('media.edit');
            Route::put('/media/{media}',          [AdminMediaController::class, 'update'])->name('media.update');
            Route::delete('/media/{media}',       [AdminMediaController::class, 'destroy'])->name('media.destroy');

            // Albums Photo
            Route::get('/albums',                  [AdminPhotoAlbumController::class, 'index'])->name('albums.index');
            Route::get('/albums/creer',            [AdminPhotoAlbumController::class, 'create'])->name('albums.create');
            Route::post('/albums',                 [AdminPhotoAlbumController::class, 'store'])->name('albums.store');
            Route::get('/albums/{album}',          [AdminPhotoAlbumController::class, 'show'])->name('albums.show');
            Route::get('/albums/{album}/modifier', [AdminPhotoAlbumController::class, 'edit'])->name('albums.edit');
            Route::put('/albums/{album}',          [AdminPhotoAlbumController::class, 'update'])->name('albums.update');
            Route::delete('/albums/{album}',       [AdminPhotoAlbumController::class, 'destroy'])->name('albums.destroy');

            // Certifications (ISO, EITI, ESG)
            Route::get('/certifications', [\App\Http\Controllers\Admin\AdminCertificationController::class, 'index'])->name('certifications.index');
            Route::get('/certifications/creer', [\App\Http\Controllers\Admin\AdminCertificationController::class, 'create'])->name('certifications.create');
            Route::post('/certifications', [\App\Http\Controllers\Admin\AdminCertificationController::class, 'store'])->name('certifications.store');
            Route::get('/certifications/{certification}/modifier', [\App\Http\Controllers\Admin\AdminCertificationController::class, 'edit'])->name('certifications.edit');
            Route::put('/certifications/{certification}', [\App\Http\Controllers\Admin\AdminCertificationController::class, 'update'])->name('certifications.update');
            Route::delete('/certifications/{certification}', [\App\Http\Controllers\Admin\AdminCertificationController::class, 'destroy'])->name('certifications.destroy');
            Route::post('/certifications/reorder', [\App\Http\Controllers\Admin\AdminCertificationController::class, 'reorder'])->name('certifications.reorder');

            Route::get('/contenu', [\App\Http\Controllers\Admin\AdminSiteContentController::class, 'index'])->name('site-content.index');
            Route::post('/contenu', [\App\Http\Controllers\Admin\AdminSiteContentController::class, 'store'])->name('site-content.store');
            Route::put('/contenu/{siteContent}', [\App\Http\Controllers\Admin\AdminSiteContentController::class, 'update'])->name('site-content.update');
            Route::delete('/contenu/{siteContent}', [\App\Http\Controllers\Admin\AdminSiteContentController::class, 'destroy'])->name('site-content.destroy');

            // Karma → Organigramme
            Route::get('/karma/organigramme',                            [\App\Http\Controllers\Admin\AdminKarmaDepartmentController::class, 'index'])->name('karma-departments.index');
            Route::get('/karma/organigramme/creer',                      [\App\Http\Controllers\Admin\AdminKarmaDepartmentController::class, 'create'])->name('karma-departments.create');
            Route::post('/karma/organigramme',                           [\App\Http\Controllers\Admin\AdminKarmaDepartmentController::class, 'store'])->name('karma-departments.store');
            Route::get('/karma/organigramme/{karmaDepartment}/modifier', [\App\Http\Controllers\Admin\AdminKarmaDepartmentController::class, 'edit'])->name('karma-departments.edit');
            Route::put('/karma/organigramme/{karmaDepartment}',          [\App\Http\Controllers\Admin\AdminKarmaDepartmentController::class, 'update'])->name('karma-departments.update');
            Route::delete('/karma/organigramme/{karmaDepartment}',       [\App\Http\Controllers\Admin\AdminKarmaDepartmentController::class, 'destroy'])->name('karma-departments.destroy');

            // Hero Slideshow (carrousel page d'accueil)
            Route::get('/hero-slideshow',                      [\App\Http\Controllers\Admin\AdminHeroSlideController::class, 'index'])->name('hero.index');
            Route::get('/hero-slideshow/ajouter',              [\App\Http\Controllers\Admin\AdminHeroSlideController::class, 'create'])->name('hero.create');
            Route::post('/hero-slideshow',                     [\App\Http\Controllers\Admin\AdminHeroSlideController::class, 'store'])->name('hero.store');
            Route::get('/hero-slideshow/{heroSlide}/modifier', [\App\Http\Controllers\Admin\AdminHeroSlideController::class, 'edit'])->name('hero.edit');
            Route::put('/hero-slideshow/{heroSlide}',          [\App\Http\Controllers\Admin\AdminHeroSlideController::class, 'update'])->name('hero.update');
            Route::patch('/hero-slideshow/{heroSlide}/toggle', [\App\Http\Controllers\Admin\AdminHeroSlideController::class, 'toggle'])->name('hero.toggle');
            Route::post('/hero-slideshow/reorder',             [\App\Http\Controllers\Admin\AdminHeroSlideController::class, 'reorder'])->name('hero.reorder');
            Route::delete('/hero-slideshow/{heroSlide}',       [\App\Http\Controllers\Admin\AdminHeroSlideController::class, 'destroy'])->name('hero.destroy');
        });

        // ── Admin + RH ────────────────────────────────────────────────────
        Route::middleware('role:admin,hr')->group(function () {

            // Offres d'emploi
            Route::get('/emploi',                  [AdminJobController::class, 'index'])->name('jobs.index');
            Route::get('/emploi/creer',            [AdminJobController::class, 'create'])->name('jobs.create');
            Route::post('/emploi',                 [AdminJobController::class, 'store'])->name('jobs.store');
            Route::get('/emploi/{job}/modifier',   [AdminJobController::class, 'edit'])->name('jobs.edit');
            Route::put('/emploi/{job}',            [AdminJobController::class, 'update'])->name('jobs.update');
            Route::delete('/emploi/{job}',         [AdminJobController::class, 'destroy'])->name('jobs.destroy');

            // Messages de contact
            Route::get('/messages',                    [AdminMessageController::class, 'index'])->name('messages.index');
            Route::get('/messages/{message}',          [AdminMessageController::class, 'show'])->name('messages.show');
            Route::patch('/messages/{message}/status', [AdminMessageController::class, 'updateStatus'])->name('messages.updateStatus');
            Route::delete('/messages/{message}',       [AdminMessageController::class, 'destroy'])->name('messages.destroy');

            // Newsletter abonnés
            Route::get('/newsletter',                   [\App\Http\Controllers\Admin\AdminNewsletterSubscriberController::class, 'index'])->name('newsletter.index');
            Route::get('/newsletter/export',            [\App\Http\Controllers\Admin\AdminNewsletterSubscriberController::class, 'export'])->name('newsletter.export');
            Route::delete('/newsletter/{subscriber}',   [\App\Http\Controllers\Admin\AdminNewsletterSubscriberController::class, 'destroy'])->name('newsletter.destroy');

            // Candidatures
            Route::get('/candidatures',                          [\App\Http\Controllers\Admin\AdminJobApplicationController::class, 'index'])->name('applications.index');
            Route::get('/candidatures/{application}',            [\App\Http\Controllers\Admin\AdminJobApplicationController::class, 'show'])->name('applications.show');
            Route::get('/candidatures/{application}/cv',         [\App\Http\Controllers\Admin\AdminJobApplicationController::class, 'downloadCv'])->name('applications.cv');
            Route::get('/candidatures/{application}/lettre',     [\App\Http\Controllers\Admin\AdminJobApplicationController::class, 'downloadCoverLetter'])->name('applications.cover-letter');
            Route::patch('/candidatures/{application}/statut',   [\App\Http\Controllers\Admin\AdminJobApplicationController::class, 'updateStatus'])->name('applications.status');
            Route::delete('/candidatures/{application}',         [\App\Http\Controllers\Admin\AdminJobApplicationController::class, 'destroy'])->name('applications.destroy');
        }); // end role:admin,hr

    }); // end middleware admin.auth
}); // end prefix gestion-nm
