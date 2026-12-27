<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DisputeTowContent;

class DisputeTowContentController extends Controller
{
    public function show()
    {
        $record = DisputeTowContent::where('is_active', true)->latest('id')->first();

        return response()->json([
            'status' => true,
            'data' => $record?->content ?? config('dispute_tow'),
            'updated_at' => $record?->updated_at,
        ]);
    }
}
