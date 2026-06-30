@extends('layouts.app')

@section('title', app()->getLocale() === 'en' ? 'Home - WAnA Impact Report' : 'Beranda - WAnA Impact Report')

@section('content')

@include('public.content.cta')

@include('public.content.about')

@include('public.content.whatwedo')

@include('public.content.isu')

@include('public.content.visi')

@include('public.content.impact')

@include('public.content.program')

@include('public.content.news-highlights')

@include('public.content.closing')

@endsection
