@if (session('success'))
    <div
        class="flex items-start gap-2 mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
        <i data-lucide="circle-check" class="mt-0.5 size-4 shrink-0"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div
        class="flex items-start gap-2 mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
        <i data-lucide="circle-alert" class="mt-0.5 size-4 shrink-0"></i>
        <span>{{ session('error') }}</span>
    </div>
@endif
