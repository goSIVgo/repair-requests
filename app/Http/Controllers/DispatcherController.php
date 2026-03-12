<?php

namespace App\Http\Controllers;

use App\Models\Request;
use App\Models\User;
use Illuminate\Http\Request as HttpRequest;

class DispatcherController extends Controller
{
    public function showRequests(HttpRequest $request)
    {
        // Получаем статус из GET-параметра, по умолчанию 'all'
        $status = $request->get('status', 'all');
        
        // Базовый запрос с мастером
        $query = Request::with('assignedWorker');
        
        // Применяем фильтр, если выбран конкретный статус
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        
        // Получаем отфильтрованные заявки
        $requests = $query->get();
        
        // Все мастера для выпадающего списка
        $workers = User::where('role', 'worker')->get();
        
        return view('dispatcher.index', compact('requests', 'workers', 'status'));
    }

    public function filter(HttpRequest $request)
    {
        $status = $request->get('status', 'all');
        
        // Редирект на маршрут dispatcher.requests с параметром status
        return redirect()->route('dispatcher.requests', ['status' => $status]);
    }

    public function assign(HttpRequest $request, $id)
    {
        $requestModel = Request::findOrFail($id);
        $workerId = $request->worker_id;

        if ($requestModel->status === 'new' && $workerId) {
            $requestModel->update([
                'assigned_to' => $workerId,
                'status' => 'assigned'
            ]);
            return redirect()->back()->with('success', 'Заявка назначена мастеру');
        }

        return redirect()->back()->with('error', 'Не удалось назначить заявку');
    }

    public function cancel($id)
    {
        $requestModel = Request::findOrFail($id);

        if (in_array($requestModel->status, ['new', 'assigned', 'in_progress'])) {
            $requestModel->update(['status' => 'canceled']);
            return redirect()->back()->with('success', 'Заявка отменена');
        }

        return redirect()->back()->with('error', 'Нельзя отменить заявку в текущем статусе');
    }
}