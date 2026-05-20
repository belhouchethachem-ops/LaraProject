@extends('layouts.user')

@section('title', 'Profilo Utente')

@section('content')
<div class="static">
    <br><center><h1>Profilo Utente</h1></center>
    <p style="text-align: center; color: #666;">Gestisci i tuoi dati personali</p>
    <hr>
    <br>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 20px; text-align: center;">
            {{ session('success') }}
        </div>
    @endif

    <div style="width: 60%; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #ddd;">
        <form action="{{ route('user.profile.update') }}" method="POST">
            @csrf
            <table style="width: 100%;">
                <tr>
                    <td style="padding: 10px; text-align: right;"><strong>Nome:</strong></td>
                    <td><input type="text" name="name" value="{{ $user->name }}" required style="width: 100%; padding: 5px;"></td>
                </tr>
                <tr>
                    <td style="padding: 10px; text-align: right;"><strong>Cognome:</strong></td>
                    <td><input type="text" name="surname" value="{{ $user->surname }}" required style="width: 100%; padding: 5px;"></td>
                </tr>
                <tr>
                    <td style="padding: 10px; text-align: right;"><strong>Data di nascita:</strong></td>
                    <td><input type="date" name="birthdate" value="{{ $user->dob ? $user->dob->format('Y-m-d') : '' }}" required style="width: 100%; padding: 5px;"></td>
                </tr>
                <tr>
                    <td style="padding: 10px; text-align: right;"><strong>Email:</strong></td>
                    <td><input type="email" name="email" value="{{ $user->email }}" required style="width: 100%; padding: 5px;"></td>
                </tr>
                <tr>
                    <td style="padding: 10px; text-align: right;"><strong>Nuova Password (opzionale):</strong></td>
                    <td><input type="password" name="password" style="width: 100%; padding: 5px;"></td>
                </tr>
                <tr>
                    <td colspan="2" style="padding-top: 20px; text-align: center;">
                        <button type="submit" style="background: #2b61cc; color: white; padding: 10px 20px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">
                            Salva Modifiche
                        </button>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>
@endsection
