@extends('backend.layouts.template')

@section('content1')
@include('backend.partials.galeri_pokja4_table', [
    'title' => 'Kegiatan Laporan Kader Pokja 4',
    'routePrefix' => 'galerilaporanpokja4',
    'data' => $data,
])
@endsection
