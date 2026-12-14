@extends('layouts.app')

@section('title', 'Careers | ' . config('school.full_name'))
@section('meta_description', 'Explore teaching and staff career opportunities at ' . config('school.full_name') . '. View application guidelines, required documents, and apply online.')

@section('content')

    <x-layout.nav page="Careers" banner="/sudharsan-city-image/school-assembly-group.jpg" />
    <x-others.careers />

@endsection
