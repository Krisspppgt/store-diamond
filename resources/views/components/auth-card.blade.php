@props(['title', 'subtitle' => null])

<div class="w-full max-w-md mx-auto">
    <div class="bg-brand-surface border border-brand-surfacelight rounded-xl p-6 sm:p-8"
         style="clip-path: polygon(0 0, 100% 0, 100% 96%, 96% 100%, 0 100%)">

        <div class="mb-6">
            <h2 class="font-display font-semibold text-2xl text-brand-text">{{ $title }}</h2>
            @if ($subtitle)
                <p class="text-brand-muted text-sm mt-1">{{ $subtitle }}</p>
            @endif
        </div>

        {{ $slot }}
    </div>
</div>
