@extends('layouts.app')

@section('title', 'Academic Achievers')

@section('content')

    <x-layout.nav page="Academic Achievers" banner="/image/JPG/About-us-school.png" />
    <section class="bg-white text-brand">
        <div class="max-w-6xl mx-auto px-4 py-12">

            <h2 class="text-center text-3xl font-serif font-light mb-5 relative">
                <span class="px-4 relative z-10 bg-white">Academic Achievers </span>
                <div class="absolute left-0 right-0 top-1/2 h-[1px] bg-gray-300 z-0"></div>
            </h2>

            <p class="md:text-center text-justify mb-14">
                Honoring our top-performing students who have demonstrated outstanding academic excellence, setting
                benchmarks of knowledge, dedication, and hard work in their studies.
            </p>


            <section>
                <h2 class="text-lg md:text-2xl text-brand mb-6 font-semibold ">
                    OUR YOUNG MINDS
                </h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-6">
                    @foreach ($data_achiver as $academin)
                        <div class="bg-white rounded-lg shadow overflow-hidden">
                            <!-- Image -->
                            <img src="{{ asset($academin->photo) }}" 
                                 alt="{{ $academin->name }}" 
                                 class="w-full h-40 object-cover">
                
                            <!-- Content -->
                            <div class="bg-orange-600 text-white p-3 text-center">
                                <h3 class="text-sm font-semibold mb-1">{{ $academin->name }}</h3>
                                <p class="text-xs uppercase">{{ $academin->class }}</p>
                                <p class="text-xs">{{ $academin->session }}</p>
                                @if($academin->description)
                                    <p class="text-[11px] mt-1 leading-tight">{{ $academin->description }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>


        </div>
    </section>


@endsection
