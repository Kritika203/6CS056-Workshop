<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop5Test extends TestCase
{
    use RefreshDatabase;

    private function course(User $owner, string $name): Course
    {
        return $owner->courses()->create([
            'name' => $name,
            'description' => 'Fictional test course',
            'duration' => 6,
            'fee' => 1000,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);
    }

    private function student(string $name, string $email, string $phone): Student
    {
        return Student::create([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
        ]);
    }

    public function test_search_and_data_endpoints_require_authentication(): void
    {
        $this->get('/courses/search')->assertRedirect('/login');
        $this->get('/students/data')->assertRedirect('/login');

        $this->actingAs(User::factory()->create());
        $this->getJson('/courses/search')->assertOk()->assertJsonPath('courses', []);
        $this->getJson('/students/data')->assertOk()
            ->assertJsonPath('students', [])
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1);
    }

    public function test_course_search_matches_partial_names_and_respects_ownership(): void
    {
        $owner = User::factory()->create();
        $otherOwner = User::factory()->create();
        $this->course($owner, 'Web Development');
        $this->course($owner, 'Advanced Development');
        $this->course($owner, 'Web Design');
        $this->course($otherOwner, 'Private Development');

        $this->actingAs($owner)->getJson('/courses/search?search=Develop')
            ->assertOk()
            ->assertJsonCount(2, 'courses')
            ->assertJsonFragment(['name' => 'Web Development'])
            ->assertJsonFragment(['name' => 'Advanced Development'])
            ->assertJsonMissing(['name' => 'Private Development']);

        $this->getJson('/courses/search')->assertJsonCount(3, 'courses');
        $this->getJson('/courses/search?search=does-not-exist')->assertJsonPath('courses', []);
    }

    public function test_admin_course_search_includes_all_matching_owners(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $this->course($owner, 'Shared Development');
        $this->course($admin, 'Admin Development');

        $this->actingAs($admin)->getJson('/courses/search?search=Development')
            ->assertOk()
            ->assertJsonCount(2, 'courses')
            ->assertJsonFragment(['name' => 'Shared Development'])
            ->assertJsonFragment(['name' => 'Admin Development']);
    }

    public function test_student_search_checks_name_email_and_phone(): void
    {
        $this->actingAs(User::factory()->create());
        $this->student('Needle Name', 'name@example.test', '111');
        $this->student('Email Match', 'needle@example.test', '222');
        $this->student('Phone Match', 'phone@example.test', 'needle-333');
        $this->student('Unrelated Student', 'unrelated@example.test', '444');

        $this->getJson('/students/data?search=needle')
            ->assertOk()
            ->assertJsonCount(3, 'students')
            ->assertJsonFragment(['name' => 'Needle Name'])
            ->assertJsonFragment(['email' => 'needle@example.test'])
            ->assertJsonFragment(['phone' => 'needle-333'])
            ->assertJsonMissing(['name' => 'Unrelated Student']);
    }

    public function test_student_pagination_returns_correct_first_middle_and_last_pages(): void
    {
        $this->actingAs(User::factory()->create());
        for ($number = 1; $number <= 25; $number++) {
            $numberText = str_pad((string) $number, 2, '0', STR_PAD_LEFT);
            $this->student(
                "Student {$numberText}",
                "student{$numberText}@example.test",
                "555{$numberText}",
            );
        }

        $this->getJson('/students/data?page=1')->assertOk()
            ->assertJsonCount(10, 'students')
            ->assertJsonPath('students.0.name', 'Student 01')
            ->assertJsonPath('students.9.name', 'Student 10')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 3);

        $this->getJson('/students/data?page=2')->assertOk()
            ->assertJsonCount(10, 'students')
            ->assertJsonPath('students.0.name', 'Student 11')
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 3);

        $this->getJson('/students/data?page=3')->assertOk()
            ->assertJsonCount(5, 'students')
            ->assertJsonPath('students.0.name', 'Student 21')
            ->assertJsonPath('students.4.name', 'Student 25')
            ->assertJsonPath('current_page', 3)
            ->assertJsonPath('last_page', 3);
    }

    public function test_student_search_combines_with_pagination_and_clamps_out_of_range_pages(): void
    {
        $this->actingAs(User::factory()->create());
        for ($number = 1; $number <= 12; $number++) {
            $numberText = str_pad((string) $number, 2, '0', STR_PAD_LEFT);
            $this->student(
                "Filter Group {$numberText}",
                "filter{$numberText}@example.test",
                "777{$numberText}",
            );
        }
        $this->student('Other Student', 'other@example.test', '888');

        $this->getJson('/students/data?search=Filter&page=2')->assertOk()
            ->assertJsonCount(2, 'students')
            ->assertJsonPath('students.0.name', 'Filter Group 11')
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2);

        $this->getJson('/students/data?search=Filter&page=99')->assertOk()
            ->assertJsonCount(2, 'students')
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2);
    }

    public function test_student_data_handles_empty_results_and_invalid_pages(): void
    {
        $this->actingAs(User::factory()->create());

        $this->getJson('/students/data?page=40')->assertOk()
            ->assertJsonPath('students', [])
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1);

        $this->student('Available Student', 'available@example.test', '555');
        $this->getJson('/students/data?page=0')->assertUnprocessable();
        $this->getJson('/students/data?page=not-a-number')->assertUnprocessable();
        $this->getJson('/students/data?search%5B%5D=invalid')->assertUnprocessable();
    }
}
