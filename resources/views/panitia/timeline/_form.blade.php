{{-- Form tambah/ubah jadwal. Variabel: $action, $method ('POST' atau 'PUT'), $timeline (opsional), $submit --}}
@php
    $t = $timeline ?? null;
@endphp
<form method="POST" action="{{ $action }}" class="grid gap-4 sm:grid-cols-2">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="sm:col-span-2">
        <label for="judul" class="label">Judul kegiatan</label>
        <input id="judul" name="judul" type="text" value="{{ old('judul', $t?->judul) }}" required maxlength="255" class="input">
        @error('judul') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="waktu_mulai" class="label">Waktu mulai</label>
        <input id="waktu_mulai" name="waktu_mulai" type="datetime-local" value="{{ old('waktu_mulai', $t?->waktu_mulai?->format('Y-m-d\TH:i')) }}" required class="input">
        @error('waktu_mulai') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="waktu_selesai" class="label">Waktu selesai (opsional)</label>
        <input id="waktu_selesai" name="waktu_selesai" type="datetime-local" value="{{ old('waktu_selesai', $t?->waktu_selesai?->format('Y-m-d\TH:i')) }}" class="input">
        @error('waktu_selesai') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="lokasi" class="label">Lokasi (opsional)</label>
        <input id="lokasi" name="lokasi" type="text" value="{{ old('lokasi', $t?->lokasi) }}" maxlength="255" class="input">
        @error('lokasi') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="deskripsi" class="label">Deskripsi (opsional)</label>
        <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="1000" class="input">{{ old('deskripsi', $t?->deskripsi) }}</textarea>
        @error('deskripsi') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-wrap gap-3 sm:col-span-2">
        <button type="submit" class="btn-primary">{{ $submit }}</button>
        @if ($t)
            <a href="{{ route('panitia.timeline.index') }}" class="btn-secondary">Batal</a>
        @endif
    </div>
</form>