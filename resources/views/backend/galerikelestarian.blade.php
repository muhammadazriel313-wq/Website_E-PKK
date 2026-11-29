@extends('backend.layouts.template')

@section('content1')
@include('backend.partials.galeri_pokja4_table', [
    'title' => 'Kegiatan Kelestarian Lingkungan Hidup',
    'routePrefix' => 'galerikelestarian',
    'data' => $data,
])
@endsection
