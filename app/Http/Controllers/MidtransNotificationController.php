<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MidtransNotificationController extends Controller
{
    public function handle(Request $request)
    {
        return response()->json(['ok' => true]);
    }
}
