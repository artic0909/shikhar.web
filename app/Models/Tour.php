<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tour extends Model
{
    protected $fillable = [
        'trip_theme_id',
        'code',
        'slug',
        'title',
        'short_title',
        'tagline',
        'duration',
        'days_count',
        'route',
        'best_for',
        'highlights',
        'travel_notice',
        'overview',
        'image',
        'gallery_images',
        'tour_type',
        'featured_section',
        'included',
        'excluded',
        'remarks',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'gallery_images' => 'array',
            'included' => 'array',
            'excluded' => 'array',
            'remarks' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function tripTheme(): BelongsTo
    {
        return $this->belongsTo(TripTheme::class);
    }

    public function itineraries(): HasMany
    {
        return $this->hasMany(TourItinerary::class)->orderBy('day_number');
    }

    public function destinations(): BelongsToMany
    {
        return $this->belongsToMany(Destination::class, 'destination_tour');
    }

    public function collections(): BelongsToMany
    {
        return $this->belongsToMany(TourCollection::class, 'collection_tour');
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class);
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(Enquiry::class);
    }
}
