<x-layouts.app title="Register">
    <div class="flex min-h-[70vh] items-center justify-center">
        <div class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <h1 class="mb-6 text-2xl font-bold text-gray-900">Register</h1>
            <form method="POST" action="{{ route('register.store') }}" class="space-y-1">
                @csrf
                <x-form-input name="name" label="Name" autocomplete="name" required />
                <x-form-input name="email" label="Email" type="email" autocomplete="email" required />
                <x-form-input name="password" label="Password" type="password" autocomplete="new-password" required />
                <x-form-input name="password_confirmation" label="Confirm Password" type="password" autocomplete="new-password" required />
                <button type="submit" class="w-full rounded-md bg-blue-600 px-4 py-2.5 font-medium text-white hover:bg-blue-700 cursor-pointer">Register</button>
            </form>
            <p class="mt-5 text-center text-sm text-gray-600">Already registered? <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-800">Log in</a></p>
        </div>
    </div>
</x-layouts.app>
