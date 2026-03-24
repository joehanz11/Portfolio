<?php

use App\Models\Ticket;
use Illuminate\Http\Request;

public function store(Request $request)
{
    Ticket::create([
        'title' => $request->title,
        'description' => $request->description,
        'user_id' => auth()->id(),
        'status' => 'open'
    ]);

    return redirect()->back()->with('success', 'Ticket created!');
}
public function index()
{
    $tickets = Ticket::latest()->get();
    return view('tickets.index', compact('tickets'));
}
public function update($id)
{
    $ticket = Ticket::findOrFail($id);
    $ticket->status = 'closed';
    $ticket->save();

    return redirect()->back()->with('success', 'Ticket closed!');
}

