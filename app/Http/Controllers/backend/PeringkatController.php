<?php

// FILE 2/8 - controller HALAMAN: hanya membuka tampilan, tidak menghitung apa pun.
namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;

/**
 * Halaman peringkat desa dan kecamatan di website (admin kabupaten & akun kecamatan/desa).
 * Datanya diambil lewat API yang sama dengan aplikasi mobile: /api/ranking/desa dan /api/ranking/kecamatan.
 */
class PeringkatController extends Controller
{
    // Dijalankan saat /peringkat dibuka. Angka diambil browser dari API (file 7).
    public function index()
    {
        return view('backend.peringkat');
    }
}