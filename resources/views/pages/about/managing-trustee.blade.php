@extends('layouts.app')

@php $leader = (include resource_path('data/leaders.php'))['managing-trustee']; @endphp

@section('title', $leader['label'] . ' | ' . $leader['name'] . ' | ' . config('school.full_name'))
@section('meta_description', $leader['name'] . ', ' . $leader['role'] . ': ' . \Illuminate\Support\Str::limit($leader['paragraphs'][0], 120))

@section('content')
    <x-layout.nav :page="$leader['label']" banner="/sudharsan-city-image/school-assembly-group.jpg" />
    <x-about.leader-message key="managing-trustee" />
@endsection
