<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Request;
use App\Models\User;

class RequestSeeder extends Seeder
{
    public function run(): void
    {
        $workers = User::where('role', 'worker')->get();
        $worker1 = $workers->first();
        $worker2 = $workers->last();

        $requests = [
            [
                'clientName' => 'Иванова А.С.',
                'phone' => '89131112233',
                'address' => 'ул. Ленина, д.10, кв.5',
                'problemText' => 'Не работает стиральная машина',
                'status' => 'new',
                'assigned_to' => null,
            ],
            [
                'clientName' => 'Петров В.И.',
                'phone' => '89134445566',
                'address' => 'ул. Мира, д.25, кв.12',
                'problemText' => 'Течёт кран на кухне',
                'status' => 'assigned',
                'assigned_to' => $worker1?->id,
            ],
            [
                'clientName' => 'Сидорова М.П.',
                'phone' => '89137778899',
                'address' => 'пр. Комсомольский, д.7, кв.34',
                'problemText' => 'Не включается холодильник',
                'status' => 'in_progress',
                'assigned_to' => $worker2?->id,
            ],
            [
                'clientName' => 'Козлов Д.А.',
                'phone' => '89139990011',
                'address' => 'ул. Советская, д.15, кв.8',
                'problemText' => 'Заменить розетку',
                'status' => 'done',
                'assigned_to' => $worker1?->id,
            ],
            [
                'clientName' => 'Морозова Е.В.',
                'phone' => '89132223344',
                'address' => 'ул. Лесная, д.3, кв.22',
                'problemText' => 'Не греет батарея',
                'status' => 'canceled',
                'assigned_to' => null,
            ],
            [
                'clientName' => 'Волков Н.Н.',
                'phone' => '89135556677',
                'address' => 'ул. Северная, д.42',
                'problemText' => 'Протечка крыши',
                'status' => 'new',
                'assigned_to' => null,
            ],
        ];

        foreach ($requests as $requestData) {
            Request::create($requestData);
        }
    }
}