@props([
    'title',
    'description',
    'actionHref' => null,
    'actionLabel' => null,
])

<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-8 text-center">
    <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <rect x="4" y="4" width="16" height="16" rx="3" />
            <path d="M8 10h8M8 14h5" stroke-linecap="round" />
        </svg>
    </div>
    <h3 class="font-headline text-lg font-semibold text-slate-900">{{ $title }}</h3>
    <p class="mx-auto mt-1.5 max-w-md text-sm leading-relaxed text-slate-600">{{ $description }}</p>
    @if ($actionHref && $actionLabel)
        <div class="mt-5">
            <a href="{{ $actionHref }}" class="inline-flex items-center justify-center bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-4 py-2.5 rounded-lg shadow-sm text-sm transition">
                {{ $actionLabel }}
            </a>
        </div>
    @endif
</div>
