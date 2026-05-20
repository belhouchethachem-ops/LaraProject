<ul>
    <li><a href="{{ route('admin.clients') }}" title="Gestione Clienti">Gestione Clienti</a></li>
    <li><a href="{{ route('admin.organizers') }}" title="Gestione Organizzatori">Gestione Organizzatori</a></li>
    <li><a href="{{ route('admin.reports.global') }}" title="Report vendite globali">Report vendite globali</a></li>
    @auth
        <li><a href="" class="highlight" title="Logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    @endauth    
</ul>
   