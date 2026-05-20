<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Event;
use App\Models\Purchase;

class AdminController extends Controller
{
    public function __construct()
    {
        Gate::authorize('isAdmin'); // middleware livello 4
    }

    // Homepage admin
    public function index(): View
    {
        return view('admin.dashboard');
    }

    // -------------------------------
    // GESTIONE CLIENTI (LIVELLO 2)
    // -------------------------------
    public function manageClients(): View
    {
        $clients = User::where('role', 2)->get();
        return view('admin.clients.index', compact('clients'));
    }

    public function deleteClient(int $id)
    {
        $client = User::findOrFail($id);
        $client->delete();

        return redirect()->route('admin.clients')
            ->with('success', 'Cliente eliminato correttamente.');
    }

    // -------------------------------
    // GESTIONE ORGANIZZATORI (LIVELLO 3)
    // -------------------------------
    public function manageOrganizers(): View
    {
        $organizers = User::where('role', 3)->get();
        return view('admin.organizers.index', compact('organizers'));
    }

    public function createOrganizer(): View
    {
        return view('admin.organizers.create');
    }

    public function storeOrganizer(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'surname' => 'required|string|max:50',
            'organization' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'username' => 'required|string|unique:users',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'surname' => $request->surname,
            'organization' => $request->organization,
            'email' => $request->email,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'role' => 3
        ]);

        return redirect()->route('admin.organizers')
            ->with('success', 'Organizzatore creato correttamente.');
    }

    public function editOrganizer(int $id): View
    {
        $organizer = User::findOrFail($id);
        return view('admin.organizers.edit', compact('organizer'));
    }

    public function updateOrganizer(Request $request, int $id)
    {
        $organizer = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:50',
            'surname' => 'required|string|max:50',
            'organization' => 'required|string|max:100',
            'username' => 'required|string|unique:users,username,' . $id,
            'password' => 'nullable|min:6'
        ]);

        $organizer->name = $request->name;
        $organizer->surname = $request->surname;
        $organizer->organization = $request->organization;
        $organizer->username = $request->username;

        if ($request->password) {
            $organizer->password = bcrypt($request->password);
        }

        $organizer->save();

        return redirect()->route('admin.organizers')
            ->with('success', 'Organizzatore aggiornato correttamente.');
    }

    public function deleteOrganizer(int $id)
    {
        $organizer = User::findOrFail($id);
        $organizer->delete();

        return redirect()->route('admin.organizers')
            ->with('success', 'Organizzatore eliminato correttamente.');
    }

    // -------------------------------
    // REPORT VENDITE GLOBALI
    // -------------------------------
    public function globalSales(): View
    {
        // Raggruppa per organizzazione
        $organizers = User::where('role', 3)->get();

        $report = [];

        foreach ($organizers as $org) {
            $events = Event::where('organizer_id', $org->id)->get();

            $totalTickets = 0;
            $totalRevenue = 0;
            $eventsData = [];

            foreach ($events as $event) {
                $sold = Purchase::where('event_id', $event->id)->sum('quantity');
                $revenue = Purchase::where('event_id', $event->id)->sum('total_price');

                $totalTickets += $sold;
                $totalRevenue += $revenue;

                $eventsData[] = [
                    'title' => $event->title,
                    'sold' => $sold,
                    'revenue' => $revenue,
                    'percentage' => $event->total_tickets > 0
                        ? round(($sold / $event->total_tickets) * 100, 2)
                        : 0
                ];
            }

            $report[] = [
                'organizer' => $org,
                'totalTickets' => $totalTickets,
                'totalRevenue' => $totalRevenue,
                'events' => $eventsData
            ];
        }

        return view('admin.reports.global', compact('report'));
    }
}

