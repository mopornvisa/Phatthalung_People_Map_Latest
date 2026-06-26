<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Health43File extends Model
{
    protected $connection = 'mysql_help';
    protected $table = 'health_43_files';

    protected $fillable = [
        'file_code',
        'file_name_th',
        'file_type',
        'description',
        'is_active',
    ];

    public $timestamps = false;
}