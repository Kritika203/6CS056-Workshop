<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Workshop4Test extends TestCase
{
    use RefreshDatabase;

    private function registration(array $changes = []): array
    {
        return array_replace(['name' => 'Test Staff', 'email' => 'staff@example.test',
            'password' => 'Password123', 'password_confirmation' => 'Password123'], $changes);
    }

    private function courseData(array $changes = []): array
    {
        return array_replace(['name' => 'Web Development', 'description' => 'Intro course',
            'duration' => 6, 'fee' => 1500, 'difficulty' => 'Easy', 'is_active' => 1], $changes);
    }

    public function test_register_successfully(): void
    {
        $this->get('/register')->assertOk();
        $this->post('/register', $this->registration())->assertRedirect('/courses');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'staff@example.test']);
    }

    public function test_registration_validation(): void
    {
        User::factory()->create(['email' => 'staff@example.test']);
        $this->post('/register', $this->registration())->assertSessionHasErrors('email');
        $this->post('/register', $this->registration(['email' => 'invalid']))->assertSessionHasErrors('email');
        $this->post('/register', [])->assertSessionHasErrors(['name', 'email', 'password']);
        $this->post('/register', $this->registration(['email' => 'new@example.test', 'password_confirmation' => 'different']))
            ->assertSessionHasErrors('password');
        $this->assertDatabaseCount('users', 1);
        $this->assertGuest();
    }

    public function test_default_role_cannot_be_elevated_by_registration(): void
    {
        $this->post('/register', $this->registration(['role' => 'admin']))->assertRedirect('/courses');
        $this->assertDatabaseHas('users', ['email' => 'staff@example.test', 'role' => 'user']);
    }

    public function test_login_successfully(): void
    {
        $user = User::factory()->create(['password' => Hash::make('Password123')]);
        $this->get('/login')->assertOk();
        $this->post('/login', ['email' => $user->email, 'password' => 'Password123'])->assertRedirect('/courses');
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_login(): void
    {
        $user = User::factory()->create();
        $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertRedirect('/login')->assertSessionHasErrors(['email' => 'Invalid email or password.']);
        $this->from('/login')->post('/login', ['email' => 'absent@example.test', 'password' => 'wrong'])
            ->assertRedirect('/login')->assertSessionHasErrors(['email' => 'Invalid email or password.']);
        $this->assertGuest();
    }

    public function test_protected_routes(): void
    {
        foreach (['/students', '/students/create', '/courses', '/courses/create'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
        $this->post('/courses', $this->courseData())->assertRedirect('/login');
    }

    public function test_logout_successfully(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->get('/courses')->assertRedirect('/login');
        $this->get('/students')->assertRedirect('/login');
    }

    public function test_session_is_regenerated_after_login(): void
    {
        $user = User::factory()->create(['password' => Hash::make('Password123')]);
        $this->get('/login')->assertOk();
        $before = session()->getId();
        $this->post('/login', ['email' => $user->email, 'password' => 'Password123'])->assertRedirect('/courses');
        $this->assertNotSame($before, session()->getId());
    }

    public function test_password_is_hashed(): void
    {
        $this->post('/register', $this->registration())->assertRedirect('/courses');
        $user = User::where('email', 'staff@example.test')->firstOrFail();
        $this->assertNotSame('Password123', $user->getRawOriginal('password'));
        $this->assertTrue(Hash::check('Password123', $user->password));
    }

    public function test_owner_isolation(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $course = $owner->courses()->create($this->courseData(['name' => 'Private course']));
        $this->actingAs($other)->get('/courses')->assertOk()->assertDontSee('Private course');
        $this->get('/courses/'.$course->id)->assertForbidden();
        $this->get('/courses/'.$course->id.'/edit')->assertForbidden();
        $this->put('/courses/'.$course->id, $this->courseData())->assertForbidden();
        $this->delete('/courses/'.$course->id)->assertForbidden();
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'Private course']);
    }

    public function test_admin_has_all_access(): void
    {
        $owner = User::factory()->create();
        $course = $owner->courses()->create($this->courseData(['name' => 'Private course']));
        $this->seed(AdminSeeder::class);
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertSame('admin', $admin->role);
        $this->actingAs($admin)->get('/courses')->assertOk()->assertSee('Private course');
        $this->get('/courses/'.$course->id)->assertOk();
        $this->get('/courses/'.$course->id.'/edit')->assertOk();
        $this->put('/courses/'.$course->id, $this->courseData(['name' => 'Admin edit']))->assertRedirect('/courses/'.$course->id);
        $this->delete('/courses/'.$course->id)->assertRedirect('/courses');
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
        $this->get('/students')->assertOk();
        $this->post('/courses', $this->courseData())->assertRedirect('/courses');
    }

    public function test_correct_owner_id_is_set(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($owner)->post('/courses', $this->courseData(['user_id' => $other->id]))
            ->assertRedirect('/courses');
        $course = Course::firstOrFail();
        $this->assertEquals($owner->id, $course->user_id);
    }

    public function test_students_are_shared(): void
    {
        $one = User::factory()->create();
        $two = User::factory()->create();
        $this->actingAs($one)->post('/students', ['name' => 'Shared Student', 'email' => 'shared@example.test', 'phone' => '9800000000'])
            ->assertRedirect('/students');
        $this->actingAs($two)->get('/students')->assertOk()->assertDontSee('<td>Shared Student</td>', false);
        $this->getJson('/students/data')->assertOk()->assertJsonFragment(['name' => 'Shared Student']);
    }
}
