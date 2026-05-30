<?php

namespace App\Http\Controllers;
use App\Models\TicketMessage;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\TicketCreatedMail;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::latest()->get();

        return Inertia::render('Tickets/Index', [
            'tickets' => $tickets
        ]);
    }

    public function create()
    {
        return Inertia::render('Tickets/Create');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('messages', 'assignee');

        $users = User::select('id', 'name')->get();

        return Inertia::render('Tickets/Show', [
            'ticket' => $ticket,
            'users' => $users,
        ]);
    }

    public function assign(Request $request, Ticket $ticket)
    {
        $request->validate([
            'assigned_to' => 'nullable|exists:users,id'
        ]);

        $ticket->update([
            'assigned_to' => $request->assigned_to
        ]);

        return back();
    }

    public function reply(Request $request, Ticket $ticket)
    {
        $request->validate([
            'message' => 'required'
        ]);

        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => $request->message,
        ]);

        return back();
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        $request->validate([
            'status' => 'required'
        ]);

        $ticket->update([
            'status' => $request->status
        ]);

        return back();
    }

public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'description' => 'required',
        'category' => 'required',
        'priority' => 'required',
        'attachment' => 'nullable|file|max:10240',
    ]);

    $attachmentPath = null;

    if ($request->hasFile('attachment')) {
        $attachmentPath = $request
            ->file('attachment')
            ->store('tickets', 'public');
    }

    $ticket = Ticket::create([
        'ticket_number' => 'TKT-' . strtoupper(Str::random(8)),
        'user_id' => auth()->id(),
        'title' => $request->title,
        'description' => $request->description,
        'attachment_path' => $attachmentPath,
        'category' => $request->category,
        'priority' => $request->priority,
        'status' => 'open',
    ]);

    Mail::to(auth()->user()->email)
        ->send(new TicketCreatedMail($ticket));

    return redirect('/tickets');
}
}