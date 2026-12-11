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

    public function test_different_users_can_create_courses_with_the_same_name(): void
    {
        $firstOwner = User::factory()->create();
        $secondOwner = User::factory()->create();

        $this->createCourse($firstOwner, 'Shared name');
        $this->createCourse($secondOwner, 'Shared name');

        $this->assertDatabaseCount('courses', 2);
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
            ->assertDontSee('Shared Student')
            ->assertSee('student-table-body');
    }

    public function test_course_search_respects_course_ownership(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownedCourse = $this->createCourse($owner, 'Laravel Basics');
        $otherCourse = $this->createCourse($otherUser, 'Laravel Advanced');

        $this->actingAs($owner)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['id' => $ownedCourse->id, 'name' => 'Laravel Basics'])
            ->assertJsonMissing(['id' => $otherCourse->id]);

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(2);
    }

    public function test_student_data_supports_search_and_pagination(): void
    {
        for ($index = 1; $index <= 12; $index++) {
            Student::create([
                'name' => "Student {$index}",
                'email' => "student{$index}@example.com",
                'phone' => "555-{$index}",
            ]);
        }

        Student::create([
            'name' => 'John Search',
            'email' => 'john@example.com',
            'phone' => '555-JOHN',
        ]);

        $this->actingAs(User::factory()->create())
            ->getJson(route('students.data', ['page' => 1]))
            ->assertOk()
            ->assertJsonCount(10, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2);

        $this->getJson(route('students.data', ['search' => 'john', 'page' => 1]))
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonFragment(['name' => 'John Search'])
            ->assertJsonPath('last_page', 1);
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
