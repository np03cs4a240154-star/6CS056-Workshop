
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center bg-gray-100 px-4 py-10">

    <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-8 shadow-lg">

        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-gray-900">
                Training Institute
            </h1>
            <p class="mt-2 text-sm text-gray-500">
                Create your account to get started
            </p>
        </div>

        <h2 class="mb-6 text-xl font-semibold text-gray-800">
            Create Account
        </h2>

        @if ($errors->any())
            <x-alert type="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </x-alert>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <x-form-input
                name="name"
                label="Name"
                placeholder="Enter your name"
                :value="old('name')"
                required
            />

            <x-form-input
                name="email"
                label="Email"
                type="email"
                placeholder="Enter your email"
                :value="old('email')"
                required
            />

            <x-form-input
                name="password"
                label="Password"
                type="password"
                placeholder="Create a password"
                required
            />

            <x-form-input
                name="password_confirmation"
                label="Confirm Password"
                type="password"
                placeholder="Confirm your password"
                required
            />

            <button
                type="submit"
                class="mt-2 w-full rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Register
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Already have an account?
            <a
                href="{{ route('login') }}"
                class="font-semibold text-blue-600 hover:text-blue-800">
                Login here
            </a>
        </p>

    </div>

</body>
</html>
