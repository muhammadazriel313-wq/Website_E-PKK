@extends('backend.layouts.template')

@section('content1')
@include('backend.partials.galeri_pokja4_table', [
    'title' => 'Kegiatan Perencanaan Sehat',
    'routePrefix' => 'galeriperencanaan',
    'data' => $data,
])
@endsection
