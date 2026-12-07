<?php

namespace App\Models;

use App\Models\Concerns\HasContent;
use Illuminate\Database\Eloquent\Model;

class Culinary extends Model
{
    use HasContent;

    protected $table = 'culinary';
    protected $guarded = ['id'];
    public static array $searchable = ['name', 'description', 'ingredients'];

    protected $casts = ['is_featured' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
