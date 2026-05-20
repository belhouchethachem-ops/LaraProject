<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        @section('link')
        <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}?v=1.1" >
        @show
        @section('scripts')
        @show
        <title>EventiItalia | @yield('title', 'Catalogo')</title>
    </head>
    <body id="bodyadmin">
        <div id="wrapper">
            <div id="header">
                <div id="logo">
                    <h1><a href="{{ route('home') }}">EVENTITALIA</a></h1>
                    <p>Area Riservata Amministratore</p>
                </div>
            </div>

            <div id="menu">
                @include('layouts/_navadmin')
            </div>

            <!-- end #menu -->
            <div id="page">
                <div id="page-bgtop">
                    <div id="page-bgbtm">
                        @yield('content')
                        <div style="clear: both;">&nbsp;</div>
                    </div>
                </div>
            </div>

            <!-- end #content -->
            <div id="footer">
                <br>
                <p>&copy; 2026 Eventitalia &ndash; Tutti i diritti riservati | <a href="#">Privacy</a> | <a href="#">Termini d'uso</a> | <a href="{{ route('contacts') }}">Contatti</a></p>
            </div>
            <!-- end #footer -->
        </div>
    </body>
</html>