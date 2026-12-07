<?php

namespace App\Models\Concerns;

trait HasImageUrl
{
    /** URL gambar: uploads/... atau images/seed/..., placeholder bila kosong. */
    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset(ltrim($this->image, '/'))
            : asset('images/placeholder.svg');
    }
}
