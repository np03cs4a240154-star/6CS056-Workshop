
@extends('components.layouts.app')

@section('title', 'Create Course - Training Institute')

@section('content')

<div class="mx-auto max-w-3xl">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Create Course</h1>
        <p class="mt-2 text-sm text-gray-600">
            Add a new course to the training institute.
        </p>
    </div>

    @if($errors->any())
        <x-alert type="error">
            <p class="mb-2 font-semibold">Please fix the following errors:</p>
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-alert>
    @endif

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <form action="/courses" method="POST">
            @csrf

            <x-form-input
                name="name"
                label="Course Name"
                placeholder="Enter course name"
            />

            <x-form-textarea
                name="description"
                label="Description"
                placeholder="Enter course description"
                rows="4"
            />

            <x-form-input
                name="duration"
                label="Duration (weeks)"
                type="number"
                placeholder="Enter duration in weeks"
            />

            <x-form-input
                name="fee"
                label="Fee"
                type="number"
                placeholder="Enter course fee"
                step="0.01"
            />

            <x-form-select
                name="difficulty"
                label="Difficulty"
                :options="[
                    'Easy' => 'Easy',
                    'Medium' => 'Medium',
                    'Hard' => 'Hard',
                ]"
            />

            <div class="mb-6 flex items-center gap-3">
                <input
                    type="checkbox"
                    id="is_active"
                    name="is_active"
                    value="1"
                    {{ old('is_active', true) ? 'checked' : '' }}
                    class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                >

                <label for="is_active" class="text-sm font-medium text-gray-700">
                    Is Active
                </label>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <button
                    type="submit"
                    class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                    Create Course
                </button>

                <a
                    href="/courses"
                    class="rounded-lg border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                    Back to Courses
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
