@extends('layouts.admin')

@section('title', 'Conferma Eliminazione Cliente')

@section('content')
<div class="static">
    <br><center><h1>Conferma eliminazione cliente</h1></center>
    <p style="text-align: center; color: #666;">Sei sicuro di voler eliminare questo cliente?</p>
    <br>

    <div style="width: 70%; margin: 0 auto; border: 1px solid #dee2e6; border-radius: 4px; padding: 20px; background-color: #f8f9fa;">
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="border-bottom: 1px solid #dee2e6;">
                <td style="padding: 10px; color: #666;">Nome:</td>
                <td style="padding: 10px; font-weight: bold;">{{ $user->name }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #dee2e6;">
                <td style="padding: 10px; color: #666;">Cognome:</td>
                <td style="padding: 10px; font-weight: bold;">{{ $user->surname }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #dee2e6;">
                <td style="padding: 10px; color: #666;">Data di nascita:</td>
                <td style="padding: 10px; font-weight: bold;">{{ $user->dob ? $user->dob->format('d/m/Y') : 'N/D' }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #dee2e6;">
                <td style="padding: 10px; color: #666;">Email:</td>
                <td style="padding: 10px; font-weight: bold;">{{ $user->email }}</td>
            </tr>
            <tr>
                <td style="padding: 10px; color: #666;">Username:</td>
                <td style="padding: 10px; font-weight: bold;">{{ $user->username }}</td>
            </tr>
        </table>
    </div>

    <div style="text-align: center; padding: 30px;">
        <form action="{{ route('admin.clients.delete', $user->id) }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn-delete">CONFERMA ELIMINAZIONE</button>
        </form>
        <a href="{{ route('admin.clients') }}" class="btn-cancel">ANNULLA</a>
    </div>
</div>

<style>
    .btn-delete {
        background-color: #d32f2f;
        color: white;
        padding: 12px 24px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
        margin-right: 15px;
    }
    .btn-cancel {
        background-color: #e9ecef;
        color: #495057;
        padding: 12px 24px;
        text-decoration: none;
        border-radius: 4px;
        font-weight: bold;
        border: 1px solid #ced4da;
    }
</style>
@endsection
