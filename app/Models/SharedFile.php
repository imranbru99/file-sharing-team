<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SharedFile extends Model
{
    protected $table = 'shared_files';

    protected $fillable = ['file_name', 'team', 'shared_by', 'on_date'];

    protected $casts = ['on_date' => 'date'];
}
