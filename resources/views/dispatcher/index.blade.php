<!DOCTYPE html>
<html>
<head>
    <title>Панель диспетчера</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { 
            font-family: 'Segoe UI', Arial, sans-serif; 
            padding: 20px; 
            background: #1a2639; /* тёмно-синий фон */
            margin: 0;
            color: #e0e0e0;
        }
        .container { 
            max-width: 1400px; 
            margin: 0 auto; 
            background: #2c3e50; /* чуть светлее для контейнера */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.5);
        }
        .header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 20px;
            color: #ecf0f1;
        }
        .header h1 { 
            margin: 0; 
            font-size: 24px;
            color: #ecf0f1;
        }
        .btn { 
            background: #3498db; 
            color: white; 
            padding: 8px 15px; 
            text-decoration: none; 
            border-radius: 4px; 
            border: none; 
            cursor: pointer; 
            font-size: 14px; 
            display: inline-block; 
            margin-left: 10px;
            transition: background 0.3s;
        }
        .btn:hover { background: #2980b9; }
        
        .btn-danger { 
            background: #e74c3c; 
            color: white; 
        }
        .btn-danger:hover { 
            background: #c0392b; 
        }
        
        .btn-secondary { 
            background: #7f8c8d; 
            color: white; 
        }
        .btn-secondary:hover { 
            background: #6c7a7d; 
        }
        
        table { 
            width: 100%; 
            border-collapse: collapse; 
            background: #34495e; 
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        th, td { 
            border: 1px solid #2c3e50; 
            padding: 10px; 
            text-align: left; 
            vertical-align: middle;
            color: #ecf0f1;
        }
        th { 
            background: #2c3e50; 
            font-weight: bold;
            color: #ecf0f1;
        }
        
        /* Ширина колонок */
        th:nth-child(1) { width: 5%; }  /* ID */
        th:nth-child(2) { width: 10%; } /* Клиент */
        th:nth-child(3) { width: 10%; } /* Телефон */
        th:nth-child(4) { width: 15%; } /* Адрес */
        th:nth-child(5) { width: 20%; } /* Проблема */
        th:nth-child(6) { width: 10%; } /* Статус */
        th:nth-child(7) { width: 10%; } /* Мастер */
        th:nth-child(8) { width: 20%; } /* Действия */
        
        .filter-header {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        .filter-header select {
            width: 100%;
            padding: 4px;
            font-size: 11px;
            border: 1px solid #2c3e50;
            border-radius: 3px;
            background: #2c3e50;
            color: #ecf0f1;
        }
        
        .filter-header select option {
            background: #34495e;
            color: #ecf0f1;
        }
        
        .filter-header label {
            font-weight: bold;
            font-size: 13px;
            color: #ecf0f1;
        }
        
        .status-badge { 
            display: inline-block; 
            padding: 3px 8px; 
            border-radius: 4px; 
            font-size: 12px; 
            text-align: center;
            min-width: 70px;
            font-weight: bold;
        }
        .status-new { background: #f1c40f; color: #2c3e50; }
        .status-assigned { background: #3498db; color: white; }
        .status-in_progress { background: #9b59b6; color: white; }
        .status-done { background: #2ecc71; color: #2c3e50; }
        .status-canceled { background: #e74c3c; color: white; }
        
        .actions form { 
            display: inline; 
            margin-right: 5px; 
        }
        
        .actions select {
            padding: 4px;
            border: 1px solid #2c3e50;
            border-radius: 3px;
            background: #2c3e50;
            color: #ecf0f1;
            width: 100px;
        }
        
        .actions select option {
            background: #34495e;
            color: #ecf0f1;
        }
        
        .actions button {
            padding: 4px 8px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 12px;
            background: #3498db;
            color: white;
            transition: background 0.3s;
        }
        
        .actions button:hover {
            background: #2980b9;
        }
        
        .actions .btn-danger {
            background: #e74c3c;
        }
        
        .actions .btn-danger:hover {
            background: #c0392b;
        }
        
        .success-message { 
            background: #27ae60; 
            color: white; 
            padding: 10px; 
            margin-bottom: 20px; 
            border-radius: 4px;
        }
        
        .empty-table {
            text-align: center;
            padding: 30px;
            color: #95a5a6;
            font-style: italic;
        }
        
        a {
            color: #3498db;
            text-decoration: none;
        }
        
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Панель диспетчера</h1>
            <div>
                <a href="{{ route('requests.create') }}" class="btn">+ Новая заявка</a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Выйти</button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Клиент</th>
                    <th>Телефон</th>
                    <th>Адрес</th>
                    <th>Проблема</th>
                    <th>
                        <div class="filter-header">
                            <span>Статус</span>
                            <form method="GET" action="{{ route('dispatcher.filter') }}" id="filter-form">
                                <select name="status" onchange="document.getElementById('filter-form').submit()">
                                    <option value="all" {{ $status == 'all' ? 'selected' : '' }}>Все</option>
                                    <option value="new" {{ $status == 'new' ? 'selected' : '' }}>Новые</option>
                                    <option value="assigned" {{ $status == 'assigned' ? 'selected' : '' }}>Назначенные</option>
                                    <option value="in_progress" {{ $status == 'in_progress' ? 'selected' : '' }}>В работе</option>
                                    <option value="done" {{ $status == 'done' ? 'selected' : '' }}>Выполненные</option>
                                    <option value="canceled" {{ $status == 'canceled' ? 'selected' : '' }}>Отменённые</option>
                                </select>
                            </form>
                        </div>
                    </th>
                    <th>Мастер</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                <tr>
                    <td>{{ $req->id }}</td>
                    <td>{{ $req->clientName }}</td>
                    <td>{{ $req->phone }}</td>
                    <td>{{ $req->address }}</td>
                    <td>{{ $req->problemText }}</td>
                    <td>
                        <span class="status-badge status-{{ $req->status }}">
                            @switch($req->status)
                                @case('new') Новая @break
                                @case('assigned') Назначена @break
                                @case('in_progress') В работе @break
                                @case('done') Выполнена @break
                                @case('canceled') Отменена @break
                            @endswitch
                        </span>
                    </td>
                    <td>{{ $req->assignedWorker->name ?? '—' }}</td>
                    <td class="actions">
                        @if($req->status === 'new')
                        <form method="POST" action="{{ route('dispatcher.assign', $req->id) }}" style="display:inline">
                            @csrf
                            <select name="worker_id" required>
                                <option value="">Мастер</option>
                                @foreach($workers as $worker)
                                <option value="{{ $worker->id }}">{{ $worker->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit">Назначить</button>
                        </form>
                        @endif
                        
                        @if(in_array($req->status, ['new', 'assigned', 'in_progress']))
                        <form method="POST" action="{{ route('dispatcher.cancel', $req->id) }}" style="display:inline">
                            @csrf
                            <button type="submit" class="btn-danger" onclick="return confirm('Отменить заявку?')">Отменить</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="empty-table">Нет заявок с выбранным статусом</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>