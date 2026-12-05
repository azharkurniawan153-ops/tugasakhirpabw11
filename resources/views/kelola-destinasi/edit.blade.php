@extends('kelola-destinasi._layout')

@section('title', 'Edit Destinasi - TOUGAR')

@section('kd-content')
  <div class="panel">
    <h2 style="color:#006d77;margin-bottom:18px">Edit Destinasi</h2>
    <form method="POST" action="{{ route('kelola-destinasi.update', $destinasi) }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      @include('kelola-destinasi._form')
      <button type="submit" class="btn btn-primary">Perbarui</button>
      <a href="{{ route('kelola-destinasi.index') }}" class="btn btn-light">Batal</a>
    </form>
  </div>
@endsection
