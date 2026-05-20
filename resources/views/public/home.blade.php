@extends(Auth::check() && Auth::user()->role == '2' ? 'layouts.user' : 'layouts.public')

@section('title', 'Home')

@section('content')
<div class="static">
    <br><center><h1>BENVENUTO SU EVENTITALIA</h1></center><br>
    
    @guest
        <!-- CONTENUTO PER LIVELLO 1 (PUBBLICO) -->
        <div class="welcome-section" style="text-align: center; padding: 20px;">
            <p style="font-size: 1.2em; line-height: 1.6em;">
                La tua porta d'accesso ai migliori eventi in Italia. <br>
                Dai grandi concerti negli stadi alle mostre d'arte più esclusive, 
                <strong>Eventitalia</strong> è qui per non farti perdere nemmeno un'emozione.
            </p>
            <br>
            <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; border: 1px solid #eee;">
                <h3>Perché sceglierci?</h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin: 10px 0;">&#10004; Selezione accurata dei migliori eventi nazionali</li>
                    <li style="margin: 10px 0;">&#10004; Acquisto biglietti rapido e sicuro</li>
                    <li style="margin: 10px 0;">&#10004; Assistenza dedicata per ogni tua esigenza</li>
                </ul>
            </div>
            <br>
            <p>
                Cosa aspetti? <a href="{{ route('register') }}" style="color: #2b61cc; font-weight: bold;">Registrati ora</a> 
                per iniziare ad acquistare i tuoi biglietti o <a href="{{ route('catalog') }}" style="color: #2b61cc; font-weight: bold;">sfoglia il catalogo</a>.
            </p>
        </div>
    @endguest

    @auth
        @if(Auth::user()->role == '2')
            <!-- CONTENUTO PER LIVELLO 2 (CLIENTE) -->
            <div class="welcome-section" style="text-align: center; padding: 20px;">
                <p style="font-size: 1.4em; color: #2b61cc; font-weight: bold;">
                    Bentornato, {{ Auth::user()->name }}!
                </p>
                <p style="font-size: 1.1em; line-height: 1.6em;">
                    Siamo felici di rivederti su Eventitalia. <br>
                    La tua passione per gli eventi è la nostra priorità.
                </p>
                <br>
                <div style="display: flex; justify-content: space-around; margin-top: 20px;">
                    <div style="width: 45%; background: #eef2ff; padding: 20px; border-radius: 10px; border: 1px solid #d1dbff;">
                        <h4>Nuovi Eventi</h4>
                        <p>Scopri le ultime novità inserite nel catalogo e assicurati i posti migliori.</p>
                        <a href="{{ route('catalog') }}" class="btn-detail" style="display: inline-block; background: #2b61cc; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; margin-top: 10px;">Vai al Catalogo</a>
                    </div>
                    <div style="width: 45%; background: #f0fdf4; padding: 20px; border-radius: 10px; border: 1px solid #dcfce7;">
                        <h4>I tuoi Acquisti</h4>
                        <p>Controlla lo stato dei tuoi biglietti e visualizza la tua cronologia.</p>
                        <a href="{{ route('user.history') }}" class="btn-detail" style="display: inline-block; background: #16a34a; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; margin-top: 10px;">Vedi Cronologia</a>
                    </div>
                </div>
                <br><br>
                <p style="color: #666; font-style: italic;">
                    Hai bisogno di aggiornare i tuoi dati? Vai alla sezione <a href="{{ route('user.profile') }}">Profilo</a>.
                </p>
            </div>
        @endif
    @endauth
</div>
@endsection