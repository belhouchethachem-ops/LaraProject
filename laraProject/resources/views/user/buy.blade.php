@extends('layouts.user')

@section('title', 'Acquisto Biglietti')

@section('content')
<div class="static">
    <br><center><h1>Acquisto Biglietti</h1></center>
    <p style="text-align: center; color: #666;">Stai per acquistare i biglietti per l'evento: <strong>{{ $event->title }}</strong></p>
    <hr>
    <br>

    <div style="width: 70%; margin: 0 auto; background: #fff; padding: 30px; border-radius: 8px; border: 1px solid #ddd;">
        <form action="{{ route('user.buy.store', $event->id) }}" method="POST">
            @csrf
            <table style="width: 100%;">
                <tr>
                    <td style="padding: 10px; width: 40%;"><strong>Evento:</strong></td>
                    <td style="padding: 10px;">{{ $event->title }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px;"><strong>Data:</strong></td>
                    <td style="padding: 10px;">{{ $event->event_date->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px;"><strong>Prezzo unitario:</strong></td>
                    <td style="padding: 10px;">&euro; {{ number_format($event->price, 2) }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px;"><strong>Quantit&agrave; biglietti:</strong></td>
                    <td style="padding: 10px;">
                        <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $event->available_tickets }}" style="width: 60px; padding: 5px;">
                        <span style="color: #666; font-size: 0.9em; margin-left: 10px;">(Max disponibili: {{ $event->available_tickets }})</span>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 10px;"><strong>Metodo di pagamento:</strong></td>
                    <td style="padding: 10px;">
                        <select name="payment_method" required style="width: 100%; padding: 5px;">
                            <option value="">Seleziona un metodo...</option>
                            <option value="Carta di Credito">Carta di Credito</option>
                            <option value="PayPal">PayPal</option>
                            <option value="Bonifico Bancario">Bonifico Bancario</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="padding-top: 30px; text-align: center;">
                        <button type="submit" style="background: #28a745; color: white; padding: 12px 30px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 1.1em;">
                            CONFERMA E ACQUISTA
                        </button>
                        <br><br>
                        <a href="{{ route('event.detail', $event->id) }}" style="color: #666; text-decoration: none;">&larr; Torna ai dettagli</a>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>
@endsection
