{{-- Form tambah/ubah jadwal. Variabel: $action, $method ('POST' atau 'PUT'), $timeline (opsional), $submit --}}
@php
    $t = $timeline ?? null;
@endphp
<form method="POST" action="{{ $action }}" class="grid gap-4 sm:grid-cols-2">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <p class="sm:col-span-2 text-xs text-slate-500">{{ __('Kolom bertanda') }} <span
            class="sm:col-span-2 text-red-600">*</span> {{ __('wajib diisi.') }}</p>

    <div class="sm:col-span-2">
        <label for="judul" class="label label-required">{{ __('Judul kegiatan') }}</label>
        <input id="judul" name="judul" type="text" value="{{ old('judul', $t?->judul) }}" required
            maxlength="255" class="input">
        @error('judul')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="waktu_mulai" class="label label-required">{{ __('Tanggal mulai') }}</label>
        <input id="waktu_mulai" name="waktu_mulai" type="text" data-datepicker placeholder="dd/mm/yyyy"
            value="{{ old('waktu_mulai', $t?->waktu_mulai?->format('Y-m-d')) }}" required class="input">
        @error('waktu_mulai')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="waktu_selesai" class="label">{{ __('Tanggal selesai (opsional)') }}</label>
        <input id="waktu_selesai" name="waktu_selesai" type="text" data-datepicker placeholder="dd/mm/yyyy"
            value="{{ old('waktu_selesai', $t?->waktu_selesai?->format('Y-m-d')) }}" class="input">
        @error('waktu_selesai')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="lokasi" class="label">{{ __('Lokasi (opsional)') }}</label>
        <input id="lokasi" name="lokasi" type="text" value="{{ old('lokasi', $t?->lokasi) }}" maxlength="255"
            class="input">
        @error('lokasi')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="deskripsi" class="label">{{ __('Deskripsi (opsional)') }}</label>
        <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="1000" class="input">{{ old('deskripsi', $t?->deskripsi) }}</textarea>
        @error('deskripsi')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="btn-stack flex flex-wrap gap-3 sm:col-span-2">
        <button type="submit" class="btn-primary"><i data-lucide="save" class="size-4 shrink-0"></i>
            {{ $submit }}</button>
        @if ($t)
            <a href="{{ route('panitia.event-settings') }}" class="btn-secondary"><i data-lucide="x"
                    class="size-4 shrink-0"></i> {{ __('Batal') }}</a>
        @endif
    </div>
</form>
