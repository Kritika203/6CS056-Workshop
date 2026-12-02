<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrainingApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_api_crud(): void
    {
        $data = ['name' => 'Test Student', 'email' => 'student@example.test', 'phone' => '9800000000', 'date_of_birth' => '2004-01-01'];
        $id = $this->postJson('/api/students', $data)->assertCreated()->assertJsonPath('data.date_of_birth', '2004-01-01')->assertJsonStructure(['data' => ['id', 'name', 'email', 'phone', 'address', 'date_of_birth', 'age']])->json('data.id');
        $this->getJson('/api/students')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/students/'.$id)->assertOk()->assertJsonPath('data.name', 'Test Student');
        $data['name'] = 'Updated Student';
        $this->putJson('/api/students/'.$id, $data)->assertOk()->assertJsonPath('data.name', 'Updated Student');
        $data['name'] = 'Patched Student';
        $this->patchJson('/api/students/'.$id, $data)->assertOk()->assertJsonPath('data.name', 'Patched Student');
        $this->assertDatabaseHas('students', ['id' => $id, 'name' => 'Patched Student']);
        $this->deleteJson('/api/students/'.$id)->assertNoContent();
        $this->getJson('/api/students/'.$id)->assertNotFound();
    }

    public function test_student_validation_and_unique_email(): void
    {
        $this->postJson('/api/students', [])->assertUnprocessable()->assertJsonValidationErrors(['name', 'email', 'phone']);
        $data = ['name' => 'Student', 'email' => 'student@example.test', 'phone' => '9800000000'];
        $this->postJson('/api/students', $data)->assertCreated();
        $this->postJson('/api/students', $data)->assertUnprocessable()->assertJsonValidationErrors('email');
        $this->assertDatabaseCount('students', 1);
    }

    public function test_course_api_crud(): void
    {
        $data = ['name' => 'Web Development', 'duration' => 6, 'fee' => 1500, 'difficulty' => 'Easy'];
        $id = $this->postJson('/api/courses', $data)->assertCreated()->assertJsonPath('data.is_active', true)->assertJsonPath('data.fee', '1500.00')->json('data.id');
        $this->getJson('/api/courses')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/courses/'.$id)->assertOk()->assertJsonPath('data.name', 'Web Development');
        $data['is_active'] = false;
        $this->putJson('/api/courses/'.$id, $data)->assertOk()->assertJsonPath('data.is_active', false);
        $data['difficulty'] = 'Medium';
        $this->patchJson('/api/courses/'.$id, $data)->assertOk()->assertJsonPath('data.difficulty', 'Medium');
        $this->assertDatabaseHas('courses', ['id' => $id, 'is_active' => 0]);
        $this->deleteJson('/api/courses/'.$id)->assertNoContent();
        $this->getJson('/api/courses/'.$id)->assertNotFound();
    }

    public function test_course_validation(): void
    {
        $this->postJson('/api/courses', ['name' => 'Invalid', 'duration' => 0, 'fee' => -5, 'difficulty' => 'Other'])->assertUnprocessable()->assertJsonValidationErrors(['duration', 'fee', 'difficulty']);
        $this->assertDatabaseCount('courses', 0);
    }

    public function test_web_and_api_route_names_do_not_conflict(): void
    {
        $this->assertStringEndsWith('/students', route('students.index'));
        $this->assertStringEndsWith('/api/students', route('api.students.index'));
        $this->get('/students')->assertOk();
        $this->get('/courses')->assertOk();
    }
}
