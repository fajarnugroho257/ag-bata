<?php

namespace App\Models\bataag;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    use HasFactory, Sluggable;
    protected $table = 'bataag_kategori';
    protected $fillable = ['kategori_name', 'slug'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'kategori_name',
                'onUpdate' => true,
            ]
        ];
    }

    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class);
    }

}
