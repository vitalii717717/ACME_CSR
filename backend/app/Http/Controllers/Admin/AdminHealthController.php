<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AdminHealthController extends Controller
{
    public function status()
    {
        $dbOk = true;
        try { DB::connection()->getPdo(); } catch (\Throwable $e) { $dbOk = false; }
        return [
            'app' => 'ok',
            'db' => $dbOk ? 'ok' : 'error',
            'php' => PHP_VERSION,
            'time' => now()->toDateTimeString(),
        ];
    }
}
