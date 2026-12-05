@extends('kelola-destinasi._layout')

@section('title', 'Tambah Destinasi - TOUGAR')

@section('kd-content')
  <div class="panel">
    <h2 style="color:#006d77;margin-bottom:18px">Tambah Destinasi</h2>
    <form method="POST" action="{{ route('kelola-destinasi.store') }}" enctype="multipart/form-data">
      @csrf
      @include('kelola-destinasi._form')
      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="{{ route('kelola-destinasi.index') }}" class="btn btn-light">Batal</a>
    </form>
  </div>
@endsection
