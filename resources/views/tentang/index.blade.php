@extends('layouts.app')

@section('title', 'Rise Community - Tentang Kami')

@section('content')
    {{-- SEMENTARA: hapus baris ini setelah `npm run build` bisa dijalankan --}}
    @include('partials.tailwind-dev')

    @include('tentang.hero')
    @include('tentang.latar-belakang')
    @include('tentang.logo')
    @include('tentang.visi-misi')
    @include('tentang.nilai')
    @include('tentang.perjalanan')
    @include('tentang.ajakan')
@endsection