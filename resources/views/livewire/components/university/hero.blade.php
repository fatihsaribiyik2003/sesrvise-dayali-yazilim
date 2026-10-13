<?php

use Livewire\Volt\Component;

new class extends Component {
    public array $university;
}; ?>

<div class="relative w-full h-80 md:h-96 bg-gray-900 overflow-hidden">
    <!-- Background Image -->
    <img src="{{ $university['image'] }}" alt="{{ $university['name'] }}" class="absolute inset-0 w-full h-full object-cover opacity-40">
    
    <!-- Gradient Overlay -->
    <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40 to-transparent"></div>

    <div class="absolute inset-0 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col justify-end pb-24">
        <div class="flex items-center gap-6">
            <div class="bg-white p-2 rounded-2xl shadow-xl flex-shrink-0">
                <img src="{{ $university['logo'] ?? 'https://ui-avatars.com/api/?name='.urlencode($university['name'] ?? 'U').'&background=random' }}" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($university['name'] ?? 'U') }}&background=random';" alt="{{ $university['name'] ?? 'University' }} Logo" class="h-20 w-20 md:h-28 md:w-28 object-contain rounded-xl">
            </div>
            <div>
                <h1 class="text-3xl md:text-5xl font-bold text-white tracking-tight font-serif mb-2">{{ $university['name'] }}</h1>
                <p class="text-gray-300 text-sm md:text-base max-w-2xl">{{ $university['description'] }}</p>
            </div>
        </div>
    </div>
</div>
