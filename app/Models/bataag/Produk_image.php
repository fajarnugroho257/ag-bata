<?php

namespace App\Models\bataag;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk_image extends Model
{
    use HasFactory;

    protected $table = 'bataag_produk_image';
    protected $fillable = ['produk_id', 'image_path', 'image_name'];

    public function produk(): BelongsTo
    {
        return $this->BelongsTo(Produk::class);
    }
}
