<?php

namespace Simo\JemlaLens\Models;

use Illuminate\Database\Eloquent\Model;

class ImageSearch extends Model
{
    protected $table = 'image_searches';

    protected $fillable = [
        'image_path',
        'image_hash',
        'results_count',
    ];

    protected $casts = [
        'results_count' => 'integer',
    ];

    /**
     * Public URL of the uploaded search image, if one is stored.
     */
    public function imageUrl(): ?string
    {
        return $this->image_path ? asset('storage/'.$this->image_path) : null;
    }
}
