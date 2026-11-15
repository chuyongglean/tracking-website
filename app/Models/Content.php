<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    use HasFactory;

    // The home page editor addresses these rows by ref_key through
    // updateOrCreate. Everything older assigns the attributes one at a time,
    // which fillable does not affect.
    protected $fillable = ['ref_key', 'title', 'description'];
}
