<ul>
    <li><a href="{{ route('organizer.events') }}" title="Gestione Eventi">Gestione Eventi</a></li>
    @auth
        <li><a href="" class="highlight" title="Logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    @endauth    
</ul>
