<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Request;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DispatcherTest extends TestCase
{
    use RefreshDatabase;

    public function test_dispatcher_can_assign_worker()
    {
        // Создаём диспетчера
        $dispatcher = User::factory()->create([
            'role' => 'dispatcher',
        ]);

        // Создаём мастера
        $worker = User::factory()->create([
            'role' => 'worker',
        ]);

        // Создаём новую заявку
        $request = Request::factory()->create([
            'status' => 'new',
            'assigned_to' => null,
        ]);

        // Логинимся как диспетчер
        $this->actingAs($dispatcher);

        // Назначаем мастера
        $response = $this->post(route('dispatcher.assign', $request->id), [
            'worker_id' => $worker->id,
        ]);

        // Проверяем редирект
        $response->assertStatus(302);

        // Обновляем заявку из БД
        $request->refresh();

        // Проверяем, что статус изменился на assigned
        $this->assertEquals('assigned', $request->status);
        $this->assertEquals($worker->id, $request->assigned_to);
    }

    public function test_dispatcher_can_cancel_request()
    {
        // Создаём диспетчера
        $dispatcher = User::factory()->create([
            'role' => 'dispatcher',
        ]);

        // Создаём заявку в статусе new
        $request = Request::factory()->create([
            'status' => 'new',
            'assigned_to' => null,
        ]);

        // Логинимся как диспетчер
        $this->actingAs($dispatcher);

        // Отменяем заявку
        $response = $this->post(route('dispatcher.cancel', $request->id));

        // Проверяем редирект
        $response->assertStatus(302);

        // Обновляем заявку
        $request->refresh();

        // Проверяем, что статус стал canceled
        $this->assertEquals('canceled', $request->status);
    }

    public function test_dispatcher_cannot_assign_to_nonexistent_worker()
    {
        // Создаём диспетчера
        $dispatcher = User::factory()->create([
            'role' => 'dispatcher',
        ]);

        // Создаём заявку
        $request = Request::factory()->create([
            'status' => 'new',
        ]);

        // Логинимся
        $this->actingAs($dispatcher);

        // Пытаемся назначить несуществующего мастера (ID=999)
        $response = $this->post(route('dispatcher.assign', $request->id), [
            'worker_id' => 999,
        ]);

        // Должен быть редирект с ошибкой (или 404)
        $response->assertStatus(302);
        
        // Проверяем, что статус не изменился
        $request->refresh();
        $this->assertEquals('new', $request->status);
    }
}