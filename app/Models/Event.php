<?php

namespace App\Models;

use App\Models\Concerns\HasContent;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasContent;

    protected $table = 'events';
    protected $guarded = ['id'];
    public static array $searchable = ['name', 'description', 'location'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];
}
