<?php

namespace App\Models;

use App\Traits\FileUpload;
use Illuminate\Database\Eloquent\Model;

class Record extends Model
{
    use FileUpload;

    protected $fillable = [
        'name',
        'email',
        'phone_no',
        'role',
        'gender',
        'date_of_birth',
        'interests',
        'profile_image_link',
    ];
}
