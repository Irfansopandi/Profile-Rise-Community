@extends('layouts.app')

@section('title', 'Rise Community - Beranda')

@section('content')
    @include('beranda.hero')
    @include('beranda.kartu-ajakan')
    @include('beranda.pengantar')
    @include('beranda.divisi')
    @include('beranda.ajakan-bergabung')
@endsection