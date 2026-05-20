@extends('layouts.organizer')

@section('title', 'Modifica Evento')

@section('content')
<div class="static">
    <br><center><h1>Modifica Evento</h1></center>
    <p style="text-align: center; color: #666;">Aggiorna le informazioni dell'evento selezionato</p>
    <hr>
    <br>

    <form action="{{ route('organizer.events.update', $event->id) }}" method="POST" enctype="multipart/form-data" class="event-form">
        @csrf
        <table style="width: 80%; margin: 0 auto;">
            <tr>
                <td style="text-align: right; padding: 10px;"><strong>Titolo evento:</strong></td>
                <td><input type="text" name="title" value="{{ $event->title }}" style="width: 100%;"></td>
            </tr>
            <tr>
                <td style="text-align: right; padding: 10px;"><strong>Data evento:</strong></td>
                <td><input type="date" name="event_date" value="{{ $event->event_date->format('Y-m-d') }}" style="width: 100%;"></td>
            </tr>
            <tr>
                <td style="text-align: right; padding: 10px;"><strong>Luogo:</strong></td>
                <td><input type="text" name="location" value="{{ $event->location }}" style="width: 100%;"></td>
            </tr>
            <tr>
                <td style="text-align: right; padding: 10px;"><strong>Descrizione:</strong></td>
                <td><textarea name="description" rows="4" style="width: 100%;">{{ $event->description }}</textarea></td>
            </tr>
            <tr>
                <td style="text-align: right; padding: 10px;"><strong>Prezzo (&euro;):</strong></td>
                <td><input type="number" step="0.01" name="price" value="{{ $event->price }}" style="width: 100%;"></td>
            </tr>
            <tr>
                <td style="text-align: right; padding: 10px;"><strong>Quantit&agrave; totale biglietti:</strong></td>
                <td><input type="number" name="total_tickets" value="{{ $event->total_tickets }}" style="width: 100px;"></td>
            </tr>
            <tr>
                <td style="text-align: right; padding: 10px;"><strong>Quantit&agrave; disponibile:</strong></td>
                <td><input type="number" name="available_tickets" value="{{ $event->available_tickets }}" style="width: 100px;"></td>
            </tr>
            <tr>
                <td style="text-align: right; padding: 10px;"><strong>Immagine evento (opzionale):</strong></td>
                <td><input type="text" name="image_path" value="{{ $event->image }}" style="width: 100px;"></td>
            </tr>
            <tr>
                <td style="text-align: right; padding: 10px;"><strong>Immagine evento (opzionale):</strong></td>
                <td><input type="file" name="image"></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center; padding: 30px;">
                    <button type="submit" class="btn-confirm">Conferma modifica</button>
                    <a href="{{ route('organizer.events') }}" class="btn-cancel">Annulla</a>
                </td>
            </tr>
        </table>
    </form>
</div>

<style>
    .btn-confirm {
        background-color: #2b61cc;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
        margin-right: 10px;
    }
    .btn-cancel {
        background-color: #ced4da;
        color: black;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 4px;
        font-weight: bold;
        border: 1px solid #adb5bd;
    }
    .event-form input, .event-form textarea {
        padding: 5px;
        border: 1px solid #ccc;
        border-radius: 3px;
    }
</style>
@endsection
