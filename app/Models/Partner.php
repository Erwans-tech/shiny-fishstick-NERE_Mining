<?php

namespace App\Models;

use App\Helpers\StorageHelper;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $fillable = ['name', 'name_en', 'logo_path', 'website_url', 'category', 'category_en', 'is_published', 'sort_order'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderBy('id');
    }

    /** Nom à afficher ; l'anglais retombe sur le français s'il est vide. */
    public function nameFor(bool $en): string
    {
        return $en && filled($this->name_en) ? $this->name_en : (string) $this->name;
    }

    public function categoryFor(bool $en): ?string
    {
        $value = $en && filled($this->category_en) ? $this->category_en : $this->category;

        return filled($value) ? $value : null;
    }

    /** Logos livrés avec le site (images/...) ou envoyés depuis l'admin (uploads). */
    public function getLogoUrlAttribute(): ?string
    {
        if (! $this->logo_path) {
            return null;
        }

        return str_starts_with($this->logo_path, 'images/')
            ? asset($this->logo_path)
            : StorageHelper::uploadUrl($this->logo_path);
    }
}
