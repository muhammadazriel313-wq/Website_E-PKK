<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TanahPekarangan extends Model
{
    protected $table = 'laporan_tanah_pekarangan';
    protected $guarded = ['id'];

    public function details()
    {
        return $this->hasMany(DetailTanahPekarangan::class, 'laporan_id');
    }
}