#!/bin/bash

REQUEST_ID=${1:-1}
SESSION_COOKIE=${2:-""}

if [ -z "$SESSION_COOKIE" ]; then
    echo "Использование: ./race_test.sh <request_id> <session_cookie>"
    echo ""
    echo "1. Войди как мастер (Петров Пётр)"
    echo "2. F12 → Application → Cookies → скопируй 'laravel_session'"
    echo ""
    echo "Пример: ./race_test.sh 1 'eyJpdiI6In...'"
    exit 1
fi

BASE_URL="http://localhost:8080"
ENDPOINT="$BASE_URL/worker/requests/$REQUEST_ID/take"

echo "========================================="
echo "  ТЕСТ ГОНКИ: параллельное взятие заявки"
echo "========================================="
echo "Заявка ID: $REQUEST_ID"
echo ""

# Пробуем получить CSRF-токен через curl с сессией
echo "🔍 Получаем CSRF-токен..."
CSRF_TOKEN=$(curl -s -L -b "laravel_session=$SESSION_COOKIE" "$BASE_URL/worker/requests" | grep -o 'name="_token" value="[^"]*"' | head -1 | cut -d '"' -f 4)

if [ -z "$CSRF_TOKEN" ]; then
    echo "❌ Не удалось получить CSRF-токен автоматически"
    echo ""
    echo "👉 Введи его вручную:"
    echo "   1. В панели мастера нажми F12 → Elements"
    echo "   2. Найди форму 'Взять в работу'"
    echo "   3. Скопируй value из <input name='_token' value='...'>"
    read -p "CSRF-токен: " CSRF_TOKEN
fi

echo "✅ CSRF-токен получен"
echo ""

send_request() {
    local num=$1
    local result=$(curl -s -o /dev/null -w "%{http_code}" -X POST "$ENDPOINT" \
        -H "Content-Type: application/x-www-form-urlencoded" \
        -b "laravel_session=$SESSION_COOKIE" \
        -d "_token=$CSRF_TOKEN")
    
    if [ "$result" = "302" ] || [ "$result" = "200" ]; then
        echo "Запрос #$num: HTTP $result ✅ Успех"
    elif [ "$result" = "409" ]; then
        echo "Запрос #$num: HTTP $result ❌ Конфликт (ожидаемо)"
    else
        echo "Запрос #$num: HTTP $result ❓ Неожиданно"
    fi
}

echo "🚀 Отправляем два параллельных запроса..."
send_request 1 &
PID1=$!
send_request 2 &
PID2=$!

wait $PID1
wait $PID2

echo ""
echo "========================================="
echo "✅ Ожидаемый результат:"
echo "   - Один успех (302/200)"
echo "   - Второй — 409"
echo "========================================="