<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<section id="faqs" class="py-20 bg-gray-50">
    <div class="max-w-3xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-5xl font-bold text-gray-800 mb-4 relative inline-block">
                Frequently Asked Questions
                <div class="absolute -bottom-3 left-1/2 transform -translate-x-1/2 w-24 h-1 bg-corp-blue-light rounded-full"></div>
            </h2>
        </div>

        <div class="space-y-4" x-data="{ selected: 1 }">
            <!-- FAQ 1 -->
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm transition-all duration-300">
                <button @click="selected !== 1 ? selected = 1 : selected = null" class="w-full text-left px-6 py-4 flex justify-between items-center focus:outline-none">
                    <span class="font-semibold text-gray-800" :class="selected === 1 ? 'text-corp-blue-light' : ''">How does the consulting process work?</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300 text-gray-500" :class="selected === 1 ? 'rotate-180 text-corp-blue-light' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="selected === 1" x-collapse>
                    <div class="px-6 pb-4 text-gray-600 leading-relaxed border-t border-gray-100 pt-4">
                        First, we meet with you to understand your goals. Then, we determine the best options for your budget and academic status and manage your application process from start to finish.
                    </div>
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm transition-all duration-300">
                <button @click="selected !== 2 ? selected = 2 : selected = null" class="w-full text-left px-6 py-4 flex justify-between items-center focus:outline-none">
                    <span class="font-semibold text-gray-800" :class="selected === 2 ? 'text-corp-blue-light' : ''">Which countries do you send students to?</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300 text-gray-500" :class="selected === 2 ? 'rotate-180 text-corp-blue-light' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="selected === 2" x-collapse>
                    <div class="px-6 pb-4 text-gray-600 leading-relaxed border-t border-gray-100 pt-4">
                        We have agreements with elite educational institutions in the USA, UK, Canada, Australia, and many European countries.
                    </div>
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm transition-all duration-300">
                <button @click="selected !== 3 ? selected = 3 : selected = null" class="w-full text-left px-6 py-4 flex justify-between items-center focus:outline-none">
                    <span class="font-semibold text-gray-800" :class="selected === 3 ? 'text-corp-blue-light' : ''">Do you help with visa applications?</span>
                    <svg class="w-5 h-5 transform transition-transform duration-300 text-gray-500" :class="selected === 3 ? 'rotate-180 text-corp-blue-light' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="selected === 3" x-collapse>
                    <div class="px-6 pb-4 text-gray-600 leading-relaxed border-t border-gray-100 pt-4">
                        Yes, we assist you in preparing a complete visa application file through our expert visa consultants.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
