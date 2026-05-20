@extends('layouts.public')

@section('title', $event->title)

@section('content')
<div id="content">
<br><center><h1>{{ $event->title }}</h1></center><br>

    <div class="event-detail" style="background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #ddd;">
        <div style="text-align: center; margin-bottom: 20px;">
            @if($event->image)
                <img src="{{ asset('images/events/' . $event->image) }}" alt="{{ $event->title }}" style="max-width: 100%; max-height: 400px; border-radius: 8px;">
            @else
                <div style="width: 100%; height: 300px; background: #eee; display: flex; align-items: center; justify-content: center; color: #999; border-radius: 8px;">Nessuna immagine disponibile</div>
            @endif
        </div>

        <div style="margin-bottom: 20px;">
            <h3>Dettagli Evento</h3>
            <p><strong>Data e ora:</strong> {{ $event->event_date->format('d F Y - H:i') }}</p>
            <p><strong>Luogo:</strong> {{ $event->location }}</p>
            <p><strong>Biglietti totali:</strong> {{ $event->total_tickets }}</p>
            <p><strong>Biglietti disponibili:</strong> <span style="color: {{ $event->available_tickets > 0 ? 'green' : 'red' }}; font-weight: bold;">{{ $event->available_tickets }}</span></p>
        </div>

        <div style="margin-bottom: 20px;">
            <h3>Descrizione</h3>
            <p>{{ $event->description }}</p>
        </div>

        @if($event->program)
        <div style="margin-bottom: 20px;">
            <h3>Programma</h3>
            <p>{{ $event->program }}</p>
        </div>
        @endif

        @if($event->indications)
        <div style="margin-bottom: 20px;">
            <h3>Come arrivare</h3>
            <p>{{ $event->indications }}</p>
        </div>
        @endif

        <div style="margin-bottom: 20px; padding: 15px; background: #eef6ff; border-radius: 8px; border: 1px solid #d6e9fc;">
            @if(session('participation_status') === 'added')
                <div style="margin-bottom: 10px; color: #155724; background: #d4edda; padding: 10px; border-radius: 4px;">
                    Partecipazione confermata.
                </div>
            @elseif(session('participation_status') === 'removed')
                <div style="margin-bottom: 10px; color: #856404; background: #fff3cd; padding: 10px; border-radius: 4px;">
                    Partecipazione annullata.
                </div>
            @endif

            <form action="{{ route('event.participate', $event->id) }}" method="POST">
                @csrf
                <label style="display: flex; align-items: center; gap: 10px; font-size: 1.1em; font-weight: 600; {{ $isParticipating ? 'color: #666; cursor: not-allowed;' : '' }}">
                    <input type="checkbox" name="participating" value="1" {{ $isParticipating ? 'checked disabled' : '' }} onchange="this.form.submit()">
                    Parteciperò
                </label>
                <p style="margin: 10px 0 0;">Partecipanti totali: <strong>{{ $participantsCount }}</strong></p>
                <p style="margin: 4px 0 0; font-size: 0.95em; color: #555;">
                    {{ auth()->check() ? 'La tua partecipazione è salvata al tuo account.' : 'La tua partecipazione è salvata sul browser tramite sessione.' }}
                </p>
            </form>
        </div>

        <div style="padding: 15px; background: #f8f9fa; border-radius: 5px; text-align: right;">
            @if($event->hasActiveDiscount())
                <div style="margin-bottom: 8px; display: inline-block; background: #fff3cd; border: 1px solid #ffc107; border-radius: 4px; padding: 5px 12px; color: #856404; font-weight: bold;">
                    Sconto Last-Minute {{ $event->discount_percentage }}% — ultimi {{ $event->discount_days }} giorni!
                </div><br>
                <span style="font-size: 1.1em; color: #999; text-decoration: line-through; margin-right: 10px;">
                    &euro; {{ number_format($event->price, 2) }}
                </span>
                <span style="font-size: 1.5em; color: #e63946; font-weight: bold; margin-right: 20px;">
                    &euro; {{ number_format($event->getEffectivePrice(), 2) }}
                </span>
            @else
                <span style="font-size: 1.5em; color: #2b61cc; font-weight: bold; margin-right: 20px;">Prezzo: &euro; {{ number_format($event->price, 2) }}</span>
            @endif
            
            @auth
                @if(Auth::user()->role == '2')
                    @if($event->available_tickets > 0)
                        <a href="{{ route('user.buy', $event->id) }}" style="background: #28a745; color: white; padding: 10px 25px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 1.1em;">ACQUISTA BIGLIETTO</a>
                    @else
                        <button disabled style="background: #ccc; color: #666; padding: 10px 25px; border-radius: 4px; font-weight: bold; font-size: 1.1em; border: none;">SOLD OUT</button>
                    @endif
                @endif
            @else
                <p style="color: #666; font-style: italic;">Effettua il <a href="{{ route('login') }}">login</a> come cliente per acquistare i biglietti.</p>
            @endauth
        </div>
    </div>
    
    <div style="margin-top: 20px;">
        <a href="{{ route('catalog') }}" style="color: #2b61cc;">&larr; Torna al catalogo</a>
    </div>
</div>
@endsection
