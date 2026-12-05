@extends('kelola-destinasi._layout')

@section('title', $destinasi->nama.' - TOUGAR')

@section('kd-content')
  <div class="panel detail">
    <img src="{{ asset('storage/'.$destinasi->gambar) }}" alt="{{ $destinasi->nama }}">
    <h2 style="color:#006d77;margin-bottom:14px">{{ $destinasi->nama }}</h2>
    <dl>
      <dt>Lokasi</dt><dd>{{ $destinasi->lokasi }}</dd>
      <dt>Harga Tiket</dt><dd>Rp {{ number_format($destinasi->harga_tiket, 0, ',', '.') }}</dd>
      <dt>Deskripsi</dt><dd>{!! nl2br(e($destinasi->deskripsi)) !!}</dd>
      <dt>Path Gambar</dt><dd class="muted">{{ $destinasi->gambar }}</dd>
      <dt>Brosur</dt>
      <dd>
        @if ($destinasi->brosur)
          <a href="{{ asset('storage/'.$destinasi->brosur) }}" class="btn btn-light btn-sm" download>Unduh Brosur (PDF)</a>
        @else
          <span class="muted">Tidak ada brosur</span>
        @endif
      </dd>
    </dl>
    <a href="{{ route('kelola-destinasi.edit', $destinasi) }}" class="btn btn-warn">Edit</a>
    <a href="{{ route('kelola-destinasi.index') }}" class="btn btn-light">Kembali</a>
  </div>
@endsection
