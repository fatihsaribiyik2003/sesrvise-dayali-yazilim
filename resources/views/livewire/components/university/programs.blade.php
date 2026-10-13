<?php

use Livewire\Volt\Component;

new class extends Component {
    public string $activeTab = '';

    public array $programs = [];
    public array $discountHeaders = [];
    public string $discountNote = '';

    public function mount(array $programs = [], array $discountHeaders = [], string $discountNote = '')
    {
        $this->programs = $programs;
        $this->discountHeaders = $discountHeaders;
        $this->discountNote = $discountNote;
        
        if (!empty($programs)) {
            $this->activeTab = array_key_first($programs);
        }
    }
}; ?>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 font-serif">Academic Programs & Tuition Fees</h2>
            <p class="text-gray-500 text-sm mt-1">2025-2026 Academic Year</p>
        </div>
        
        <!-- Tabs -->
        <div class="flex space-x-2 bg-gray-100/80 p-1 rounded-xl overflow-x-auto hide-scrollbar">
            @foreach(array_keys($programs) as $tab)
                <button 
                    wire:click="$set('activeTab', '{{ $tab }}')"
                    class="px-5 py-2 text-sm font-medium rounded-lg transition-all duration-200 whitespace-nowrap
                        {{ $activeTab === $tab ? 'bg-white text-[#2a85c8] shadow-sm ring-1 ring-gray-900/5' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-200/50' }}"
                >
                    {{ $tab }}
                </button>
            @endforeach
        </div>
    </div>

    @if(empty($programs))
        <div class="mt-8 text-center py-12 bg-gray-50 rounded-xl border border-dashed border-gray-300">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h3 class="mt-2 text-sm font-semibold text-gray-900">Tuition Fees & Programs</h3>
            <p class="mt-1 text-sm text-gray-500">The programs and tuition fees for the 2025-2026 Academic Year will be announced soon.</p>
        </div>
    @else
        <!-- Programs Table -->
        <div class="overflow-x-auto rounded-xl border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-semibold text-gray-900">Program Name</th>
                        <th scope="col" class="px-6 py-4 font-semibold text-gray-900">Faculty</th>
                        <th scope="col" class="px-6 py-4 font-semibold text-gray-900">Language</th>
                        <th scope="col" class="px-6 py-4 font-semibold text-gray-900 text-right">Tuition Fee</th>
                        @if(($discountHeaders['d10'] ?? '') !== '-')
                            <th scope="col" class="px-6 py-4 font-semibold text-gray-900 text-right">{{ $discountHeaders['d10'] ?? '%10 Discount' }}</th>
                        @endif
                        @if(($discountHeaders['d15'] ?? '') !== '-')
                            <th scope="col" class="px-6 py-4 font-semibold text-gray-900 text-right">{{ $discountHeaders['d15'] ?? '%15 Advance' }}</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @if(isset($programs[$activeTab]))
                        @foreach($programs[$activeTab] as $program)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $program['name'] ?? '' }}</div>
                                    <div class="text-gray-500 text-xs mt-0.5">{{ $program['name_en'] ?? '' }}</div>
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ $program['faculty'] ?? '' }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10">
                                        {{ $program['lang'] ?? '' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right font-medium text-gray-900">{{ $program['fee'] ?? '' }}</td>
                                @if(($discountHeaders['d10'] ?? '') !== '-')
                                    <td class="px-6 py-4 text-right font-medium text-emerald-600">{{ $program['d10'] ?? '' }}</td>
                                @endif
                                @if(($discountHeaders['d15'] ?? '') !== '-')
                                    <td class="px-6 py-4 text-right font-medium text-[#2a85c8]">{{ $program['d15'] ?? '' }}</td>
                                @endif
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Information Alert -->
        <div class="mt-6 rounded-xl bg-blue-50 p-4 ring-1 ring-blue-100">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-[#2a85c8]" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a.75.75 0 000 1.5h.253a.25.25 0 01.244.304l-.459 2.066A1.75 1.75 0 0010.747 15H11a.75.75 0 000-1.5h-.253a.25.25 0 01-.244-.304l.459-2.066A1.75 1.75 0 009.253 9H9z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3 flex-1 md:flex md:justify-between">
                    <p class="text-sm text-blue-800">{{ $discountNote ?: '15% Advance Payment Discount is applied when the full tuition fee is paid upfront during registration.' }}</p>
                    <p class="mt-3 text-sm md:ml-6 md:mt-0">
                        <a.hover href="/basvur" class="whitespace-nowrap font-medium text-[#2a85c8] hover:text-blue-700">Apply Now <span aria-hidden="true">&rarr;</span></a>
                    </p>
                </div>
            </div>
        </div>
    @endif
</div>

