<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lookup;

class LookupController extends Controller
{
    public function index()
    {
        $lookups = Lookup::all()->map(function ($lookup) {
            return [
                'city_name'   => $lookup->city_name,
                'city_code'   => $lookup->city_code,
                'lookup_url'  => $lookup->lookup_url,
                'button_text' => $lookup->button_text,
                'tips'        => json_decode($lookup->tips ?? "") ?? [],
            ];
        });

        return response()->json($lookups);
    }
}
