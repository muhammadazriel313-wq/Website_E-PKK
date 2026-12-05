<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndustriRt extends Model
{
    protected $table = 'laporan_industri_rt';
    protected $guarded = ['id'];

    public function details()
    {
        return $this->hasMany(DetailIndustriRt::class, 'laporan_id');
    }
}