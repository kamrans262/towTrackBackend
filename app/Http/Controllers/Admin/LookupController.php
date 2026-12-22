<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lookup;

class LookupController extends Controller
{
    public function index()
    {
        $lookups_all = Lookup::all();
        return view('admin.lookups.index', get_defined_vars());
    }

    public function create()
    {
        return view('admin.lookups.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'city_name'   => 'required|string|max:255',
            'city_code'   => 'required|string|max:10',
            'lookup_url'  => 'required|url',
            'button_text' => 'required|string|max:255',
            'type'        => 'nullable|string|max:255',
            'tips'        => 'nullable|array',
        ]);

         $t = $request->tips
                ? array_values(array_filter($request->tips, function ($tip) {
                    return !empty(trim($tip));
                }))
                : [];
        try{
            $t = json_encode($t);
        }catch(\Exception $e)
        {
            $t = "";
        }
        $data['tips'] = $t;

        Lookup::create($data);

        return redirect()->route('admin.lookups.index')->with('success', 'Lookup created successfully.');
    }

    public function edit(Lookup $lookup)
    {
        return view('admin.lookups.edit', compact('lookup'));
    }

    public function update(Request $request, Lookup $lookup)
    {
        $data = $request->validate([
            'city_name'   => 'required|string|max:255',
            'city_code'   => 'required|string|max:10',
            'lookup_url'  => 'required|url',
            'button_text' => 'required|string|max:255',
            'type'        => 'nullable|string|max:255',
            'tips'        => 'nullable|array',
        ]);

         $t = $request->tips
                ? array_values(array_filter($request->tips, function ($tip) {
                    return !empty(trim($tip));
                }))
                : [];
        try{
            $t = json_encode($t);
        }catch(\Exception $e)
        {
            $t = "";
        }
        $data['tips'] = $t;

        $lookup->update($data);

        return redirect()->route('admin.lookups.index')->with('success', 'Lookup updated successfully.');
    }

    public function destroy(Lookup $lookup)
    {
        $lookup->delete();
        return response()->json(['status' => 'success']);
        return redirect()->route('admin.lookups.index')->with('success', 'Lookup deleted successfully.');
    }
}
