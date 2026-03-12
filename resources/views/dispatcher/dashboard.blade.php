<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель диспетчера</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        h1 {
            color: #333;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .logout {
            background-color: #dc3545;
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 4px;
        }
        .filters {
            margin-bottom: 20px;
        }
        select {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .status {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-new { background: #ffc107; color: black; }
        .status-assigned { background: #17a2b8; color: white; }
        .status-in_progress { background: #007bff; color: white; }
        .status-done { background: #28a745; color: white; }
        .status-canceled { background: #dc3545; color: white; }
        .action-form {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        select, button {
            padding: 4px 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }
        button.cancel {
            background-color: #dc3545;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Панель диспетчера</h1>
            <a href="{{ route('logout') }}" class="logout">Выйти</a>
        </div>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <div class="filters">
            <form method="GET" action="{{ route('dispatcher.dashboard') }}">
                <select name="status" onchange="this.form.submit()">
                    <option value="all">Все статусы</option>
                    <option value="new" {{ $status == 'new' ? 'selected' : '' }}>Новые</option>
                    <option value="assigned" {{ $status == 'assigned' ? 'selected' : '' }}>Назначенные</option>
                    <option value="in_progress" {{ $status == 'in_progress' ? 'selected' : '' }}>В работе</option>
                    <option value="done" {{ $status == 'done' ? 'selected' : '' }}>Выполненные</option>
                    <option value="canceled" {{ $status == 'canceled' ? 'selected' : '' }}>Отменённые</option>
                </select>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Клиент</th>
                    <th>Телефон</th>
                    <th>Адрес</th>
                    <th>Проблема</th>
                    <th>Статус</th>
                    <th>Мастер</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($requests as $request)
                <tr>
                    <td>{{ $request->id }}</td>
                    <td>{{ $request->clientName }}</td>
                    <td>{{ $request->phone }}</td>
                    <td>{{ $request->address }}</td>
                    <td>{{ $request->problemText }}</td>
                    <td>
                        <span class="status status-{{ $request->status }}">
                            @switch($request->status)
                                @case('new') Новая @break
                                @case('assigned') Назначена @break
                                @case('in_progress') В работе @break
                                @case('done') Выполнена @break
                                @case('canceled') Отменена @break
                            @endswitch
                        </span>
                    </td>
                    <td>{{ $request->assignedWorker->name ?? 'Не назначен' }}</td>
                    <td>
                        @if($request->status == 'new')
                            <form class="action-form" method="POST" action="{{ route('dispatcher.assign', $request->id) }}">
                                @csrf
                                <select name="worker_id" required>
                                    <option value="">Выбрать мастера</option>
                                    @foreach($workers as $worker)
                                        <option value="{{ $worker->id }}">{{ $worker->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit">Назначить</button>
                            </form>
                        @endif
                        
                        @if($request->status != 'canceled' && $request->status != 'done')
                            <form method="POST" action="{{ route('dispatcher.cancel', $request->id) }}" style="margin-top: 8px;">
                                @csrf
                                <button type="submit" class="cancel">Отменить</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>