<!DOCTYPE html>
<html>
<head>
    <title>Создание заявки</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { max-width: 500px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #333; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .back { margin-bottom: 20px; }
        .back a { color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="back">
            <a href="/dashboard">← Назад</a>
        </div>
        <h2>Новая заявка</h2>
        
        <form method="POST" action="{{ route('requests.store') }}">
            @csrf
            <label>Имя клиента</label>
            <input type="text" name="clientName" required>
            
            <label>Телефон</label>
            <input type="text" name="phone" required>
            
            <label>Адрес</label>
            <textarea name="address" rows="2" required></textarea>
            
            <label>Описание проблемы</label>
            <textarea name="problemText" rows="4" required></textarea>
            
            <button type="submit">Создать заявку</button>
        </form>
    </div>
</body>
</html>