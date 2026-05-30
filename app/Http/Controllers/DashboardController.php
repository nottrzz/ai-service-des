<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Dashboard', [
            'stats' => [
                'total' => Ticket::count(),

                'open' => Ticket::where('status', 'open')->count(),

                'resolved' => Ticket::where('status', 'resolved')->count(),

                'unassigned' => Ticket::whereNull('assigned_to')->count(),
            ]
        ]);
    }
}