<!DOCTYPE html>
<html>
<head>
    <title>Панель диспетчера</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn { background: #007bff; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; }
        .btn:hover { background: #0056b3; }
        
        table { 
            width: 100%; 
            border-collapse: collapse; 
            background: white; 
            table-layout: fixed;
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 8px; 
            text-align: left; 
            vertical-align: middle;
        }
        th { 
            background: #f2f2f2; 
            position: relative;
        }
        
        /* Ширина колонок */
        th:nth-child(1) { width: 5%; }  /* ID */
        th:nth-child(2) { width: 10%; } /* Клиент */
        th:nth-child(3) { width: 10%; } /* Телефон */
        th:nth-child(4) { width: 15%; } /* Адрес */
        th:nth-child(5) { width: 20%; } /* Проблема */
        th:nth-child(6) { width: 10%; } /* Статус (с фильтром) */
        th:nth-child(7) { width: 10%; } /* Мастер */
        th:nth-child(8) { width: 20%; } /* Действия */
        
        /* Контейнер для фильтра в шапке */
        .filter-header {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        .filter-header select {
            width: 100%;
            padding: 4px;
            font-size: 11px;
            border: 1px solid #ccc;
            border-radius: 3px;
            background: white;
        }
        
        .filter-header label {
            font-weight: bold;
            font-size: 13px;
        }
        
        .status-badge { 
            display: inline-block; 
            padding: 3px 8px; 
            border-radius: 4px; 
            font-size: 12px; 
            text-align: center;
            min-width: 70px;
        }
        .status-new { background: #ffc107; }
        .status-assigned { background: #17a2b8; color: white; }
        .status-in_progress { background: #007bff; color: white; }
        .status-done { background: #28a745; color: white; }
        .status-canceled { background: #dc3545; color: white; }
        
        .actions form { display: inline; margin-right: 5px; }
        .success-message { background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 4px; }
        
        .filter-row {
            background: #f9f9f9;
        }
        
        .filter-row td {
            padding: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Панель диспетчера</h1>
            <div>
                <a href="{{ route('requests.create') }}" class="btn">Новая заявка</a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn">Выйти</button>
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
                            <select name="worker_id" required style="width:100px; padding:2px;">
                                <option value="">Мастер</option>
                                @foreach($workers as $worker)
                                <option value="{{ $worker->id }}">{{ $worker->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" style="padding:2px 5px;">Назначить</button>
                        </form>
                        @endif
                        
                        @if(in_array($req->status, ['new', 'assigned', 'in_progress']))
                        <form method="POST" action="{{ route('dispatcher.cancel', $req->id) }}" style="display:inline">
                            @csrf
                            <button type="submit" style="padding:2px 5px;" onclick="return confirm('Отменить заявку?')">Отменить</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;">Нет заявок с выбранным статусом</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>