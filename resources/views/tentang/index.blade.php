@extends('layouts.app')

@section('title', 'Tentang Kami | Rise Community')

@section('content')
    {{-- SEMENTARA: hapus baris ini setelah `npm run build` bisa dijalankan --}}
    @include('partials.tailwind-dev')

    @include('tentang.latar-belakang')
    @include('tentang.logo')
    @include('tentang.visi-misi')
    @include('tentang.nilai')
    @include('tentang.perjalanan')
@endsection