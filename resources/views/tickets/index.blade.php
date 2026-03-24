<h1>Tickets</h1>

<form method="POST" action="/tickets">
    @csrf
    <input type="text" name="title" placeholder="Title" required>
    <textarea name="description" placeholder="Description"></textarea>
    <button type="submit">Create Ticket</button>
</form>

<hr>

@foreach($tickets as $ticket)
    <div>
        <h3>{{ $ticket->title }}</h3>
        <p>{{ $ticket->description }}</p>
        <p>Status: {{ $ticket->status }}</p>

        @if($ticket->status == 'open')
        <form method="POST" action="/tickets/{{ $ticket->id }}">
            @csrf
            <button type="submit">Close Ticket</button>
        </form>
        @endif
    </div>
@endforeach