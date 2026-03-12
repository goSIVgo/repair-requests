<!DOCTYPE html>
<html>
<head>
    <title>Панель мастера</title>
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
            max-width: 1200px; 
            margin: 0 auto; 
            background: #2c3e50; 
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
        
        .btn-success { 
            background: #2ecc71; 
            color: white; 
        }
        .btn-success:hover { 
            background: #27ae60; 
        }
        
        .btn-primary { 
            background: #3498db; 
            color: white; 
        }
        .btn-primary:hover { 
            background: #2980b9; 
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
            padding: 12px 10px; 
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
        th:nth-child(2) { width: 15%; } /* Клиент */
        th:nth-child(3) { width: 15%; } /* Адрес */
        th:nth-child(4) { width: 25%; } /* Проблема */
        th:nth-child(5) { width: 10%; } /* Статус */
        th:nth-child(6) { width: 30%; } /* Действия */
        
        .status-badge { 
            display: inline-block; 
            padding: 4px 10px; 
            border-radius: 20px; 
            font-size: 12px; 
            text-align: center;
            font-weight: bold;
            min-width: 90px;
        }
        .status-assigned { background: #3498db; color: white; }
        .status-in_progress { background: #9b59b6; color: white; }
        .status-done { background: #2ecc71; color: #2c3e50; }
        
        .actions form { 
            display: inline; 
            margin-right: 8px; 
        }
        
        .actions button {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-take {
            background: #f39c12;
            color: #2c3e50;
        }
        .btn-take:hover {
            background: #e67e22;
            color: white;
        }
        
        .btn-complete {
            background: #2ecc71;
            color: #2c3e50;
        }
        .btn-complete:hover {
            background: #27ae60;
            color: white;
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
        
        .welcome-message {
            margin-bottom: 15px;
            padding: 10px;
            background: #34495e;
            border-radius: 4px;
            color: #ecf0f1;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Панель мастера</h1>
            <div>
                <a href="{{ route('requests.create') }}" class="btn">+ Новая заявка</a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Выйти</button>
                </form>
            </div>
        </div>

        <div class="welcome-message">
            Здравствуйте, <strong>{{ auth()->user()->name }}</strong>! Ваши назначенные заявки:
        </div>

        @if(session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Клиент</th>
                    <th>Адрес</th>
                    <th>Проблема</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                <tr>
                    <td>{{ $req->id }}</td>
                    <td>{{ $req->clientName }}</td>
                    <td>{{ $req->address }}</td>
                    <td>{{ $req->problemText }}</td>
                    <td>
                        <span class="status-badge status-{{ $req->status }}">
                            @switch($req->status)
                                @case('assigned') Назначена @break
                                @case('in_progress') В работе @break
                                @case('done') Выполнена @break
                            @endswitch
                        </span>
                    </td>
                    <td class="actions">
                        @if($req->status === 'assigned')
                        <form method="POST" action="{{ route('worker.take', $req->id) }}" style="display:inline">
                            @csrf
                            <button type="submit" class="btn-take">Взять в работу</button>
                        </form>
                        @endif
                        
                        @if($req->status === 'in_progress')
                        <form method="POST" action="{{ route('worker.complete', $req->id) }}" style="display:inline">
                            @csrf
                            <button type="submit" class="btn-complete">Завершить</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="empty-table">У вас нет назначенных заявок</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>