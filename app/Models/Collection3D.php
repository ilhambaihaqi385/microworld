<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Collection3D extends Model
{
    protected $table = 'collections_3d';

    protected $fillable = ['title', 'slug', 'description'];

    public function microorganisms(): HasMany
    {
        return $this->hasMany(Microorganism::class, 'collection_3d_id');
    }
}