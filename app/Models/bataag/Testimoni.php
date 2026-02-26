<?php

namespace App\Models\bataag;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimoni extends Model
{
    use HasFactory;
    protected $table = 'bataag_testimoni';
    protected $fillable = ['nama', 'alamat', 'testimoni'];
}
