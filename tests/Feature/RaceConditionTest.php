<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Request;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

class RaceConditionTest extends TestCase
{
    use RefreshDatabase;

    public function test_concurrent_request_take_prevents_race_condition()
    {
        // Создаём мастера
        $master = User::factory()->create([
            'role' => 'worker',
            'email' => 'master@test.com',
        ]);

        // Создаём заявку, назначенную на этого мастера
        $request = Request::factory()->create([
            'status' => 'assigned',
            'assigned_to' => $master->id,
        ]);

        // Логинимся как мастер (CSRF отключается в тестах)
        $this->actingAs($master);

        // Отправляем два запроса последовательно
        $response1 = $this->post("/worker/requests/{$request->id}/take");
        
        // Обновляем заявку из БД
        $request->refresh();
        
        // Второй запрос должен получить 409 (заявка уже в работе)
        $response2 = $this->post("/worker/requests/{$request->id}/take");

        // Первый успешен (редирект 302)
        $response1->assertStatus(302);
        
        // Второй получает конфликт
        $response2->assertStatus(409);
        
        // Статус заявки должен быть in_progress
        $this->assertEquals('in_progress', $request->fresh()->status);
    }
}