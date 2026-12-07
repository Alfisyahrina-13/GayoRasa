<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded = ['id'];
    public static array $searchable = ['name'];

    public function scopeSearch($q, $t) { return $t ? $q->where('name', 'like', "%$t%") : $q; }

    public function culinary() { return $this->hasMany(Culinary::class); }
    public function cultures() { return $this->hasMany(Culture::class); }
    public function destinations() { return $this->hasMany(Destination::class); }
    public function crafts() { return $this->hasMany(Craft::class); }
    public function articles() { return $this->hasMany(Article::class); }
}
