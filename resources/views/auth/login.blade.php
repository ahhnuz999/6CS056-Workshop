<x-layouts.app title="Log In">
    <h1>Log In</h1>

    @if ($requiresAuthentication)
        <div class="alert alert-error" role="alert">
            Please log in to access this protected page.
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <x-form-input name="email" label="Email" type="email" autocomplete="email" required />
        <x-form-input name="password" label="Password" type="password" autocomplete="current-password" required />

        <button type="submit" class="btn">Log In</button>
    </form>

    <p>Need an account? <a href="{{ route('register') }}">Register</a></p>
</x-layouts.app>
