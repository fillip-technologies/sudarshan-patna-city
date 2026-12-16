{{-- Academics page. Content and photos: resources/data/academics.php (slug "educational-excursions"). --}}
@extends('layouts.app')

@php
    $academic = collect(include resource_path('data/academics.php'))->firstWhere('slug', 'educational-excursions');
@endphp

@section('title', $academic['title'] . ' | ' . config('school.full_name'))
@section('meta_description', $academic['summary'])

@section('content')
    <x-layout.nav :page="'Academics / ' . $academic['title']" />
    <x-academics.detail slug="educational-excursions" />
@endsection
