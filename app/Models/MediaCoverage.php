<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Newspaper clippings shown in the homepage "Media Coverage" section (Admin > Media Coverage). */
class MediaCoverage extends Model
{
    protected $fillable = ['image', 'title', 'newspaper', 'published_on', 'description'];

    protected $casts = ['published_on' => 'date'];
}
