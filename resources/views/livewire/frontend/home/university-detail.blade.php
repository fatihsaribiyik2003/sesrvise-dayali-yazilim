<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new
#[Layout('components.layouts.frontend-inside')]
class extends Component {
    public string $slug;
    public array $university = [];
    public array $groupedPrograms = [];
    public bool $notFound = false;

    public function mount(string $slug)
    {
        $this->slug = $slug;

        $universityModel = \App\Models\University::with('programs')->where('slug', $this->slug)->firstOrFail();
        
        if (!$universityModel) {
            $this->notFound = true;
            return;
        }

        $this->university = $universityModel->toArray();

        $grouped = [];
        foreach ($universityModel->programs as $program) {
            $grouped[$program->degree][] = $program->toArray();
        }
        $this->groupedPrograms = $grouped;
    }
}; ?>

@if($notFound)
    <div style="padding-top: 180px; padding-bottom: 80px; min-height: 70vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding-left: 20px; padding-right: 20px; text-align: center; background-color: #f9fafb;">
        <div style="background-color: white; padding: 48px 40px; border-radius: 24px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.025); border: 1px solid #f3f4f6; max-width: 550px; width: 100%;">
            <svg style="width: 88px; height: 88px; color: #d1d5db; margin: 0 auto 28px auto;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            <h2 style="font-size: 26px; font-weight: 700; color: #111827; margin-bottom: 16px; font-family: inherit;">Üniversite Bilgileri Hazırlanıyor</h2>
            <p style="color: #6b7280; font-size: 16px; margin-bottom: 36px; line-height: 1.6; font-family: inherit;">Bu üniversiteye ait kayıt şartları ve güncel bölüm ücretleri veri tabanımıza eklenme aşamasındadır. Lütfen daha sonra tekrar kontrol ediniz.</p>
            <a href="{{ route('home') }}" style="display: inline-flex; align-items: center; justify-content: center; padding: 14px 36px; font-size: 16px; font-weight: 500; border-radius: 12px; color: white; background-color: #27a4d9; text-decoration: none; box-shadow: 0 4px 6px -1px rgba(39, 164, 217, 0.25);">
                Anasayfaya Dön
            </a>
        </div>
    </div>
@else
    <div class="pt-24 min-h-screen bg-gray-50 pb-20">
        <!-- Hero Component -->
        @livewire('components.university.hero', ['university' => $university])

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-10">
            <!-- Programs Component -->
            @livewire('components.university.programs', [
                'programs' => $groupedPrograms,
                'discountHeaders' => $university['discount_headers'] ?? ['d10' => '%10 Discount', 'd15' => '%15 Advance'],
                'discountNote' => $university['discount_note'] ?? ''
            ])
        </div>
    </div>
@endif
