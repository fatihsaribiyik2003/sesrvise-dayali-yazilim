<?php

use Livewire\Volt\Component;
use App\Models\University;

new class extends Component {
    public $universities;

    public function mount()
    {
        $this->universities = University::all();
    }
}; ?>

<section id="universities" class="py-20 bg-white">
    <div class="max-w-[1400px] mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-5xl font-bold text-gray-800 mb-4 relative inline-block">
                Partner Universities
                <div class="absolute -bottom-3 left-1/2 transform -translate-x-1/2 w-24 h-1 bg-corp-blue-light rounded-full"></div>
            </h2>
            <p class="text-gray-600 mt-6 max-w-2xl mx-auto text-lg">We work with prestigious universities around the world.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-8 items-center">
            @foreach($universities as $uni)
            <a href="/universiteler/{{ $uni->slug }}".hover class="flex justify-center p-4 grayscale hover:grayscale-0 transition-all duration-300">
                @if($uni->logo)
                    <img src="{{ $uni->logo }}" alt="{{ $uni->name }}" class="max-h-16 object-contain" />
                @else
                    <div class="text-lg font-bold text-gray-400 text-center">{{ $uni->name }}</div>
                @endif
            </a>
            @endforeach
        </div>
        
        <div class="mt-12 text-center">
            <a href="{{ route('universities') }}".hover class="inline-flex items-center gap-2 text-corp-blue-light font-semibold hover:text-corp-blue-dark transition-colors">
                View All
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>
    </div>
</section>

