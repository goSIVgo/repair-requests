<?php

namespace App\Http\Controllers;

use App\Models\Request;
use App\Models\User;
use Illuminate\Http\Request as HttpRequest;

class DispatcherController extends Controller
{
    public function showRequests(HttpRequest $request = null)
    {
        if (!$request) {
            $request = new HttpRequest();
        }

        $status = $request->get('status', 'all');

        $query = Request::with('assignedWorker');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $requests = $query->get();
        $workers = User::where('role', 'worker')->get();

        return view('dispatcher.index', compact('requests', 'workers', 'status'));
    }

    public function filter(HttpRequest $request)
    {
        $status = $request->get('status', 'all');
        return redirect()->route('dispatcher.requests', ['status' => $status]);
    }

    public function assign(HttpRequest $request, $id)
    {
        $requestModel = Request::findOrFail($id);
        $workerId = $request->worker_id;
        
        // Проверяем, существует ли мастер с таким ID и имеет ли он роль worker
        $workerExists = User::where('id', $workerId)
            ->where('role', 'worker')
            ->exists();
        
        // Проверяем статус заявки и существование мастера
        if ($requestModel->status === 'new' && $workerId && $workerExists) {
            $requestModel->update([
                'assigned_to' => $workerId,
                'status' => 'assigned'
            ]);
            return redirect()->back()->with('success', 'Заявка назначена мастеру');
        }
        
        // Если мастер не найден или статус неподходящий
        $errorMessage = 'Не удалось назначить заявку';
        if (!$workerExists) {
            $errorMessage = 'Выбранный мастер не найден';
        } elseif ($requestModel->status !== 'new') {
            $errorMessage = 'Заявку можно назначить только в статусе "Новая"';
        }
        
        return redirect()->back()->with('error', $errorMessage);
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