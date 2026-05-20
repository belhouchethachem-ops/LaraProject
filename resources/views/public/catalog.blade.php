@extends('layouts.public')

@section('title', 'Catalogo Eventi')

@section('content')
<div id="content">
    <br><center><h1>Catalogo Eventi</h1></center><br>

    <!-- Filtri -->
    <div class="filters" style="margin-bottom: 20px; padding: 10px; background: #f0f0f0; border-radius: 5px;">
        @include('helpers/filters')
    </div>

    @if($events->count() > 0)
        @foreach ($events as $event)
        <div class="event-card" style="border: 1px solid #ddd; margin-bottom: 20px; padding: 15px; border-radius: 8px; background: #fff; overflow: hidden;">
            <div style="float: left; width: 200px; margin-right: 20px;">
                @if($event->image)
                    <img src="{{ asset('images/events/' . $event->image) }}" alt="{{ $event->title }}" style="width: 100%; border-radius: 4px;">
                @else
                    <div style="width: 100%; height: 120px; background: #eee; display: flex; align-items: center; justify-content: center; color: #999;">Nessuna immagine</div>
                @endif
            </div>
            <div style="float: left; width: calc(100% - 220px);">
                <h2 style="margin-top: 0;"><a href="{{ route('event.detail', $event->id) }}">{{ $event->title }}</a></h2>
                <p><strong>Data:</strong> {{ $event->event_date->format('d/m/Y H:i') }}</p>
                <p><strong>Luogo:</strong> {{ $event->location }}</p>
                <p>{{ Str::limit($event->description, 150) }}</p>
                <p style="font-size: 1.2em; color: #2b61cc; font-weight: bold;">Prezzo: &euro; {{ number_format($event->price, 2) }}</p>
                <a href="{{ route('event.detail', $event->id) }}" class="btn-detail" style="background: #2b61cc; color: white; padding: 5px 15px; text-decoration: none; border-radius: 4px;">Dettagli</a>
                
                @auth
                    @if(Auth::user()->role == '2')
                        <a href="{{ route('user.buy', $event->id) }}" style="background: #28a745; color: white; padding: 5px 15px; text-decoration: none; border-radius: 4px; margin-left: 10px;">Acquista</a>
                    @endif
                @endauth
            </div>
        </div>
        @endforeach

        <div class="pagination">
            {{ $events->appends(request()->input())->links() }}
        </div>
    @else
        <p>Nessun evento trovato.</p>
    @endif
</div>
@endsection
