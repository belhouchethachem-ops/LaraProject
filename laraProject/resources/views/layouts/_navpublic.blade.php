<ul>
    <li><a href="{{ route('home') }}" title="Home">Home</a></li>
    <li><a href="mailto:info@eventitalia.it" title="Contatti">Contatti</a></li>
    <li><a href="{{ route('where') }}" title="Dove Siamo">Dove Siamo</a></li>
    <li><a href="{{ route('catalog') }}" title="Catalogo Eventi">Catalogo Eventi</a></li>
    
    @guest
        <li><a href="{{ route('register') }}" class="highlight" title="Registrazione">Registrazione</a></li>
        <li><a href="{{ route('login') }}" class="highlight" title="Login">Login</a></li>
    @endguest

    @auth
        <li><a href="" title="Logout" class="highlight" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    @endauth
</ul>
