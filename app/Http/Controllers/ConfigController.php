<?php

namespace App\Http\Controllers;

use App\Models\Config;
use Illuminate\Http\Request;

class ConfigController extends Controller
{
    public function index()
    {
        $configs = Config::all();
        return view('admin.configs', compact('configs'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'key'   => 'required|string',
            'value' => 'nullable|string',
        ]);
        if($request->hasFile('value') && $request->type == 'image'){
            $request['value'] = $request->file('value')->store('configs', 'public');
        }

        Config::updateOrCreate(
            ['key' => $request->key],
            ['value' => $request->value]
        );

        return redirect()->back()->with('success', 'Config updated successfully.');
    }
}