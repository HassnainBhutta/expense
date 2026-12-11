<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseTrackerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_protected_routes(): void
    {
        $this->get(route('dashboard.index'))->assertRedirect('/login');
        $this->get(route('categories.index'))->assertRedirect('/login');
        $this->get(route('categories.create'))->assertRedirect('/login');
    }

    public function test_user_can_register_login_and_logout(): void
    {
        $registerResponse = $this->post(route('register_user'), [
            'name' => 'Ali Khan',
            'email' => 'ali@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $registerResponse->assertRedirect(route('show_login_form'));
        $this->assertDatabaseHas('users', ['email' => 'ali@example.com']);

        $loginResponse = $this->post(route('login_user'), [
            'email' => 'ali@example.com',
            'password' => 'secret123',
            'remember' => 'on',
        ]);

        $loginResponse->assertRedirect(route('dashboard.index'));
        $this->assertAuthenticated();

        // Authenticated user hitting guest routes redirects to dashboard
        $this->get(route('show_login_form'))->assertRedirect('/dashboard');
        $this->get(route('show_register_form'))->assertRedirect('/dashboard');

        // Logout requires POST
        $this->get('/logout')->assertStatus(405);
        $this->post(route('auth.logout'))->assertRedirect(route('show_login_form'));
        $this->assertGuest();
    }

    public function test_registration_rejects_short_password(): void
    {
        $response = $this->post(route('register_user'), [
            'name' => 'Ali Khan',
            'email' => 'ali2@example.com',
            'password' => '1234',
            'password_confirmation' => '1234',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertDatabaseMissing('users', ['email' => 'ali2@example.com']);
    }

    public function test_failed_login_flashes_email_and_returns_error(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'password123',
        ]);

        $response = $this->from(route('show_login_form'))->post(route('login_user'), [
            'email' => 'user@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('show_login_form'));
        $response->assertSessionHasErrors('email');
        $response->assertSessionHasInput('email', 'user@example.com');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_crud_own_categories(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        // Create
        $this->post(route('categories.store'), [
            'name' => 'Groceries',
            'type' => 'expense',
        ])->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', [
            'user_id' => $user->id,
            'name' => 'Groceries',
            'type' => 'expense',
        ]);

        $category = Category::where('user_id', $user->id)->firstOrFail();

        // Same name is allowed under a different type
        $this->post(route('categories.store'), [
            'name' => 'Groceries',
            'type' => 'income',
        ])->assertRedirect(route('categories.index'));

        // Duplicate name + type for same user is rejected
        $this->post(route('categories.store'), [
            'name' => 'Groceries',
            'type' => 'expense',
        ])->assertSessionHasErrors('name');

        // Index & Dashboard display user's categories and name
        $this->get(route('categories.index'))
            ->assertOk()
            ->assertSee('Groceries')
            ->assertSee($user->name);

        $this->get(route('dashboard.index'))
            ->assertOk()
            ->assertSee($user->name)
            ->assertSee('Groceries');

        // Edit & Update
        $this->get(route('categories.edit', $category->id))
            ->assertOk()
            ->assertSee('Groceries');

        $this->put(route('categories.update', $category->id), [
            'name' => 'Supermarket',
            'type' => 'expense',
        ])->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Supermarket',
        ]);

        // Delete
        $this->delete(route('categories.destroy', $category->id))
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_user_cannot_modify_another_users_category(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $category = Category::create([
            'user_id' => $owner->id,
            'name' => 'Salary',
            'type' => 'income',
        ]);

        $this->actingAs($other);

        $this->get(route('categories.edit', $category->id))->assertNotFound();
        $this->put(route('categories.update', $category->id), [
            'name' => 'Hacked',
            'type' => 'income',
        ])->assertNotFound();
        $this->delete(route('categories.destroy', $category->id))->assertNotFound();

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Salary']);
    }
}
