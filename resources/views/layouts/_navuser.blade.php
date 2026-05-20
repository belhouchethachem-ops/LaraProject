<ul>
    <li><a href="{{ route('home') }}" title="Home">Home</a></li>
    <li><a href="{{ route('where') }}" title="Dove Siamo">Dove Siamo</a></li>
    <li><a href="mailto:info@eventitalia.it" title="Contatti">Contatti</a></li>
    <li><a href="{{ route('catalog') }}" title="Catalogo Eventi">Catalogo Eventi</a></li>
    <li><a href="{{ route('user.profile') }}" title="Profilo">Profilo</a></li>
    <li><a href="{{ route('user.history') }}" title="Cronologia Acquisti">Cronologia Acquisti</a></li>
    @auth
        <li><a href="" class="highlight" title="Logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    @endauth    
</ul>
   