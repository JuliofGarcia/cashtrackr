@extends('layouts.auth')


@section('title')
    Administra tus Presupuestos
@endsection

@section('auth-content')
    @if (session('success'))
        <p class="my-10 text-center border border-green-400 bg-green-200 text-black-700 py-3 text-sm">{{session('success')}}</p>
    @endif
@endsection