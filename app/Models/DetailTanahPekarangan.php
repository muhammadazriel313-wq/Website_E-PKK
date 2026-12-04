<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTanahPekarangan extends Model
{
    protected $table = 'detail_tanah_pekarangan';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function laporan()
    {
        return $this->belongsTo(TanahPekarangan::class, 'laporan_id');
    }
}