<?php

namespace App\Models\bataag;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Hero extends Model
{
    use HasFactory, Sluggable;
    protected $table = 'bataag_hero';
    protected $fillable = ['title', 'slug', 'sub_title', 'image_path', 'image_name'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'sub_title',
                'onUpdate' => true,
            ]
        ];
    }
}
