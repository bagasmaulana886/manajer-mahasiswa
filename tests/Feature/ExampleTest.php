<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    private function cycle()
    {
        return ['start_date' => today()->toDateString(), 'cycle_type' => 'weekly', 'incoming_amount' => 900000, 'fixed_bills_allocation' => 100000, 'savings_allocation' => 100000];
    }

    private function expense()
    {
        return ['amount' => 150000, 'category' => 'Makan', 'spent_on' => today()->toDateString()];
    }

    private function task()
    {
        return ['title' => 'Algoritma', 'course' => 'Struktur Data', 'estimated_hours' => 2, 'priority' => 'high', 'status' => 'todo', 'due_at' => now()->addDay()->format('Y-m-d\\TH:i')];
    }

    public function test_web_session_and_views(): void
    {
        foreach (['/', '/tasks', '/cycles', '/profile'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->post('/register', ['name' => 'Bagas', 'email' => 'tester@example.test', 'password' => 'sample-pass', 'password_confirmation' => 'sample-pass'])->assertRedirect('/cycles/create');
        $this->get('/cycles/create')->assertOk();
        $this->post('/cycles', $this->cycle())->assertRedirect('/');
        $id = auth()->user()->activeCycle()->id;
        $this->post("/cycles/$id/expenses", $this->expense())->assertRedirect();
        $this->post('/tasks', $this->task())->assertRedirect('/tasks');
        foreach (['/', '/cycles', "/cycles/$id", '/tasks', '/tasks/create', '/profile'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->post('/logout');
        $this->assertGuest();
        $this->post('/login', ['email' => 'tester@example.test', 'password' => 'sample-pass'])->assertRedirect();
        $this->assertAuthenticated();
    }

    public function test_sanctum_tokens(): void
    {
        $this->getJson('/api/v1/me')->assertUnauthorized();
        $data = ['name' => 'Ayu', 'email' => 'ayu@example.test', 'password' => 'valid-pass', 'password_confirmation' => 'valid-pass'];
        $token = $this->postJson('/api/v1/register', $data)->assertCreated()->json('token');
        $this->withToken($token)->getJson('/api/v1/me')->assertOk()->assertJsonPath('currency', 'IDR');
        $this->postJson('/api/v1/logout')->assertNoContent();
        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->postJson('/api/v1/login', $data)->assertOk()->assertJsonStructure(['token', 'user']);
    }

    public function test_cycle_mutations_and_isolation(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $this->actingAs($a);
        $this->postJson('/api/v1/cycles', ['incoming_amount' => 5] + $this->cycle())->assertUnprocessable();
        $id = $this->postJson('/api/v1/cycles', $this->cycle())->assertCreated()->assertJsonPath('summary.remaining_days', 7)->assertJsonPath('summary.daily_safe_budget', 100000)->json('cycle.id');
        $this->postJson('/api/v1/cycles', $this->cycle())->assertUnprocessable();
        $url = "/api/v1/cycles/$id";
        $e = $this->postJson("$url/expenses", $this->expense())->assertCreated()->assertJsonPath('summary.status', 'warning')->assertJsonStructure(['summary' => ['categories' => ['Makan']]])->json('expense.id');
        $this->putJson("/api/v1/expenses/$e", ['amount' => 720000] + $this->expense())->assertJsonPath('summary.status', 'over_budget')->assertJsonPath('summary.balance', -20000);
        $this->actingAs($b);
        $this->getJson($url)->assertForbidden();
        $this->postJson("$url/expenses", $this->expense())->assertForbidden();
        $this->deleteJson("/api/v1/expenses/$e")->assertForbidden();
        $this->postJson("$url/close")->assertForbidden();
        $this->actingAs($a);
        $this->deleteJson("/api/v1/expenses/$e")->assertJsonPath('summary.status', 'safe')->assertJsonPath('summary.balance', 700000);
        $this->postJson("$url/close")->assertOk();
        $this->postJson("$url/expenses", $this->expense())->assertForbidden();
        $this->postJson('/api/v1/cycles', ['cycle_type' => 'monthly'] + $this->cycle())->assertJsonPath('summary.remaining_days', 30);
    }

    public function test_task_urgency_filters_and_owner(): void
    {
        $a = User::factory()->create();
        $this->actingAs($a);
        $url = '/api/v1/tasks';
        $id = $this->postJson($url, $this->task())->assertCreated()->assertJsonPath('urgency', 'upcoming')->json('id');
        $this->postJson($url, ['due_at' => today()->subDay()->toDateTimeString()] + $this->task())->assertCreated();
        $this->getJson($url)->assertJsonPath('data.0.urgency', 'overdue');
        $this->patchJson("$url/$id/toggle")->assertJsonPath('status', 'done');
        $this->getJson("$url?status=done")->assertJsonCount(1, 'data');
        $this->actingAs(User::factory()->create());
        $this->getJson($url)->assertJsonCount(0, 'data');
        $this->putJson("$url/$id", $this->task())->assertForbidden();
        $this->deleteJson("$url/$id")->assertForbidden();
    }
}
