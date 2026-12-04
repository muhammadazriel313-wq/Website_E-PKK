<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailIndustriRt extends Model
{
    protected $table = 'detail_industri_rt';
    public $timestamps = false;
    protected $guarded = ['id'];

    public function laporan()
    {
        return $this->belongsTo(IndustriRt::class, 'laporan_id');
    }
}