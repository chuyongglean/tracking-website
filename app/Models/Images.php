<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Images extends Model
{
    use HasFactory;

    // Same as Content: the home page editor writes these by ref_key.
    protected $fillable = ['ref_key', 'title', 'description', 'img_path'];
}
