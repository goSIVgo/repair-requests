<?php

namespace App\Http\Controllers;

use App\Models\Request;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\DB;

class WorkerController extends Controller
{
    public function index()
    {
        $worker = auth()->user();
        $requests = Request::where('assigned_to', $worker->id)->get();
        return view('worker.index', compact('requests'));
    }

    public function take($id)
    {
        return DB::transaction(function () use ($id) {
            $request = Request::where('id', $id)
                ->where('status', 'assigned')
                ->lockForUpdate()
                ->first();

            if (!$request) {
                return response()->json(['error' => 'Заявка уже взята'], 409);
            }

            $request->update(['status' => 'in_progress']);

            return redirect()->back()->with('success', 'Заявка взята в работу');
        });
    }

    public function complete($id)
    {
        $request = Request::where('id', $id)
            ->where('assigned_to', auth()->id())
            ->firstOrFail();

        $request->update(['status' => 'done']);

        return redirect()->back()->with('success', 'Заявка завершена');
    }
}