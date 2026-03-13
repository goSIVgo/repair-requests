<!DOCTYPE html>
<html>
<head>
    <title>Вход</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background-image: url('/images/background.webp');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 350px;
            backdrop-filter: blur(5px);
        }

        h2 {
            margin: 0 0 20px 0;
            text-align: center;
            color: #333;
            font-size: 24px;
        }

        select, button {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 6px;
            border: 1px solid #ddd;
            font-size: 14px;
            box-sizing: border-box;
        }

        select {
            background-color: white;
            cursor: pointer;
        }

        button {
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }

        button:hover {
            background: #0056b3;
        }

        .hint {
            text-align: center;
            margin-top: 15px;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>🔧 Ремонтная служба</h2>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <select name="user_id" required>
                <option value="" disabled selected>Выберите пользователя</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">
                        {{ $user->name }} ({{ $user->role === 'dispatcher' ? 'диспетчер' : 'мастер' }})
                    </option>
                @endforeach
            </select>
            <button type="submit">Войти</button>
        </form>
        <div class="hint">
            Просто выберите пользователя и войдите
        </div>
    </div>
</body>
</html>