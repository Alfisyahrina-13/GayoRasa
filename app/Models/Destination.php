<?php

namespace App\Models;

use App\Models\Concerns\HasContent;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    use HasContent;

    protected $table = 'destinations';
    protected $guarded = ['id'];
    public static array $searchable = ['name', 'description', 'location'];

    protected $casts = ['is_featured' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
