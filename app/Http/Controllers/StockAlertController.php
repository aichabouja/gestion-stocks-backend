<?php

namespace App\Http\Controllers;

use App\Http\Resources\StockAlertResource;
use App\Models\StockAlert;

class StockAlertController extends Controller
{
    public function index()
    {
        return StockAlertResource::collection(
            StockAlert::latest()->latest('id')->get()
        );
    }

    public function markAllAsRead()
    {
        StockAlert::where('is_read', false)->update(['is_read' => true]);

        return response()->json(['message' => 'Notifications lues.']);
    }

    public function clear()
    {
        StockAlert::query()->delete();

        return response()->noContent();
    }
}
