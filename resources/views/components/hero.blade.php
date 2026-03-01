@props([
    'title',
    'subtitle' => null,
    'image' => null,
])

<section class="relative overflow-hidden {{ $image ? 'min-h-[400px]' : 'min-h-[280px]' }} flex items-center">
    @if($image)
        <img src="{{ $image }}" alt="{{ $title }}" class="absolute inset-0 w-full h-full object-cover">
    @endif

    <!-- Gradient overlay -->
    <div class="absolute inset-0 {{ $image ? 'bg-gradient-to-r from-pwani-900/90 via-pwani-900/70 to-pwani-800/50' : 'bg-gradient-to-br from-pwani-800 via-pwani-700 to-pwani-600' }}"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16 w-full">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-3">{{ $title }}</h1>
        @if($subtitle)
            <p class="text-lg sm:text-xl text-pwani-100 max-w-2xl">{{ $subtitle }}</p>
        @endif
        {{ $slot }}
    </div>
</section>
