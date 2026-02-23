<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Block extends Model
{
    //
    protected $fillable = [
        'page_id',
        'title',
        'content',
        'image_path',
        'is_active',
    ];

    public function page(): BelongsTo {
        return $this -> belongsTo(Page::class);
    }
}
