@extends('layouts.user')

@section('title', 'Riepilogo Acquisto')

@section('content')
<div class="static">
    <br><center><h1>Riepilogo acquisto</h1></center>
    <p style="text-align: center; color: #666;">Conferma dell'ordine</p>
    <hr>
    <br>

    <div style="width: 60%; margin: 0 auto; border: 1px solid #999; background-color: #fff;">
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="border-bottom: 1px solid #999;">
                <td style="padding: 10px; width: 40%;">Evento:</td>
                <td style="padding: 10px; font-weight: bold;">{{ $purchase->event->title }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #999;">
                <td style="padding: 10px;">Data:</td>
                <td style="padding: 10px;">{{ $purchase->event->event_date->format('d F Y') }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #999;">
                <td style="padding: 10px;">Quantit&agrave; biglietti:</td>
                <td style="padding: 10px;">{{ $purchase->quantity }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #999;">
                <td style="padding: 10px;">Prezzo totale:</td>
                <td style="padding: 10px;">&euro; {{ number_format($purchase->total_price, 2) }}</td>
            </tr>
            <tr>
                <td style="padding: 10px;">Modalit&agrave; di pagamento:</td>
                <td style="padding: 10px;">{{ $purchase->payment_method }}</td>
            </tr>
        </table>
    </div>

    <br><br>
    <div style="text-align: center;">
        <p style="font-size: 1.2em; font-weight: bold; color: #2e7d32;">
            <span style="font-size: 1.5em;">&#9989;</span> Acquisto completato con successo!
        </p>
        <p style="color: #666;">Riceverai una mail di conferma con i dettagli dell'evento e i <strong>tuoi biglietti</strong> elettronici.</p>
    </div>
</div>
@endsection
