@extends('layouts.app')

@section('title', 'Suma de 2 números')

@section('content')
    <h1>Suma de 2 números</h1>

    <form action="{{ route('suma') }}" method="POST">
        @csrf
        <label for="num1">Número 1:</label>
        <input type="number" name="num1" id="num1" required>
        <br>

        <label for="num2">Número 2:</label>
        <input type="number" name="num2" id="num2" required>
        <br>

        <button type="submit">Sumar</button>
    </form>

    @if(isset($resultado))
        <h2>Resultado: {{ $resultado }}</h2>
    @endif
@endsection
