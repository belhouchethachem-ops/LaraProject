<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\Event;
use App\Models\Purchase;

class OrganizerController extends Controller
{
    public function __construct()
    {
        Gate::authorize('isOrganizer'); // middleware livello 3
    }

    // Dashboard organizzatore: lista eventi
    public function index(): View
    {
        $events = Event::where('organizer_id', Auth::id())
            ->orderBy('event_date', 'asc')
            ->get();

        return view('organizer.events.index', compact('events'));
    }

    // Pagina crea evento
    public function create(): View
    {
        return view('organizer.events.create');
    }

    // Salvataggio nuovo evento
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'required|string',
            'date' => 'required|date',
            'time' => 'required',
            'city' => 'required|string|max:50',
            'place' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'total_tickets' => 'required|integer|min:1',
            'available_tickets' => 'required|integer|min:1',
            'image' => 'nullable|image',
            'discount_days' => 'nullable|integer|min:1',
            'discount_percentage' => 'nullable|numeric|min:1|max:100',
        ]);

        $event = new Event();
        $event->title = $request->title;
        $event->description = $request->description;
        $event->event_date = $request->date . ' ' . $request->time;
        $event->city = $request->city;
        $event->location = $request->place;
        $event->price = $request->price;
        $event->total_tickets = $request->total_tickets;
        $event->available_tickets = $request->available_tickets;
        $event->organizer_id = Auth::id();
        $event->discount_days = $request->discount_days ?: null;
        $event->discount_percentage = $request->discount_percentage ?: null;

        if ($request->hasFile('image')) {
            $event->image = $request->file('image')->store('events', 'public');
        }

        $event->save();

        return redirect()->route('organizer.events')
            ->with('success', 'Evento creato correttamente.');
    }

    // Pagina modifica evento
    public function edit(int $id): View
    {
        $event = Event::where('organizer_id', Auth::id())->findOrFail($id);
        return view('organizer.events.edit', compact('event'));
    }

    // Salvataggio modifica evento
    public function update(Request $request, int $id)
    {
        $event = Event::where('organizer_id', Auth::id())->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'required|string',
            'date' => 'required|date',
            'time' => 'required',
            'city' => 'required|string|max:50',
            'place' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'total_tickets' => 'required|integer|min:1',
            'available_tickets' => 'required|integer|min:1',
            'image' => 'nullable|image',
            'discount_days' => 'nullable|integer|min:1',
            'discount_percentage' => 'nullable|numeric|min:1|max:100',
        ]);

        $event->title = $request->title;
        $event->description = $request->description;
        $event->event_date = $request->date . ' ' . $request->time;
        $event->city = $request->city;
        $event->location = $request->place;
        $event->price = $request->price;
        $event->total_tickets = $request->total_tickets;
        $event->available_tickets = $request->available_tickets;
        $event->discount_days = $request->discount_days ?: null;
        $event->discount_percentage = $request->discount_percentage ?: null;

        if ($request->hasFile('image')) {
            $event->image = $request->file('image')->store('events', 'public');
        }

        $event->save();

        return redirect()->route('organizer.events')
            ->with('success', 'Evento aggiornato correttamente.');
    }

    // Pagina conferma eliminazione
    public function delete(int $id): View
    {
        $event = Event::where('organizer_id', Auth::id())->findOrFail($id);
        return view('organizer.events.delete', compact('event'));
    }

    // Eliminazione evento
    public function destroy(int $id)
    {
        $event = Event::where('organizer_id', Auth::id())->findOrFail($id);
        $event->delete();

        return redirect()->route('organizer.events')
            ->with('success', 'Evento eliminato correttamente.');
    }

    // Report vendite per singolo evento
    public function report(int $id): View
    {
        $event = Event::where('organizer_id', Auth::id())->findOrFail($id);

        $sold = Purchase::where('event_id', $event->id)->sum('quantity');
        $revenue = Purchase::where('event_id', $event->id)->sum('total_price');

        $percentage = $event->total_tickets > 0
            ? round(($sold / $event->total_tickets) * 100, 2)
            : 0;

        return view('organizer.events.report', [
            'event' => $event,
            'sold' => $sold,
            'revenue' => $revenue,
            'percentage' => $percentage
        ]);
    }
}


