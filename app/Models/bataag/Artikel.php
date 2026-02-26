<?php

namespace App\Models\bataag;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Artikel extends Model
{
    use HasFactory, Sluggable;
    protected $table = 'artikel';
    protected $fillable = ['artikel_title', 'artikel_slug', 'artikel_desc', 'artikel_views', 'artikel_date', 'artikel_path', 'artikel_name'];

    public function sluggable(): array
    {
        return [
            'artikel_slug' => [
                'source' => 'artikel_title',
                'onUpdate' => true,
            ]
        ];
    }
}
