<!DOCTYPE html>
<html>
<head>
    <title>Создание заявки</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .container { max-width: 500px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #333; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        .required-star { color: red; margin-left: 3px; }
        input, textarea { 
            width: 100%; 
            padding: 8px; 
            margin-bottom: 5px; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
            box-sizing: border-box;
        }
        input.error, textarea.error {
            border-color: #dc3545;
            background-color: #fff8f8;
        }
        .error-message {
            color: #dc3545;
            font-size: 12px;
            margin-bottom: 10px;
            display: block;
        }
        .hint {
            font-size: 12px;
            color: #6c757d;
            margin-bottom: 15px;
            display: block;
        }
        button { 
            background: #007bff; 
            color: white; 
            border: none; 
            padding: 10px 20px; 
            border-radius: 4px; 
            cursor: pointer; 
            width: 100%;
            font-size: 16px;
        }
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
        
        @if($errors->any())
            <div style="background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 4px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('requests.store') }}" id="requestForm">
            @csrf
            
            <label>Имя клиента<span class="required-star">*</span></label>
            <input 
                type="text" 
                name="clientName" 
                id="clientName"
                value="{{ old('clientName') }}"
                class="{{ $errors->has('clientName') ? 'error' : '' }}"
                required
                placeholder="Введите имя клиента"
                oninvalid="this.setCustomValidity('Пожалуйста, заполните это поле')"
                oninput="this.setCustomValidity('')"
            >
            @if($errors->has('clientName'))
                <span class="error-message">{{ $errors->first('clientName') }}</span>
            @endif

            <label>Телефон<span class="required-star">*</span></label>
            <input 
                type="text" 
                name="phone" 
                id="phone"
                value="{{ old('phone') }}"
                class="{{ $errors->has('phone') ? 'error' : '' }}"
                required
                placeholder="+7 (999) 999-99-99"
                pattern="[0-9\s\+\-\(\)]+"
                title="Только цифры, пробелы, скобки, знаки + и -"
                oninvalid="this.setCustomValidity('Пожалуйста, заполните это поле')"
                oninput="this.setCustomValidity(''); validatePhone(this)"
            >
            <span class="hint">Только цифры, пробелы, скобки, знаки + и -</span>
            <span id="phone-error" class="error-message" style="display: none;">Телефон может содержать только цифры, пробелы, скобки и знаки + и -</span>

            <label>Адрес<span class="required-star">*</span></label>
            <textarea 
                name="address" 
                id="address"
                rows="2" 
                class="{{ $errors->has('address') ? 'error' : '' }}"
                required
                placeholder="Введите адрес"
                oninvalid="this.setCustomValidity('Пожалуйста, заполните это поле')"
                oninput="this.setCustomValidity('')"
            >{{ old('address') }}</textarea>
            @if($errors->has('address'))
                <span class="error-message">{{ $errors->first('address') }}</span>
            @endif

            <label>Описание проблемы<span class="required-star">*</span></label>
            <textarea 
                name="problemText" 
                id="problemText"
                rows="4" 
                class="{{ $errors->has('problemText') ? 'error' : '' }}"
                required
                placeholder="Опишите проблему"
                oninvalid="this.setCustomValidity('Пожалуйста, заполните это поле')"
                oninput="this.setCustomValidity('')"
            >{{ old('problemText') }}</textarea>
            @if($errors->has('problemText'))
                <span class="error-message">{{ $errors->first('problemText') }}</span>
            @endif

            <button type="submit">Создать заявку</button>
        </form>
    </div>

    <script>
        function validatePhone(input) {
            const phoneError = document.getElementById('phone-error');
            const phonePattern = /^[0-9\s\+\-\(\)]+$/;
            
            if (input.value && !phonePattern.test(input.value)) {
                input.classList.add('error');
                phoneError.style.display = 'block';
            } else {
                input.classList.remove('error');
                phoneError.style.display = 'none';
            }
        }

        // Валидация при вводе
        document.getElementById('phone').addEventListener('input', function(e) {
            validatePhone(e.target);
        });

        // Валидация перед отправкой формы
        document.getElementById('requestForm').addEventListener('submit', function(e) {
            const phoneInput = document.getElementById('phone');
            const phonePattern = /^[0-9\s\+\-\(\)]+$/;
            
            if (phoneInput.value && !phonePattern.test(phoneInput.value)) {
                e.preventDefault();
                phoneInput.classList.add('error');
                document.getElementById('phone-error').style.display = 'block';
            }
        });
    </script>
</body>
</html>