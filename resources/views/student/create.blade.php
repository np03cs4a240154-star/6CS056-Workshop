
@extends('components.layouts.app')

@section('title', 'Create Student - Training Institute')

@section('content')

<div class="mx-auto max-w-3xl">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Create Student</h1>
        <p class="mt-2 text-sm text-gray-600">
            Add a new student to the training institute.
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
        <form action="/students" method="POST">
            @csrf

            <x-form-input
                name="name"
                label="Name"
                placeholder="Enter student name"
            />

            <x-form-input
                name="email"
                label="Email"
                type="email"
                placeholder="Enter email address"
            />

            <x-form-input
                name="phone"
                label="Phone"
                placeholder="Enter phone number"
            />

            <x-form-textarea
                name="address"
                label="Address"
                placeholder="Enter student address"
                rows="3"
            />

            <x-form-input
                name="date_of_birth"
                label="Date of Birth"
                type="date"
            />

            <div class="flex flex-col gap-3 sm:flex-row">
                <button
                    type="submit"
                    class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                    Create Student
                </button>

                <a
                    href="/students"
                    class="rounded-lg border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                    Back to Students
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
