<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enquiry extends Model
{
    protected $fillable = [
        'tour_id',
        'source',
        'origin_detail',
        'full_name',
        'email',
        'phone',
        'country',
        'travel_dates',
        'group_size',
        'message',
        'status',
    ];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }
}
