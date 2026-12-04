<x-layouts.app title="Register">
    <h1>Register</h1>

    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <x-form-input name="name" label="Name" autocomplete="name" required />
        <x-form-input name="email" label="Email" type="email" autocomplete="email" required />
        <x-form-input name="password" label="Password" type="password" autocomplete="new-password" required />
        <x-form-input name="password_confirmation" label="Confirm Password" type="password" autocomplete="new-password" required />

        <button type="submit" class="btn">Register</button>
    </form>

    <p>Already registered? <a href="{{ route('login') }}">Log in</a></p>
</x-layouts.app>
