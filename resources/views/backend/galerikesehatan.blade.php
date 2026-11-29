@extends('backend.layouts.template')

@section('content1')
@include('backend.partials.galeri_pokja4_table', [
    'title' => 'Kegiatan Kesehatan',
    'routePrefix' => 'galerikesehatan',
    'data' => $data,
])
@endsection
