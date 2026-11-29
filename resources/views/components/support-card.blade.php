@props(['href', 'title'])

<a href="{{ $href }}" class="group block bg-white rounded px-8 py-10 text-center shadow-[0_2px_10px_rgba(20,40,80,0.18)] hover:shadow-[0_6px_18px_rgba(20,40,80,0.28)] transition duration-150">
    <div class="mx-auto flex h-28 w-28 items-center justify-center rounded-full bg-brand-50 group-hover:bg-brand-100 transition duration-150">
        <svg class="h-14 w-14 text-brand-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            {{ $icon }}
        </svg>
    </div>
    <h3 class="mt-6 text-xl font-semibold text-brand-500">{{ $title }}</h3>
    <p class="mt-3 text-sm text-gray-600">{{ $slot }}</p>
</a>