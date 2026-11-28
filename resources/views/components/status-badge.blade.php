@props(['status', 'label' => null])

@php
    $normalized = strtolower((string) $status);
    $styles = match ($normalized) {
        'approved', 'active', 'published' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
        'rejected', 'inactive' => 'bg-rose-100 text-rose-800 border-rose-300',
        default => 'bg-amber-100 text-amber-900 border-amber-300',
    };
    $defaultLabel = match ($normalized) {
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'active' => 'Aktif',
        'inactive' => 'Belum Aktif',
        'published' => 'Dipublikasikan',
        default => 'Menunggu Verifikasi',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-semibold {$styles}"]) }}>
    @if (in_array($normalized, ['approved', 'active', 'published'], true))
        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
        </svg>
    @elseif (in_array($normalized, ['rejected', 'inactive'], true))
        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z" clip-rule="evenodd" />
        </svg>
    @else
        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm.75-13a.75.75 0 0 0-1.5 0v5c0 .414.336.75.75.75h4a.75.75 0 0 0 0-1.5h-3.25V5Z" clip-rule="evenodd" />
        </svg>
    @endif
    <span>{{ $label ?? $defaultLabel }}</span>
</span>
