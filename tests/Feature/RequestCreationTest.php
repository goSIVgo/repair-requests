<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Request;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RequestCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_request()
    {
        // Создаём пользователя (любого, т.к. создавать заявку могут все)
        $user = User::factory()->create();

        // Логинимся
        $this->actingAs($user);

        // Данные для заявки
        $requestData = [
            'clientName' => 'Тестовый Клиент',
            'phone' => '+7 (999) 123-45-67',
            'address' => 'ул. Тестовая, д. 1',
            'problemText' => 'Не включается',
        ];

        // Отправляем POST-запрос на создание
        $response = $this->post(route('requests.store'), $requestData);

        // Проверяем редирект
        $response->assertStatus(302);
        $response->assertRedirect('/dashboard');

        // Проверяем, что заявка появилась в БД
        $this->assertDatabaseHas('requests', [
            'clientName' => 'Тестовый Клиент',
            'phone' => '+7 (999) 123-45-67',
            'status' => 'new',
        ]);
    }

    public function test_request_validation_requires_all_fields()
    {
        // Создаём пользователя
        $user = User::factory()->create();
        $this->actingAs($user);

        // Отправляем пустой POST
        $response = $this->post(route('requests.store'), []);

        // Должен быть редирект назад (302) с ошибками валидации
        $response->assertStatus(302);
        $response->assertSessionHasErrors(['clientName', 'phone', 'address', 'problemText']);
    }

    public function test_phone_validation_accepts_only_digits_spaces_plus_parentheses()
    {
        // Создаём пользователя
        $user = User::factory()->create();
        $this->actingAs($user);

        // Данные с недопустимыми символами (буквы)
        $invalidData = [
            'clientName' => 'Тест',
            'phone' => 'abc123',
            'address' => 'Адрес',
            'problemText' => 'Проблема',
        ];

        $response = $this->post(route('requests.store'), $invalidData);
        $response->assertSessionHasErrors('phone');

        // Данные с допустимыми символами
        $validData = [
            'clientName' => 'Тест',
            'phone' => '+7 (999) 123-45-67',
            'address' => 'Адрес',
            'problemText' => 'Проблема',
        ];

        $response = $this->post(route('requests.store'), $validData);
        $response->assertSessionDoesntHaveErrors();
    }
}