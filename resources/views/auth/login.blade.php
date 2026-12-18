<x-layouts.app title="Log In">
    <div class="flex min-h-[70vh] items-center justify-center">
        <div class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <h1 class="mb-6 text-2xl font-bold text-gray-900">Log In</h1>

            @if ($requiresAuthentication)
                <div class="mb-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    Please log in to access this protected page.
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-1">
                @csrf
                <x-form-input name="email" label="Email" type="email" autocomplete="email" required />
                <x-form-input name="password" label="Password" type="password" autocomplete="current-password" required />
                <button type="submit" class="w-full rounded-md bg-blue-600 px-4 py-2.5 font-medium text-white hover:bg-blue-700 cursor-pointer">Log In</button>
            </form>

            <p class="mt-5 text-center text-sm text-gray-600">Need an account? <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-800">Register</a></p>
        </div>
    </div>
</x-layouts.app>
