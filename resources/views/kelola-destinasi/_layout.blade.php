@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/kelola-destinasi.css') }}">
@endpush

@section('content')
  <header class="kd-header">
    <h1>Kelola Destinasi Wisata</h1>
    <p>TOUGAR | TOUR GARUT — Pengelolaan data destinasi</p>
  </header>

  <nav class="kd-nav">
    <a href="{{ route('beranda') }}">Beranda</a>
    <a href="{{ route('destinasi') }}">Destinasi</a>
    <a href="{{ route('kelola-destinasi.index') }}" class="active">Kelola Destinasi</a>
    <form method="POST" action="{{ route('logout') }}" style="display:inline">
      @csrf
      <button type="submit">Logout ({{ auth()->user()->name }})</button>
    </form>
  </nav>

  <main class="kd-wrap">
    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
      <div class="alert alert-error">
        <strong>Data belum valid:</strong>
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @yield('kd-content')
  </main>
@endsection
