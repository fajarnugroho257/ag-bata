<?php

namespace App\Models\bataag;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Galery extends Model
{
    use HasFactory;
    protected $table = 'bataag_galery';
    protected $fillable = ['deskripsi', 'image_path', 'image_name'];
}
