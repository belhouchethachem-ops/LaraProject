<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Event;
use App\Models\Purchase;

class UserController extends Controller
{
    // Homepage livello 2 (profilo utente)
    public function index(): View
    {
        $user = Auth::user();
        return view('user.profile', compact('user'));
    }

    // Salvataggio modifiche profilo
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:50',
            'surname' => 'required|string|max:50',
            'birthdate' => 'required|date',
            'email' => 'required|email',
            'password' => 'nullable|min:6'
        ]);

        $user->name = $request->name;
        $user->surname = $request->surname;
        $user->dob = $request->birthdate;
        $user->email = $request->email;

        if ($request->password) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return back()->with('success', 'I tuoi dati sono stati aggiornati correttamente.');
    }

    // Pagina acquisto biglietti
    public function buy(int $eventId): View
    {
        $event = Event::findOrFail($eventId);
        return view('user.buy', compact('event'));
    }

    // Salvataggio acquisto
    public function storePurchase(Request $request, int $eventId)
    {
        $event = Event::findOrFail($eventId);

        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $event->available_tickets,
            'payment_method' => 'required|string'
        ]);

        $quantity = $request->quantity;
        $total = $quantity * $event->getEffectivePrice();

        // Salva acquisto
        $purchase = Purchase::create([
            'user_id' => Auth::id(),
            'event_id' => $event->id,
            'quantity' => $quantity,
            'payment_method' => $request->payment_method,
            'total_price' => $total
        ]);

        // Aggiorna biglietti disponibili
        $event->available_tickets -= $quantity;
        $event->save();

        return redirect()->route('purchase.summary', $purchase->id);
    }

    // Riepilogo acquisto
    public function purchaseSummary(int $purchaseId): View
    {
        $purchase = Purchase::findOrFail($purchaseId);
        return view('user.purchase-summary', compact('purchase'));
    }

    // Storico acquisti
    public function history(): View
    {
        $purchases = Purchase::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.history', compact('purchases'));
    }
}
