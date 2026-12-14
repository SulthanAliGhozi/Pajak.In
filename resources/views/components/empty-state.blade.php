@props([
    'title',
    'description',
    'actionHref' => null,
    'actionLabel' => null,
])

<div class="stitch-card p-8 text-center">
    <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F2F4F6] text-[#003A3E]">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <rect x="4" y="4" width="16" height="16" rx="3" />
            <path d="M8 10h8M8 14h5" stroke-linecap="round" />
        </svg>
    </div>
    <h3 class="font-headline text-lg font-semibold text-[#191C1E]">{{ $title }}</h3>
    <p class="mx-auto mt-1.5 max-w-md text-sm leading-relaxed text-[#404849]">{{ $description }}</p>
    @if ($actionHref && $actionLabel)
        <div class="mt-5">
            <a href="{{ $actionHref }}" class="civic-btn-primary">
                {{ $actionLabel }}
            </a>
        </div>
    @endif
</div>
