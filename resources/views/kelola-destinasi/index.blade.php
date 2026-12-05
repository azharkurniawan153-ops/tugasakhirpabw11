@extends('kelola-destinasi._layout')

@section('title', 'Kelola Destinasi - TOUGAR')

@section('kd-content')
  <div class="kd-bar">
    <h2>Daftar Destinasi ({{ $destinasis->total() }})</h2>
    <a href="{{ route('kelola-destinasi.create') }}" class="btn btn-primary">+ Tambah Destinasi</a>
  </div>

  @if ($destinasis->count())
    <div class="grid">
      @foreach ($destinasis as $d)
        <article class="card">
          <img src="{{ asset('storage/'.$d->gambar) }}" alt="{{ $d->nama }}">
          <div class="card-body">
            <h3>{{ $d->nama }}</h3>
            <span class="muted">📍 {{ $d->lokasi }}</span>
            <span class="price">Rp {{ number_format($d->harga_tiket, 0, ',', '.') }}</span>
            <p class="muted">{{ \Illuminate\Support\Str::limit($d->deskripsi, 90) }}</p>
            <div class="actions">
              <a href="{{ route('kelola-destinasi.show', $d) }}" class="btn btn-light btn-sm">Detail</a>
              <a href="{{ route('kelola-destinasi.edit', $d) }}" class="btn btn-warn btn-sm">Edit</a>
              @if ($d->brosur)
                <a href="{{ asset('storage/'.$d->brosur) }}" class="btn btn-light btn-sm" download>Unduh Brosur</a>
              @endif
              <form method="POST" action="{{ route('kelola-destinasi.destroy', $d) }}"
                    onsubmit="return confirm('Hapus destinasi {{ e($d->nama) }}? File juga akan dihapus.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
              </form>
            </div>
          </div>
        </article>
      @endforeach
    </div>

    <div class="pager">
      @if ($destinasis->onFirstPage())
        <span class="off">&laquo; Sebelumnya</span>
      @else
        <a href="{{ $destinasis->previousPageUrl() }}">&laquo; Sebelumnya</a>
      @endif
      <span class="cur">{{ $destinasis->currentPage() }} / {{ $destinasis->lastPage() }}</span>
      @if ($destinasis->hasMorePages())
        <a href="{{ $destinasis->nextPageUrl() }}">Berikutnya &raquo;</a>
      @else
        <span class="off">Berikutnya &raquo;</span>
      @endif
    </div>
  @else
    <div class="empty">
      <p>Belum ada data destinasi.</p>
      <p style="margin-top:12px"><a href="{{ route('kelola-destinasi.create') }}" class="btn btn-primary">Tambah destinasi pertama</a></p>
    </div>
  @endif
@endsection
