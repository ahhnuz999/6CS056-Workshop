<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_only_list_and_manage_their_own_courses(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownedCourse = $this->createCourse($owner, 'Owner course');
        $otherCourse = $this->createCourse($otherUser, 'Other course');

        $this->actingAs($owner)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Owner course')
            ->assertDontSee('Other course');

        $this->get(route('courses.show', $otherCourse))
            ->assertForbidden()
            ->assertSee('You are not authorized to access this page.');
        $this->get(route('courses.edit', $otherCourse))->assertForbidden();
        $this->put(route('courses.update', $otherCourse), [
            'name' => 'Changed by another user',
        ])->assertForbidden();
        $this->delete(route('courses.destroy', $otherCourse))->assertForbidden();
        $this->get(route('courses.show', $ownedCourse))->assertOk();

        $this->assertDatabaseHas('courses', [
            'id' => $otherCourse->id,
            'name' => 'Other course',
        ]);
    }

    public function test_course_creation_uses_the_authenticated_user_as_owner(): void
    {
        $owner = User::factory()->create();
        $untrustedOwner = User::factory()->create();

        $this->actingAs($owner)->post(route('courses.store'), [
            'name' => 'Owned course',
            'description' => 'A course description',
            'duration' => 6,
            'fee' => '250.00',
            'difficulty' => 'EASY',
            'is_active' => true,
            'user_id' => $untrustedOwner->id,
        ])->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'name' => 'Owned course',
            'user_id' => $owner->id,
        ]);
    }

    public function test_administrators_can_manage_another_users_course(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create();
        $course = $this->createCourse($owner, 'Managed course');

        $this->actingAs($admin)
            ->get(route('courses.show', $course))
            ->assertOk();

        $this->put(route('courses.update', $course), [
            'name' => 'Updated course',
            'description' => 'Updated description',
            'duration' => 8,
            'fee' => '300.00',
            'difficulty' => 'MEDIUM',
            'is_active' => true,
        ])->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Updated course',
            'user_id' => $owner->id,
        ]);

        $this->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_students_are_shared_with_all_authenticated_users(): void
    {
        $student = Student::create([
            'name' => 'Shared Student',
            'email' => 'student@example.com',
            'phone' => '555-0100',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('Shared Student');
    }

    private function createCourse(User $owner, string $name): Course
    {
        return $owner->courses()->create([
            'name' => $name,
            'description' => 'A course description',
            'duration' => 6,
            'fee' => '250.00',
            'difficulty' => 'EASY',
            'is_active' => true,
        ]);
    }
}
