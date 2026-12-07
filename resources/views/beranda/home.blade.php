@extends('layouts.app')

@section('title', 'Rise Community | Grow Together, Rise Beyond Limits')

@section('content')
    @include('beranda.hero')
    @include('beranda.about-stats')
    @include('beranda.programs')
    @include('beranda.activities-team')
    @include('beranda.news')
@endsection
