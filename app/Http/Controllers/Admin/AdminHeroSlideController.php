<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use App\Support\HeroImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Home page carousel. Each slide is a photo (optionally with a silent looping
 * video played over it) with a big title, a small linked card and a link, in
 * French and English. The home page reads these slides.
 */
class AdminHeroSlideController extends Controller
{
    public function index()
    {
        $slides = HeroSlide::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.hero.index', compact('slides'));
    }

    public function create()
    {
        return view('admin.hero.form', ['slide' => new HeroSlide(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, new HeroSlide());

        $data['image_path'] = HeroImage::store($request->file('image'));
        $data['type'] = 'image';
        $data['video_url'] = null;
        if ($request->hasFile('video')) {
            $data['type'] = 'video';
            $data['video_url'] = $this->storeVideo($request);
        }
        $data['sort_order'] = (HeroSlide::max('sort_order') ?? -1) + 1;

        HeroSlide::create($data);

        return redirect()->route('admin.hero.index')
            ->with('success', 'Slide ajoutée au carrousel.');
    }

    public function edit(HeroSlide $heroSlide)
    {
        return view('admin.hero.form', ['slide' => $heroSlide]);
    }

    public function update(Request $request, HeroSlide $heroSlide)
    {
        $data = $this->validated($request, $heroSlide);

        $oldFiles = [];

        if ($request->hasFile('image')) {
            $old = $heroSlide->image_path;
            $data['image_path'] = HeroImage::store($request->file('image'));
            if ($heroSlide->needsPoster() && blank($heroSlide->video_url)) {
                // Old video slide: its video was stored where the photo goes; keep it as the video
                $data['type'] = 'video';
                $data['video_url'] = $old;
            } else {
                $oldFiles[] = $old;
            }
        }

        if ($request->hasFile('video')) {
            $oldFiles[] = $data['video_url'] ?? $heroSlide->video_url;
            $data['type'] = 'video';
            $data['video_url'] = $this->storeVideo($request);
        } elseif ($request->boolean('remove_video')) {
            $oldFiles[] = $data['video_url'] ?? $heroSlide->video_url;
            $data['type'] = 'image';
            $data['video_url'] = null;
        }

        $heroSlide->update($data);
        array_map(fn ($path) => $this->deleteFile($path), $oldFiles);

        return redirect()->route('admin.hero.index')
            ->with('success', 'Slide mise à jour.');
    }

    public function toggle(HeroSlide $heroSlide)
    {
        $heroSlide->update(['is_active' => ! $heroSlide->is_active]);

        return redirect()->route('admin.hero.index')
            ->with('success', $heroSlide->is_active ? 'Slide visible sur le site.' : 'Slide masquée.');
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'order'         => ['required', 'array'],
            'order.*.id'    => ['required', 'integer', 'exists:hero_slides,id'],
            'order.*.order' => ['required', 'integer', 'min:0'],
        ]);

        foreach ($request->input('order') as $item) {
            HeroSlide::where('id', $item['id'])->update(['sort_order' => $item['order']]);
        }

        return response()->json(['success' => true]);
    }

    public function destroy(HeroSlide $heroSlide)
    {
        $this->deleteFile($heroSlide->image_path);
        $this->deleteFile($heroSlide->video_url);
        $heroSlide->delete();

        return redirect()->route('admin.hero.index')
            ->with('success', 'Slide supprimée du carrousel.');
    }

    /** Validates the form and returns the slide fields to save. */
    private function validated(Request $request, HeroSlide $slide): array
    {
        // A photo is needed for a new slide, or to replace a video slide
        // (the carousel only shows photos).
        $needsImage = ! $slide->exists || ! $slide->showsOnHome();

        $request->validate([
            'image'       => [$needsImage ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:15360'],
            'video'       => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'mimes:mp4,webm', 'max:81920'],
            'remove_video' => ['nullable', 'boolean'],
            'title'       => ['nullable', 'string', 'max:160'],
            'lines_fr'    => ['nullable', 'string', 'max:160'],
            'lines_en'    => ['nullable', 'string', 'max:160'],
            'copy_fr'     => ['nullable', 'string', 'max:200'],
            'copy_en'     => ['nullable', 'string', 'max:200'],
            'link_choice' => ['nullable', Rule::in(array_merge(array_keys(HeroSlide::LINKS), ['custom']))],
            'link_custom' => ['nullable', 'required_if:link_choice,custom', 'max:255', 'regex:~^(https?://|/)\S*$~i'],
            'is_active'   => ['nullable', 'boolean'],
            'show_whole'  => ['nullable', 'boolean'],
        ], [
            'image.required'          => 'Choisissez une photo pour cette slide.',
            'image.image'             => 'Le fichier choisi n’est pas une image lisible.',
            'image.mimes'             => 'La photo doit être en JPG, PNG ou WebP.',
            'image.max'               => 'La photo ne doit pas dépasser 15 Mo.',
            'video.mimetypes'         => 'La vidéo doit être un fichier MP4 ou WebM.',
            'video.mimes'             => 'La vidéo doit être un fichier MP4 ou WebM.',
            'video.max'               => 'La vidéo ne doit pas dépasser 80 Mo.',
            'link_custom.required_if' => 'Indiquez l’adresse du lien.',
            'link_custom.regex'       => 'L’adresse doit commencer par https:// ou par / (page du site).',
        ], [
            'lines_fr' => 'grand titre (français)',
            'lines_en' => 'grand titre (anglais)',
            'copy_fr'  => 'texte de la carte (français)',
            'copy_en'  => 'texte de la carte (anglais)',
        ]);

        $choice = $request->input('link_choice');

        return [
            'title'     => $request->input('title'),
            'lines_fr'  => $this->clean($request->input('lines_fr')),
            'lines_en'  => $this->clean($request->input('lines_en')),
            'copy_fr'   => $this->clean($request->input('copy_fr')),
            'copy_en'   => $this->clean($request->input('copy_en')),
            'link'      => $choice === 'custom' ? trim((string) $request->input('link_custom')) : ($choice ?: null),
            'is_active' => $request->boolean('is_active'),
            'show_whole' => $request->boolean('show_whole'),
        ];
    }

    private function clean(?string $text): ?string
    {
        $text = trim(str_replace("\r\n", "\n", (string) $text));

        return $text === '' ? null : $text;
    }

    private function storeVideo(Request $request): string
    {
        $file = $request->file('video');
        $ext = strtolower($file->getClientOriginalExtension()) === 'webm' ? 'webm' : 'mp4';

        return $file->storeAs('hero/videos', Str::random(40) . '.' . $ext, config('filesystems.default'));
    }

    /** Deletes an uploaded file; files shipped with the site (images/, videos/) stay. */
    private function deleteFile(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'images/') && ! str_starts_with($path, 'videos/') && ! preg_match('~^https?://~i', $path)) {
            Storage::disk(config('filesystems.default'))->delete($path);
        }
    }
}
