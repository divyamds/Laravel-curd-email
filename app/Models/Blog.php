<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    //
    Protected $fillable = [
        "title",
        "description",
        "banner_image",
        "user_id"
    ];
}
