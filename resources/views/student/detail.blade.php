
@extends('components.layouts.app')

@section('title', 'Student Details - Training Institute')

@section('content')

<div class="mx-auto max-w-4xl">

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Student Details</h1>
            <p class="mt-2 text-sm text-gray-600">
                View information about this student.
            </p>
        </div>

        <a
            href="/students/{{ $student->id }}/edit"
            class="rounded-lg bg-blue-600 px-5 py-3 text-center text-sm font-semibold text-white transition hover:bg-blue-700">
            Edit Student
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 bg-gray-50 px-6 py-5">
            <h2 class="text-xl font-semibold text-gray-900">
                {{ $student->name }}
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Student ID: {{ $student->id }}
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 px-6 py-6 sm:grid-cols-2">

            <div>
                <p class="text-sm font-medium text-gray-500">Email</p>
                <p class="mt-2 break-words font-semibold text-gray-900">
                    {{ $student->email }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Phone</p>
                <p class="mt-2 font-semibold text-gray-900">
                    {{ $student->phone ?: 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Address</p>
                <p class="mt-2 font-semibold text-gray-900">
                    {{ $student->address ?: 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Date of Birth</p>
                <p class="mt-2 font-semibold text-gray-900">
                    {{ $student->date_of_birth ?: 'Not provided' }}
                </p>
            </div>

        </div>
    </div>

    <div class="mt-6">
        <a
            href="/students"
            class="inline-flex rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
            Back to Students
        </a>
    </div>

</div>

@endsection
