<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Workshop;
use Illuminate\View\View;

class WorkshopController extends Controller
{
    public function index(): View
    {
        $workshops = Workshop::withCount('registrations')
            ->latest()
            ->paginate(10);

        return view('workshops.index', compact('workshops'));
    }

    public function show(Workshop $workshop): View
    {
        $workshop->loadCount('registrations');

        return view('workshops.show', compact('workshop'));
    }
}