<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstansiAlias extends Model
{
    protected $table = 'instansi_aliases';

    protected $fillable = [
        'lapor_key', 
        'lapor_name', 
        'tangkar_key', 
        'tangkar_name'
        
        ];
}
