<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Event;

class PublicController extends Controller
{
    // Homepage livello 1 (Contiene presentazione portale)
    public function home(): View
    {
        return view('public.home');
    }

    // Dove siamo
    public function where(): View
    {
        return view('public.where');
    }

    // Catalogo eventi (senza filtri)
    public function catalog(): View
    {
        $events = Event::orderBy('event_date', 'asc')->paginate(9);
        $cities = Event::select('city')->distinct()->orderBy('city')->pluck('city');

        return view('public.catalog', [
            'events' => $events,
            'selectedCity' => null,
            'searchTerm' => null,
            'cities' => $cities,
        ]);
    }

    // Filtro per città
    public function filterEvents(Request $request): View
    {
        $desc = $request->input('desc');
        $city = $request->input('city');

        $query = Event::orderBy('event_date', 'asc');

        if ($city) {
            $query->where('city', $city);
        }
        if ($desc) {
            if (str_ends_with($desc, '*')) {
                $desc = rtrim($desc, '*');
                $desc = preg_quote($desc, '/');

                // Cerca qualsiasi parola che inizia con il prefisso dato
                $regex = '[[:<:]]' . $desc . '[^[:space:]]*';
                $query->whereRaw('description REGEXP ?', [$regex]);
            } else {
                $desc = preg_quote($desc, '/');

                $regex = '[[:<:]]' . $desc . '[[:>:]]';
                $query->whereRaw('description REGEXP ?', [$regex]);
            }
        }

        $events = $query->paginate(9);
        $cities = Event::select('city')->distinct()->orderBy('city')->pluck('city');

        return view('public.catalog', [
            'events' => $events,
            'selectedCity' => $city,
            'searchTerm' => $request->input('desc'),
            'cities' => $cities,
        ]);
    }

    // Dettaglio evento
    public function showEvent(int $id): View
    {
        $event = Event::withCount('participations')->findOrFail($id);

        $isParticipating = false;
        if (auth()->check()) {
            $isParticipating = $event->participations()
                ->where('user_id', auth()->id())
                ->exists();
        } else {
            $sessionId = request()->session()->getId();
            $isParticipating = $event->participations()
                ->where('session_id', $sessionId)
                ->exists();
        }

        return view('public.event-detail', [
            'event' => $event,
            'isParticipating' => $isParticipating,
            'participantsCount' => $event->participations_count,
        ]);
    }

    public function toggleParticipation(Request $request, int $id)
    {
        $event = Event::findOrFail($id);
        $sessionId = $request->session()->getId();

        if (!$sessionId) {
            $request->session()->start();
            $sessionId = $request->session()->getId();
        }

        if (auth()->check()) {
            $participation = $event->participations()
                ->where('user_id', auth()->id())
                ->first();
        } else {
            $participation = $event->participations()
                ->where('session_id', $sessionId)
                ->first();
        }

        if (!$participation) {
            $event->participations()->create([
                'user_id' => auth()->id(),
                'session_id' => auth()->check() ? null : $sessionId,
            ]);
            $request->session()->flash('participation_status', 'added');
        }

        return redirect()->route('event.detail', $event->id);
    }
}
