<form action="{{ route('catalog.filter') }}" method="GET" style="display: inline-block; margin-right: 20px;">
@can('showDescription')
    <input type="text" name="desc" placeholder="Cerca per descrizione (es. conc*)" value="{{ $searchTerm ?? '' }}">
@endcan
    <select name="city">
        <option value="">Tutte le città</option>
        @foreach($cities as $cityOption)
            <option value="{{ $cityOption }}" {{ ($selectedCity ?? '') == $cityOption ? 'selected' : '' }}>{{ $cityOption }}</option>
        @endforeach
    </select>
    <button type="submit">Cerca</button>
</form>