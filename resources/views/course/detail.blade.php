
@extends('components.layouts.app')

@section('title', 'Course Details - Training Institute')

@section('content')

<div class="mx-auto max-w-4xl">

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Course Details</h1>
            <p class="mt-2 text-sm text-gray-600">
                View information about this course.
            </p>
        </div>

        <a
            href="/courses/{{ $course->id }}/edit"
            class="rounded-lg bg-blue-600 px-5 py-3 text-center text-sm font-semibold text-white transition hover:bg-blue-700">
            Edit Course
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 bg-gray-50 px-6 py-5">
            <h2 class="text-xl font-semibold text-gray-900">
                {{ $course->name }}
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Course ID: {{ $course->id }}
            </p>
        </div>

        <div class="divide-y divide-gray-100">

            <div class="px-6 py-5">
                <p class="text-sm font-medium text-gray-500">Description</p>
                <p class="mt-2 text-gray-900">
                    {{ $course->description ?: 'No description available.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 px-6 py-5 sm:grid-cols-2">

                <div>
                    <p class="text-sm font-medium text-gray-500">Duration</p>
                    <p class="mt-2 font-semibold text-gray-900">
                        {{ $course->duration }} weeks
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Fee</p>
                    <p class="mt-2 font-semibold text-gray-900">
                        ${{ $course->fee }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Difficulty</p>
                    <p class="mt-2 font-semibold text-gray-900">
                        {{ $course->difficulty }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Status</p>
                    <div class="mt-2">
                        @if($course->is_active)
                            <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                                Active
                            </span>
                        @else
                            <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                                Inactive
                            </span>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="mt-6">
        <a
            href="/courses"
            class="inline-flex rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
            Back to Courses
        </a>
    </div>

</div>

@endsection
