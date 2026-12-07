<?php

namespace App\Models;

use App\Models\Concerns\HasContent;
use Illuminate\Database\Eloquent\Model;

class Craft extends Model
{
    use HasContent;

    protected $table = 'crafts';
    protected $guarded = ['id'];
    public static array $searchable = ['name', 'description', 'artisan_name'];

    protected $casts = ['is_featured' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
