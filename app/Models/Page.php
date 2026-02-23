<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Page extends Model
{
    //
    protected $fillable = [
        'title',
        'slug',
    ];

    public function blocks(): HasMany {
        return $this -> hasMany(Block::class);
    }

    

}
