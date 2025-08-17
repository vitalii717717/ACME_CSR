<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class AdminSettingsController extends Controller
{
    public function index()
    {
        return Setting::query()->orderBy('key')->get();
    }

    public function upsert(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|string|max:100',
            'value' => 'required',
        ]);
        $setting = Setting::query()->updateOrCreate(['key'=>$data['key']], ['value'=>$data['value']]);
        return $setting;
    }
}
