<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Microorganism extends Model
{
    protected $fillable = [
        'collection_3d_id',
        'code',
        'name',
        'category',
        'marker_key',
        'summary',
        'morphology',
        'classification',
        'role_or_impact',
        'photo_3d_path',
        'exp_reward',
    ];

    protected $appends = ['photo_3d_url'];

    public function collection3D(): BelongsTo
    {
        return $this->belongsTo(Collection3D::class, 'collection_3d_id');
    }

    public function userCollections(): HasMany
    {
        return $this->hasMany(UserCollection::class);
    }

    public function getPhoto3dUrlAttribute(): ?string
    {
        return $this->photo_3d_path ? asset('storage/' . $this->photo_3d_path) : null;
    }
}