@php $d = $destinasi ?? null; @endphp

<div class="field">
  <label for="nama">Nama Destinasi</label>
  <input type="text" id="nama" name="nama" value="{{ old('nama', $d?->nama) }}" required>
  @error('nama')<div class="err">{{ $message }}</div>@enderror
</div>

<div class="field">
  <label for="lokasi">Lokasi</label>
  <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $d?->lokasi) }}" required>
  @error('lokasi')<div class="err">{{ $message }}</div>@enderror
</div>

<div class="field">
  <label for="harga_tiket">Harga Tiket (Rp)</label>
  <input type="number" id="harga_tiket" name="harga_tiket" min="0" value="{{ old('harga_tiket', $d?->harga_tiket ?? 0) }}" required>
  @error('harga_tiket')<div class="err">{{ $message }}</div>@enderror
</div>

<div class="field">
  <label for="deskripsi">Deskripsi</label>
  <textarea id="deskripsi" name="deskripsi" required>{{ old('deskripsi', $d?->deskripsi) }}</textarea>
  @error('deskripsi')<div class="err">{{ $message }}</div>@enderror
</div>

<div class="field">
  <label for="gambar">Gambar {{ $d ? '(kosongkan jika tidak diganti)' : '' }}</label>
  @if ($d)
    <img src="{{ asset('storage/'.$d->gambar) }}" alt="{{ $d->nama }}" class="preview">
  @endif
  <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp" {{ $d ? '' : 'required' }}>
  <div class="hint">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
  @error('gambar')<div class="err">{{ $message }}</div>@enderror
</div>

<div class="field">
  <label for="brosur">Brosur PDF (opsional)</label>
  @if ($d && $d->brosur)
    <p class="muted" style="margin-bottom:6px">
      Brosur saat ini: <a href="{{ asset('storage/'.$d->brosur) }}" target="_blank">{{ basename($d->brosur) }}</a>
      &nbsp;<label style="font-weight:400"><input type="checkbox" name="hapus_brosur" value="1"> hapus brosur</label>
    </p>
  @endif
  <input type="file" id="brosur" name="brosur" accept=".pdf">
  <div class="hint">Format PDF. Maksimal 5 MB.</div>
  @error('brosur')<div class="err">{{ $message }}</div>@enderror
</div>
