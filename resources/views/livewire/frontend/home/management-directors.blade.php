<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new
#[Layout('components.layouts.frontend-inside')]
class extends Component {
    //
}; ?>

<div class="flex items-center justify-center min-h-screen bg-gray-100 p-4">
    <div class="text-center bg-white p-10 rounded-xl shadow-2xl border-t-4 border-corp-blue-light max-w-lg w-full">
        <h1 class="text-6xl font-extrabold text-gray-800 mb-4 tracking-tight">
            Çok Yakında
        </h1>

        <p class="text-xl text-gray-600 mb-8">
            Şu anda bu sayfa üzerinde hummalı bir çalışma yürütülmektedir. En kısa sürede yeni içeriğimizle karşınızda olacağız!
        </p>

        <div class="flex justify-center mb-6">
            <svg class="animate-spin h-8 w-8 text-corp-blue-light" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </div>

        <p class="text-sm text-gray-500">
            Gelişmelerden haberdar olmak için bizi takipte kalın.
        </p>
    </div>
</div>
