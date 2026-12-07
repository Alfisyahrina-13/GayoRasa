<?php

namespace App\Models;

use App\Models\Concerns\HasContent;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasContent;

    protected $table = 'articles';
    protected $guarded = ['id'];
    public static array $searchable = ['title', 'excerpt', 'content'];

    protected $casts = ['published_at' => 'date'];

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
