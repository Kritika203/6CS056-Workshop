<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrainingWebTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_crud(): void
    {
        $this->actingAs(User::factory()->create());
        $data = ['name' => 'Test Student', 'email' => 'student@example.test', 'phone' => '9800000000', 'date_of_birth' => '2004-01-01'];
        $this->get('/students/create')->assertOk();
        $this->post('/students', $data)->assertRedirect('/students');
        $student = Student::firstOrFail();
        $this->get('/students')->assertOk()->assertDontSee('<td>Test Student</td>', false);
        $this->getJson('/students/data')->assertOk()->assertJsonFragment(['name' => 'Test Student']);
        $this->get('/students/'.$student->id)->assertOk()->assertSee('Test Student');
        $this->get('/students/'.$student->id.'/edit')->assertOk();
        $this->put('/students/'.$student->id, array_replace($data, ['name' => 'Edited Student']))->assertRedirect('/students/'.$student->id);
        $this->assertDatabaseHas('students', ['id' => $student->id, 'name' => 'Edited Student']);
        $this->delete('/students/'.$student->id)->assertRedirect('/students');
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_course_crud(): void
    {
        $this->actingAs(User::factory()->create());
        $data = ['name' => 'Web Development', 'description' => 'Intro course', 'duration' => 6, 'fee' => 1500, 'difficulty' => 'Easy', 'is_active' => 1];
        $this->get('/courses/create')->assertOk();
        $this->post('/courses', $data)->assertRedirect('/courses');
        $course = Course::firstOrFail();
        $this->get('/courses')->assertOk()->assertSee('Web Development');
        $this->get('/courses/'.$course->id)->assertOk();
        $this->get('/courses/'.$course->id.'/edit')->assertOk();
        $this->put('/courses/'.$course->id, array_replace($data, ['is_active' => 0]))->assertRedirect('/courses/'.$course->id);
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'is_active' => 0]);
        $this->delete('/courses/'.$course->id)->assertRedirect('/courses');
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_invalid_forms_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());
        $this->from('/students/create')->post('/students', [])->assertSessionHasErrors(['name', 'email', 'phone']);
        $this->from('/courses/create')->post('/courses', ['name' => 'Bad course', 'duration' => 0, 'fee' => -1, 'difficulty' => 'Other'])->assertSessionHasErrors(['duration', 'fee', 'difficulty']);
        $this->assertDatabaseCount('students', 0);
        $this->assertDatabaseCount('courses', 0);
    }
}
