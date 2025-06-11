<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterMerek extends Model
{
    use HasFactory;
    
    protected $table = 'master_merek';
    protected $fillable = ['nama_merek'];
}
