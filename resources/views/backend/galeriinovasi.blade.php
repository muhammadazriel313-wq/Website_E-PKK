@extends('backend.layouts.template')

@section('content1')
@include('backend.partials.galeri_pokja4_table', [
    'title' => 'Kegiatan Inovasi',
    'routePrefix' => 'galeriinovasi',
    'data' => $data,
    'showKategori' => true,
])
@endsection
