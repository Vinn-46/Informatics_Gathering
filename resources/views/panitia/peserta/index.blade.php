@extends('layouts.app')

@section('title', 'Data Peserta')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        @include('partials.flash')

        <div class="mb-6">
            <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Panel panitia</p>
            <h1 class="mt-1 text-3xl font-bold text-slate-900">Data Peserta</h1>
        </div>

        @include('partials.panitia-nav', ['active' => 'peserta'])

        {{-- Versi ringkas: muncul di bawah navbar setelah kotak cari di bawahnya tergulung.
             Tombol dan Enter di sini mengirim form utama (form="search-full"), jadi filter status ikut. --}}
        <div class="search-mini-wrap">
            <div class="search-mini" data-search-mini="search-full">
                <input type="search" form="search-full" value="{{ $search }}" placeholder="Cari nama, NRP, username"
                    aria-label="Cari peserta" class="input">
                <button type="submit" form="search-full" class="btn-primary" aria-label="Terapkan"><i data-lucide="search"
                        class="size-4 shrink-0"></i> <span>Terapkan</span></button>
                <a href="{{ route('panitia.peserta.index') }}" class="btn-secondary" aria-label="Reset"><i
                        data-lucide="rotate-ccw" class="size-4 shrink-0"></i> <span>Reset</span></a>
            </div>
        </div>

        {{-- Cari dan filter --}}
        <form method="GET" action="{{ route('panitia.peserta.index') }}" id="search-full"
            class="card mb-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="lg:col-span-2">
                <label for="q" class="label">Cari</label>
                <input id="q" name="q" type="search" value="{{ $search }}"
                    placeholder="Nama, NRP, username, atau program studi" class="input">
            </div>

            <div>
                <label for="status_data" class="label">Status data</label>
                <select id="status_data" name="status_data" class="input">
                    <option value="">Semua</option>
                    @foreach (\App\Models\Peserta::DATA_STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected($dataStatus === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status_payment" class="label">Status pembayaran</label>
                <select id="status_payment" name="status_payment" class="input">
                    <option value="">Semua</option>
                    @foreach (\App\Models\Peserta::PAYMENT_STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected($paymentStatus === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="btn-stack flex gap-3 sm:col-span-2 lg:col-span-4">
                <button type="submit" class="btn-primary"><i data-lucide="search" class="size-4 shrink-0"></i>
                    Terapkan</button>
                <a href="{{ route('panitia.peserta.index') }}" class="btn-secondary"><i data-lucide="rotate-ccw"
                        class="size-4 shrink-0"></i> Reset</a>
            </div>
        </form>

        {{-- Tabel --}}
        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="table-stack w-full text-left text-sm sm:min-w-176">
                <thead class="border-b border-slate-200 bg-slate-50 text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Nama</th>
                        <th class="px-4 py-3 font-semibold">NRP</th>
                        <th class="px-4 py-3 font-semibold">Program studi</th>
                        <th class="px-4 py-3 font-semibold">Data</th>
                        <th class="px-4 py-3 font-semibold">Pembayaran</th>
                        <th class="px-4 py-3 font-semibold"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($peserta as $p)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-medium text-slate-900">
                                {{ $p->user->name }}
                                <span class="block text-xs font-normal text-slate-500">{{ $p->user->username }}</span>
                            </td>
                            <td data-label="NRP" class="px-4 py-3">{{ $p->nrp }}</td>
                            <td data-label="Program studi" class="px-4 py-3">{{ $p->program_studi }}</td>
                            <td data-label="Data" class="px-4 py-3">@include('partials.status-badge', [
                                'status' => $p->status_data,
                                'label' => $p->dataStatusLabel(),
                            ])</td>
                            <td data-label="Pembayaran" class="px-4 py-3">@include('partials.status-badge', [
                                'status' => $p->status_payment,
                                'label' => $p->paymentStatusLabel(),
                            ])</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('panitia.peserta.show', $p) }}"
                                    class="inline-flex items-center gap-1 font-semibold text-indigo-600 hover:underline">Detail
                                    <i data-lucide="arrow-right" class="size-3.5"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">Tidak ada peserta yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $peserta->links('partials.pagination') }}
        </div>
    </div>
@endsection
