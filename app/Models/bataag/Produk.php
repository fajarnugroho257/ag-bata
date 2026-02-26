<?php

namespace App\Models\bataag;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    use HasFactory, Sluggable;
    protected $table = 'bataag_produk';
    protected $fillable = ['kategori_id', 'produk_name', 'produk_rating', 'produk_harga', 'produk_ukuran', 'produk_deskripsi', 'produk_image'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'produk_name',
                'onUpdate' => true,
            ]
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function produk_image(): HasMany
    {
        return $this->HasMany(Produk_image::class);
    }

}
