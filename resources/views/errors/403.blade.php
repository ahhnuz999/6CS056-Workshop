<x-layouts.app title="Access Denied">
    <div class="alert alert-error" role="alert">
        <h1>403 - Access denied</h1>
        <p>You are not authorized to access this page.</p>
    </div>

    <a href="{{ route('courses.index') }}" class="btn">Back to Courses</a>
</x-layouts.app>
