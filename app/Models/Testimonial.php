<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    protected $fillable = [
        'tour_id',
        'type',
        'title',
        'quote',
        'author_name',
        'country',
        'date_label',
        'rating',
        'image',
        'gallery_images',
        'video_url',
        'duration',
        'read_time',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'gallery_images' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }
}
