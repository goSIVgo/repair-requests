<!DOCTYPE html>
<html>
<head>
    <title>Панель мастера</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn { background: #007bff; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; }
        .btn:hover { background: #0056b3; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f2f2f2; }
        .status { display: inline-block; padding: 3px 8px; border-radius: 12px; font-size: 12px; }
        .status-assigned { background: #17a2b8; color: white; }
        .status-in_progress { background: #007bff; color: white; }
        .status-done { background: #28a745; color: white; }
        form { display: inline; }
        .btn-small { padding: 4px 8px; font-size: 12px; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Панель мастера</h1>
            <div>
                <a href="{{ route('requests.create') }}" class="btn">Новая заявка</a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn" style="background:#6c757d">Выйти</button>
                </form>
            </div>
        </div>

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
                @foreach($requests as $req)
                <tr>
                    <td>{{ $req->id }}</td>
                    <td>{{ $req->clientName }}</td>
                    <td>{{ $req->address }}</td>
                    <td>{{ $req->problemText }}</td>
                    <td>
                        <span class="status status-{{ $req->status }}">
                            @switch($req->status)
                                @case('assigned') Назначена @break
                                @case('in_progress') В работе @break
                                @case('done') Выполнена @break
                                @default {{ $req->status }}
                            @endswitch
                        </span>
                    </td>
                    <td>
                        @if($req->status === 'assigned')
                        <form method="POST" action="{{ route('worker.take', $req->id) }}" style="display:inline">
                            @csrf
                            <button type="submit" class="btn-small" style="background:#28a745; color:white;">Взять в работу</button>
                        </form>
                        @endif
                        
                        @if($req->status === 'in_progress')
                        <form method="POST" action="{{ route('worker.complete', $req->id) }}" style="display:inline">
                            @csrf
                            <button type="submit" class="btn-small" style="background:#007bff; color:white;">Завершить</button>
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
