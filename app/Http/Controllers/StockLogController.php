<?php

namespace App\Http\Controllers;

use App\Models\StockLog;
use Illuminate\Http\Request;

class StockLogController extends Controller
{
    public function index(Request $request)
    {
        $query = StockLog::with('item')->latest('date')->latest('id');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $logs = $query->paginate(10)->withQueryString();
        return view('stock-logs.index', compact('logs'));
    }
}