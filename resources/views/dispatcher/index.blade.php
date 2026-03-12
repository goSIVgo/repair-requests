<!DOCTYPE html>
<html>
<head>
    <title>Панель диспетчера</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn { background: #007bff; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; }
        .btn:hover { background: #0056b3; }
        .btn-small { font-size: 12px; padding: 4px 8px; margin: 0 2px; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f2f2f2; }
        .status { display: inline-block; padding: 3px 8px; border-radius: 12px; font-size: 12px; }
        .status-new { background: #ffc107; color: black; }
        .status-assigned { background: #17a2b8; color: white; }
        .status-in_progress { background: #007bff; color: white; }
        .status-done { background: #28a745; color: white; }
        .status-canceled { background: #dc3545; color: white; }
        select { padding: 4px; margin-right: 5px; }
        form { display: inline; }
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
                    <button type="submit" class="btn" style="background:#6c757d">Выйти</button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 4px;">
                {{ session('success') }}
            </div>
        @endif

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
                @foreach($requests as $req)
                <tr>
                    <td>{{ $req->id }}</td>
                    <td>{{ $req->clientName }}</td>
                    <td>{{ $req->phone }}</td>
                    <td>{{ $req->address }}</td>
                    <td>{{ $req->problemText }}</td>
                    <td>
                        <span class="status status-{{ $req->status }}">
                            @switch($req->status)
                                @case('new') Новая @break
                                @case('assigned') Назначена @break
                                @case('in_progress') В работе @break
                                @case('done') Выполнена @break
                                @case('canceled') Отменена @break
                                @default {{ $req->status }}
                            @endswitch
                        </span>
                    </td>
                    <td>{{ $req->assignedWorker->name ?? '—' }}</td>
                    <td>
                        @if($req->status === 'new')
                        <form method="POST" action="{{ route('dispatcher.assign', $req->id) }}" style="display:inline-block; margin-right:5px;">
                            @csrf
                            <select name="worker_id" required style="padding:4px;">
                                <option value="">Выбрать мастера</option>
                                @foreach($workers as $worker)
                                <option value="{{ $worker->id }}">{{ $worker->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn-small">Назначить</button>
                        </form>
                        @endif
                        
                        @if(in_array($req->status, ['new', 'assigned', 'in_progress']))
                        <form method="POST" action="{{ route('dispatcher.cancel', $req->id) }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn-small btn-danger" onclick="return confirm('Отменить заявку?')">Отменить</button>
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
