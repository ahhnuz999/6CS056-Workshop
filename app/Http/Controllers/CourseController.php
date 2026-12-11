<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $courses = $request->user()->role === 'admin'
            ? Course::latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('course.list', ['courses' => $courses]);
    }

    public function search(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $query = $request->user()->role === 'admin'
            ? Course::query()
            : $request->user()->courses()->getQuery();

        if ($search !== '') {
            $escapedSearch = addcslashes($search, '%_\\');
            $query->where('name', 'like', '%'.$escapedSearch.'%');
        }

        return response()->json(
            $query->latest()->get()
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('course.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $course = $request->user()->courses()->create($request->validate($this->rules()));

        return redirect()->route('courses.index')->with('success', "Course {$course->name} created successfully");
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules()));

        return redirect()->route('courses.show', $course)->with('success', 'Course updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted successfully');
    }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|decimal:2',
            'difficulty' => 'required|in:EASY,MEDIUM,HARD',
            'is_active' => 'required|boolean',
        ];
    }
}
