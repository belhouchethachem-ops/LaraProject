@extends('layouts.user')

@section('title', 'Cronologia Acquisti')

@section('content')
<div class="static">
    <br><center><h1>Cronologia Acquisti</h1></center>
    <p style="text-align: center; color: #666;">Visualizza i tuoi ordini passati</p>
    <hr>
    <br>

    @if($purchases->count() > 0)
        <table style="width: 100%; border-collapse: collapse; background: #fff; border: 1px solid #ddd;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #ddd;">
                    <th style="padding: 10px; text-align: left;">Data Ordine</th>
                    <th style="padding: 10px; text-align: left;">Evento</th>
                    <th style="padding: 10px; text-align: center;">Quantit&agrave;</th>
                    <th style="padding: 10px; text-align: right;">Totale Pagato</th>
                    <th style="padding: 10px; text-align: center;">Metodo</th>
                </tr>
            </thead>
            <tbody>
                @foreach($purchases as $purchase)
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 10px;">{{ $purchase->created_at->format('d/m/Y H:i') }}</td>
                    <td style="padding: 10px;"><strong>{{ $purchase->event->title }}</strong></td>
                    <td style="padding: 10px; text-align: center;">{{ $purchase->quantity }}</td>
                    <td style="padding: 10px; text-align: right;">&euro; {{ number_format($purchase->total_price, 2) }}</td>
                    <td style="padding: 10px; text-align: center;">{{ $purchase->payment_method }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div style="text-align: center; padding: 40px; background: #fff; border-radius: 8px; border: 1px solid #ddd;">
            <p style="color: #666;">Non hai ancora effettuato alcun acquisto.</p>
            <a href="{{ route('catalog') }}" style="color: #2b61cc;">Sfoglia il catalogo eventi</a>
        </div>
    @endif
</div>
@endsection
