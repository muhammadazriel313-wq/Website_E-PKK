<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramUnggulan extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_pokja4_bidang4';
    protected $table = 'laporan_program_unggulan';
    protected $guarded = [
        'id_pokja4_bidang4'
    ];
}
