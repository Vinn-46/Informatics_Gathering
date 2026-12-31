{{-- Isian data peserta. Dipakai di registrasi (langkah 1) dan di form ubah data. --}}
@php
    $p = $peserta ?? null;
@endphp
<div class="grid gap-4 sm:grid-cols-2">
    <p class="sm:col-span-2 text-xs text-slate-500">{{ __('Kolom bertanda') }} <span
            class="sm:col-span-2 text-red-600">*</span> {{ __('wajib diisi.') }}</p>

    <div class="sm:col-span-2">
        <label for="name" class="label label-required">{{ __('Nama lengkap') }}</label>
        <input id="name" name="name" type="text" value="{{ old('name', $p?->user?->name) }}" required
            maxlength="255" class="input">
        @error('name')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="nrp" class="label label-required">NRP</label>
        <input id="nrp" name="nrp" type="text" value="{{ old('nrp', $p?->nrp) }}" required maxlength="30"
            class="input">
        @error('nrp')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="program_studi" class="label label-required">{{ __('Program studi') }}</label>
        <select id="program_studi" name="program_studi" required class="input">
            <option value="">{{ __('Pilih program studi') }}</option>
            @foreach (config('event.program_studi') as $program)
                <option value="{{ $program }}" @selected(old('program_studi', $p?->program_studi) === $program)>{{ $program }}</option>
            @endforeach
        </select>
        @error('program_studi')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="no_telp" class="label label-required">{{ __('No. telepon / WhatsApp') }}</label>
        <input id="no_telp" name="no_telp" type="tel" value="{{ old('no_telp', $p?->no_telp) }}" required
            placeholder="081234567890" class="input">
        <p class="mt-1 text-xs text-slate-500">{{ __('Hanya angka, tanpa spasi atau strip.') }}</p>
        @error('no_telp')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="alergi" class="label">{{ __('Alergi') }}</label>
        <textarea id="alergi" name="alergi" rows="3" maxlength="1000"
            placeholder="{{ __('Contoh: kacang, seafood') }}" class="input">{{ old('alergi', $p?->alergi === \App\Models\Peserta::NO_ALLERGY ? '' : $p?->alergi) }}</textarea>
        <p class="mt-1 text-xs text-slate-500">
            {{ __('Jika tidak ada, kosongkan saja. Akan tercatat sebagai "Tidak Ada".') }}</p>
        @error('alergi')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <fieldset class="sm:col-span-2">
        <legend class="label label-required">{{ __('Pola makan') }}</legend>
        <div class="choice-group mt-1 flex flex-wrap gap-3">
            @foreach (\App\Models\Peserta::DIETS as $value => $dietLabel)
                <label
                    class="choice flex cursor-pointer items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50">
                    <input type="radio" name="pola_makan" value="{{ $value }}" @checked(old('pola_makan', $p?->pola_makan ?? 'normal') === $value)
                        class="text-indigo-600">
                    {{ $dietLabel }}
                </label>
            @endforeach
        </div>
        @error('pola_makan')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </fieldset>
</div>
