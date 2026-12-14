@extends('layouts.app')

@section('title', 'Meet the Star Achievers at our Top CBSE School in Patna')
@section('meta_description', 'Star Achievers, the Top CBSE school in Patna, blends academics with co-curricular excellence to shape confident, capable, and future-ready students.')

@section('content')

    <x-layout.nav page="Star Achievers" banner="/image/JPG/About-us-school.png" />
    <section class="bg-white text-brand">
        <div class="max-w-6xl mx-auto px-4 py-12">

            <h2 class="text-center text-3xl font-serif font-light mb-5 relative">
                <span class="px-4 relative z-10 bg-white">Star Achievers </span>
                <div class="absolute left-0 right-0 top-1/2 h-[1px] bg-gray-300 z-0"></div>
            </h2>

            <p class="md:text-center text-justify mb-14">
                Celebrating our young champions who have excelled at the National, State, and District levels, bringing
                pride and glory to our school.
            </p>
           
            @foreach ($star as $event => $achievers)
                <section class="mb-10">
                    <h2 class="text-lg md:text-2xl text-brand mb-6 font-semibold">
                        {{ $event }}
                    </h2>
            
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-8">
                        @foreach ($achievers as $achiever)
                            <div class="bg-white overflow-hidden">
                                <img src="{{ asset($achiever->photo) }}" alt="{{ $achiever->name }}" class="w-full object-cover">
                                <div class="bg-orange-600 text-white p-2">
                                    <h3 class="text-sm font-semibold">{{ $achiever->name }}</h3>
                                    <p class="text-xs uppercase">{{ $achiever->rank }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach

        </div>
    </section>

@endsection
