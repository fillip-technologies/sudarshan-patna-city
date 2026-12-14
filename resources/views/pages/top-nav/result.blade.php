@extends('layouts.app')

@section('title', 'Latest Exam Results at Best Senior Secondary School in Patna')
@section('meta_description', 'Check the latest examination results from the Best Senior Secondary School in Patna. Explore achievements and academic excellence today.')

@section('content')

<x-layout.nav page="Results" banner="/image/JPG/About-us-school.png" />
<section class="bg-white text-brand">
    <div class="max-w-6xl mx-auto px-4 py-12">

        <!-- Section Heading -->
        <h2 class="text-center text-3xl font-serif font-light mb-10 relative">
            <span class="px-4 relative z-10 bg-white">Examination Results</span>
            <div class="absolute left-0 right-0 top-1/2 h-[1px] bg-gray-300 z-0"></div>
        </h2>

        <section class="bg-white text-brand py-4">
            <div class="mx-auto px-4 text-center">

                <!-- Intro Text -->
                <div class="text-center max-w-2xl mx-auto mb-8">
                    <p class="uppercase tracking-wider text-lg font-semibold mb-2">Student Academic Results</p>
                    <p class="mb-3 text-sm sm:text-base leading-relaxed">
                        Below is the list of student results. You can view details or download the result in PDF format.
                    </p>
                    <p class="text-sm text-gray-500 italic">
                        Your result data is secure and will not be published.
                    </p>
                </div>

                <!-- Results Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-300 text-left text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-6 py-3 border-b">ID</th>
                                <th class="px-6 py-3 border-b">Class</th>
                                <th class="px-6 py-3 border-b">Section</th>
                                <th class="px-6 py-3 border-b">Exam Type</th>
                                <th class="px-6 py-3 border-b">Result</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach($class_section as $index => $result)
                                <tr class="{{ $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' }}">
                                    <td class="px-6 py-3 border-b">{{ $index + 1 }}</td>
                                    <td class="px-6 py-3 border-b">{{ $result->class }}</td>
                                    <td class="px-6 py-3 border-b">{{ $result->section }}</td>
                                    <td class="px-6 py-3 border-b">{{ $result->exam_type }}</td>

                                    <td class="px-6 py-3 border-b">
                                        <a href="{{asset($result->result_file) }}" target="_blank" class="text-brand hover:underline">
                                            Download PDF
                                        </a>
                                    </td>
                                </tr>
                            @endforeach

                            @if($class_section->isEmpty())
                                <tr>
                                    <td colspan="7" class="px-6 py-3 text-center text-gray-500">
                                        No results available.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <p class="text-xs text-gray-500 mt-6 italic">
                    * If you face any issues, please contact the school administration office.
                </p>
            </div>
        </section>
    </div>
</section>

@endsection
