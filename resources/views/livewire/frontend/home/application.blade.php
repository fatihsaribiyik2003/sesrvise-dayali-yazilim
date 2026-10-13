<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Application;
use Livewire\WithFileUploads;

new
#[Layout('components.layouts.frontend-inside')]
class extends Component {
    use WithFileUploads;

    public int $step = 1;
    public bool $isSubmitted = false;
    public bool $kvkk = false;

    // Step 1: Service Type
    public string $serviceType = '';

    // Step 2: Details
    public string $damageDetail = '';
    public string $fabricPreference = '';
    public string $characterType = '';
    public string $personalizationText = '';
    public string $corporateSize = '';
    
    public $photo; // Fotoğraf yükleme değişkeni

    // Step 3: Date & Time
    public string $appointmentDate = '';
    public string $appointmentTime = '';

    // Step 4: Contact Info
    public string $name = '';
    public string $surname = '';
    public string $phone = '';
    public string $email = '';
    public string $notes = '';

    public function nextStep()
    {
        if ($this->step === 1) {
            $this->validate(['serviceType' => 'required'], ['serviceType.required' => 'Lütfen bir hizmet türü seçiniz.']);
        } elseif ($this->step === 2) {
            if ($this->serviceType === 'repair') {
                $this->validate(['damageDetail' => 'required'], ['damageDetail.required' => 'Lütfen hasar detayını belirtin.']);
            } elseif ($this->serviceType === 'new_sewing') {
                $this->validate([
                    'fabricPreference' => 'required',
                    'characterType' => 'required'
                ], [
                    'fabricPreference.required' => 'Lütfen kumaş türü seçin.',
                    'characterType.required' => 'Lütfen karakter cinsi belirtin.'
                ]);
            } elseif ($this->serviceType === 'personalization') {
                $this->validate(['personalizationText' => 'required'], ['personalizationText.required' => 'Lütfen eklenecek yazıyı belirtin.']);
            } elseif ($this->serviceType === 'corporate') {
                $this->validate(['corporateSize' => 'required'], ['corporateSize.required' => 'Lütfen adet/büyüklük seçin.']);
            }
            
            if ($this->photo) {
                $this->validate(['photo' => 'image|max:10240'], [
                    'photo.image' => 'Lütfen geçerli bir resim dosyası yükleyin.', 
                    'photo.max' => 'Resim boyutu en fazla 10MB olabilir.'
                ]);
            }
        } elseif ($this->step === 3) {
            $this->validate([
                'appointmentDate' => 'required|date|after_or_equal:today',
                'appointmentTime' => 'required'
            ], [
                'appointmentDate.required' => 'Lütfen randevu tarihi seçin.',
                'appointmentDate.after_or_equal' => 'Geçmiş bir tarihe randevu alınamaz.',
                'appointmentTime.required' => 'Lütfen saat seçin.'
            ]);
        }
        
        if ($this->step < 4) {
            $this->step++;
        }
    }

    public function prevStep()
    {
        if ($this->step > 1) {
            $this->step--;
        }
    }

    public function selectService($type)
    {
        $this->serviceType = $type;
        $this->nextStep();
    }

    public function selectTime($time)
    {
        $this->appointmentTime = $time;
    }

    public function submit()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'kvkk' => 'accepted'
        ], [
            'name.required' => 'Ad zorunludur.',
            'surname.required' => 'Soyad zorunludur.',
            'phone.required' => 'Telefon zorunludur.',
            'email.required' => 'E-posta zorunludur.',
            'email.email' => 'Geçerli bir e-posta giriniz.',
            'kvkk.accepted' => 'Devam etmek için KVKK ve Gizlilik Sözleşmesini onaylamanız gerekmektedir.'
        ]);

        $data = [
            'service_type' => $this->serviceType,
            'appointment_date' => $this->appointmentDate,
            'appointment_time' => $this->appointmentTime,
            'notes' => $this->notes,
        ];

        if ($this->serviceType === 'repair') {
            $data['damage_detail'] = $this->damageDetail;
        } elseif ($this->serviceType === 'new_sewing') {
            $data['fabric_preference'] = $this->fabricPreference;
            $data['character_type'] = $this->characterType;
        } elseif ($this->serviceType === 'personalization') {
            $data['personalization_text'] = $this->personalizationText;
        } elseif ($this->serviceType === 'corporate') {
            $data['corporate_size'] = $this->corporateSize;
        }

        if ($this->photo) {
            $path = $this->photo->store('appointments', 'public');
            $data['photo_path'] = $path;
        }

        $application = Application::create([
            'name' => $this->name,
            'surname' => $this->surname,
            'phone' => $this->phone,
            'email' => $this->email,
            'data' => $data
        ]);

        try {
            // Müşteriye Gönderilen Mail
            \Illuminate\Support\Facades\Mail::to($this->email)->send(new \App\Mail\AppointmentCreatedMail($application));
            
            // Yöneticiye (Size) Gönderilen Bildirim Maili
            $adminEmail = env('MAIL_FROM_ADDRESS', 'fatihsaribiyik2003@gmail.com');
            \Illuminate\Support\Facades\Mail::to($adminEmail)->send(new \App\Mail\AdminAppointmentNotificationMail($application));
        } catch (\Exception $e) {
            // Mail gönderim hatası (SMTP ayarsızsa) süreci bölmesin
        }

        $this->isSubmitted = true;
    }
}; ?>

<div>
<div class="relative min-h-screen bg-[#fafafa] font-sans text-gray-900 pt-28 pb-20 selection:bg-[#911c27] selection:text-white">
    <!-- Flatpickr CSS & JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/tr.js"></script>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if(!$isSubmitted)
            <!-- Üst Başlık & İlerleme Çubuğu -->
            <div class="mb-12 text-center relative z-10">
                <h1 class="text-4xl md:text-5xl font-black text-gray-900 tracking-tight mb-4">Randevu & Servis Asistanı</h1>
                <p class="text-gray-500 font-medium">Hayalinizdeki oyuncağı yaratmak veya eski bir dostu iyileştirmek için buradayız.</p>
                
                <!-- İlerleme (Stepper) -->
                <div class="mt-12 flex items-center justify-center max-w-2xl mx-auto">
                    <!-- Adım 1 -->
                    <div class="flex items-center relative">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-colors duration-300 {{ $step >= 1 ? 'bg-[#911c27] text-white shadow-lg' : 'bg-gray-200 text-gray-400' }}">1</div>
                        <div class="absolute top-12 left-1/2 -translate-x-1/2 w-32 text-center text-xs font-bold uppercase tracking-widest {{ $step >= 1 ? 'text-[#911c27]' : 'text-gray-400' }}">Hizmet</div>
                    </div>
                    <div class="w-16 md:w-24 h-1 transition-colors duration-300 {{ $step >= 2 ? 'bg-[#911c27]' : 'bg-gray-200' }}"></div>
                    <!-- Adım 2 -->
                    <div class="flex items-center relative">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-colors duration-300 {{ $step >= 2 ? 'bg-[#911c27] text-white shadow-lg' : 'bg-gray-200 text-gray-400' }}">2</div>
                        <div class="absolute top-12 left-1/2 -translate-x-1/2 w-32 text-center text-xs font-bold uppercase tracking-widest {{ $step >= 2 ? 'text-[#911c27]' : 'text-gray-400' }}">Detaylar</div>
                    </div>
                    <div class="w-16 md:w-24 h-1 transition-colors duration-300 {{ $step >= 3 ? 'bg-[#911c27]' : 'bg-gray-200' }}"></div>
                    <!-- Adım 3 -->
                    <div class="flex items-center relative">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-colors duration-300 {{ $step >= 3 ? 'bg-[#911c27] text-white shadow-lg' : 'bg-gray-200 text-gray-400' }}">3</div>
                        <div class="absolute top-12 left-1/2 -translate-x-1/2 w-32 text-center text-xs font-bold uppercase tracking-widest {{ $step >= 3 ? 'text-[#911c27]' : 'text-gray-400' }}">Takvim</div>
                    </div>
                    <div class="w-16 md:w-24 h-1 transition-colors duration-300 {{ $step >= 4 ? 'bg-[#911c27]' : 'bg-gray-200' }}"></div>
                    <!-- Adım 4 -->
                    <div class="flex items-center relative">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-colors duration-300 {{ $step >= 4 ? 'bg-[#911c27] text-white shadow-lg' : 'bg-gray-200 text-gray-400' }}">4</div>
                        <div class="absolute top-12 left-1/2 -translate-x-1/2 w-32 text-center text-xs font-bold uppercase tracking-widest {{ $step >= 4 ? 'text-[#911c27]' : 'text-gray-400' }}">Onay</div>
                    </div>
                </div>
            </div>

            <!-- Kart Kutusu -->
            <div class="bg-white rounded-3xl shadow-[0_10px_40px_rgba(0,0,0,0.04)] border border-gray-100 p-8 md:p-12 relative overflow-hidden mt-20">
                
                <form wire:submit.prevent="submit">
                    
                    <!-- ADIM 1: Hizmet Seçimi -->
                    <div class="{{ $step === 1 ? 'block' : 'hidden' }}">
                        <h2 class="text-2xl font-bold mb-8 text-center">Nasıl yardımcı olabiliriz?</h2>
                        @error('serviceType') <span class="text-red-500 text-sm font-bold block text-center mb-4">{{ $message }}</span> @enderror
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <!-- Onarım -->
                            <button type="button" wire:click="selectService('repair')" class="group p-8 rounded-2xl border-2 transition-all duration-300 text-left {{ $serviceType === 'repair' ? 'border-[#911c27] bg-red-50' : 'border-gray-100 hover:border-gray-300 hover:bg-gray-50' }}">
                                <div class="w-12 h-12 bg-white rounded-xl shadow-sm border border-gray-200 flex items-center justify-center mb-6 text-[#911c27]">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <h3 class="text-xl font-bold mb-2 text-gray-900 group-hover:text-[#911c27] transition-colors">Oyuncak Hastanesi (Onarım)</h3>
                                <p class="text-gray-500 text-sm font-medium">Yırtılmış, eskimiş veya zarar görmüş peluş dostlarınızın tamiri ve bakımı.</p>
                            </button>

                            <!-- Yeni Dikim -->
                            <button type="button" wire:click="selectService('new_sewing')" class="group p-8 rounded-2xl border-2 transition-all duration-300 text-left {{ $serviceType === 'new_sewing' ? 'border-[#911c27] bg-red-50' : 'border-gray-100 hover:border-gray-300 hover:bg-gray-50' }}">
                                <div class="w-12 h-12 bg-white rounded-xl shadow-sm border border-gray-200 flex items-center justify-center mb-6 text-[#911c27]">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path></svg>
                                </div>
                                <h3 class="text-xl font-bold mb-2 text-gray-900 group-hover:text-[#911c27] transition-colors">Sıfırdan Özel Dikim</h3>
                                <p class="text-gray-500 text-sm font-medium">Hayalinizdeki karakteri, çiziminizi veya fikrinizi gerçeğe dönüştürüyoruz.</p>
                            </button>

                            <!-- Kişiselleştirme -->
                            <button type="button" wire:click="selectService('personalization')" class="group p-8 rounded-2xl border-2 transition-all duration-300 text-left {{ $serviceType === 'personalization' ? 'border-[#911c27] bg-red-50' : 'border-gray-100 hover:border-gray-300 hover:bg-gray-50' }}">
                                <div class="w-12 h-12 bg-white rounded-xl shadow-sm border border-gray-200 flex items-center justify-center mb-6 text-[#911c27]">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </div>
                                <h3 class="text-xl font-bold mb-2 text-gray-900 group-hover:text-[#911c27] transition-colors">Kişiselleştirme</h3>
                                <p class="text-gray-500 text-sm font-medium">Mevcut oyuncaklara isim yazdırma, özel kıyafet veya detay ekleme işlemleri.</p>
                            </button>

                            <!-- Kurumsal -->
                            <button type="button" wire:click="selectService('corporate')" class="group p-8 rounded-2xl border-2 transition-all duration-300 text-left {{ $serviceType === 'corporate' ? 'border-[#911c27] bg-red-50' : 'border-gray-100 hover:border-gray-300 hover:bg-gray-50' }}">
                                <div class="w-12 h-12 bg-white rounded-xl shadow-sm border border-gray-200 flex items-center justify-center mb-6 text-[#911c27]">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                </div>
                                <h3 class="text-xl font-bold mb-2 text-gray-900 group-hover:text-[#911c27] transition-colors">Kurumsal & Toptan</h3>
                                <p class="text-gray-500 text-sm font-medium">Şirketlere özel maskot, anaokulları için toptan alım veya promosyon projeleri.</p>
                            </button>

                        </div>
                    </div>

                    <!-- ADIM 2: Detaylar -->
                    <div class="{{ $step === 2 ? 'block' : 'hidden' }}">
                        <h2 class="text-2xl font-bold mb-8 text-center text-[#911c27]">Talebinizle İlgili Detaylar</h2>
                        
                        <!-- Onarım Formu -->
                        @if($serviceType === 'repair')
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Oyuncağın Hasar Durumu *</label>
                                    <textarea wire:model="damageDetail" rows="4" class="w-full bg-gray-50 border-gray-200 rounded-xl focus:ring-[#911c27] focus:border-[#911c27] text-gray-900" placeholder="Lütfen oyuncağın neresinde yırtık, sökük veya eksik parça (göz, düğme vb.) olduğunu detaylıca anlatın..."></textarea>
                                    @error('damageDetail') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Oyuncağın Fotoğrafı (Zorunlu Değil)</label>
                                    <input type="file" wire:model="photo" accept="image/*" class="w-full bg-gray-50 border-gray-200 rounded-xl focus:ring-[#911c27] focus:border-[#911c27] text-gray-900 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-[#911c27] file:text-white hover:file:bg-black transition-colors cursor-pointer">
                                    <p class="text-xs text-gray-400 mt-1">Süreç ve fiyatlandırma için fotoğraf eklemeniz süreci hızlandırır.</p>
                                    @error('photo') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        @endif

                        <!-- Yeni Dikim Formu -->
                        @if($serviceType === 'new_sewing')
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Hayalinizdeki Karakter Cinsi *</label>
                                    <input type="text" wire:model="characterType" class="w-full bg-gray-50 border-gray-200 rounded-xl focus:ring-[#911c27] focus:border-[#911c27] text-gray-900" placeholder="Örn: Mavi gözlü bir tavşan, yeşil bir ejderha...">
                                    @error('characterType') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Kumaş ve Malzeme Tercihi *</label>
                                    <select wire:model="fabricPreference" class="w-full bg-gray-50 border-gray-200 rounded-xl focus:ring-[#911c27] focus:border-[#911c27] text-gray-900">
                                        <option value="">Seçiniz...</option>
                                        <option value="Peluş (Yumuşak & Tüylü)">Peluş (Yumuşak & Tüylü)</option>
                                        <option value="Organik Pamuk (Bebekler için güvenli)">Organik Pamuk (Bebekler için güvenli)</option>
                                        <option value="Amigurumi Örgü (El İşi Hissi)">Amigurumi Örgü (El İşi Hissi)</option>
                                        <option value="Karışık/Fark Etmez">Fark Etmez, uzmanlar seçsin.</option>
                                    </select>
                                    @error('fabricPreference') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Örnek Çizim / Görsel (Zorunlu Değil)</label>
                                    <input type="file" wire:model="photo" accept="image/*" class="w-full bg-gray-50 border-gray-200 rounded-xl focus:ring-[#911c27] focus:border-[#911c27] text-gray-900 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-[#911c27] file:text-white hover:file:bg-black transition-colors cursor-pointer">
                                    <p class="text-xs text-gray-400 mt-1">Varsa referans görseli eklemeniz tasarımcılarımıza çok yardımcı olur.</p>
                                    @error('photo') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        @endif

                        <!-- Kişiselleştirme Formu -->
                        @if($serviceType === 'personalization')
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Eklenecek Yazı / Detay *</label>
                                    <textarea wire:model="personalizationText" rows="4" class="w-full bg-gray-50 border-gray-200 rounded-xl focus:ring-[#911c27] focus:border-[#911c27] text-gray-900" placeholder="Örn: Ayıcığın sağ ayağının altına 'Canım Kızım Ayşe' yazılmasını istiyorum..."></textarea>
                                    @error('personalizationText') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        @endif

                        <!-- Kurumsal Formu -->
                        @if($serviceType === 'corporate')
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Tahmini Adet ve Proje Büyüklüğü *</label>
                                    <select wire:model="corporateSize" class="w-full bg-gray-50 border-gray-200 rounded-xl focus:ring-[#911c27] focus:border-[#911c27] text-gray-900">
                                        <option value="">Seçiniz...</option>
                                        <option value="10-50 Adet (Butik)">10-50 Adet (Butik)</option>
                                        <option value="50-200 Adet (Orta Ölçek)">50-200 Adet (Orta Ölçek)</option>
                                        <option value="200+ Adet (Büyük Üretim)">200+ Adet (Büyük Üretim)</option>
                                    </select>
                                    @error('corporateSize') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        @endif
                        
                        <div class="mt-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Ek Notlar (İsteğe Bağlı)</label>
                            <textarea wire:model="notes" rows="2" class="w-full bg-gray-50 border-gray-200 rounded-xl focus:ring-[#911c27] focus:border-[#911c27] text-gray-900" placeholder="Başka eklemek istediğiniz bir şey var mı?"></textarea>
                        </div>
                    </div>

                    <!-- ADIM 3: Tarih & Saat -->
                    <div class="{{ $step === 3 ? 'block' : 'hidden' }}">
                        <h2 class="text-2xl font-bold mb-2 text-center text-[#911c27]">Ön Görüşme İçin Randevu Zamanı</h2>
                        <p class="text-center text-gray-500 font-medium mb-8 text-sm">Tasarım ekibimizle detayları konuşmak üzere size uygun olan zamanı seçin.</p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Randevu Tarihi *</label>
                                <div class="relative" x-data x-init="flatpickr($refs.dateInput, { locale: 'tr', minDate: 'today', dateFormat: 'Y-m-d', disableMobile: true, onChange: function(selectedDates, dateStr) { $wire.set('appointmentDate', dateStr) } })">
                                    <input type="text" x-ref="dateInput" wire:model="appointmentDate" class="w-full bg-gray-50 border-gray-200 rounded-xl focus:ring-[#911c27] focus:border-[#911c27] text-gray-900 py-3 px-4 font-semibold text-lg cursor-pointer" placeholder="Tarih Seçin...">
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-gray-400">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                </div>
                                @error('appointmentDate') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Randevu Saati *</label>
                                <div class="grid grid-cols-3 gap-3">
                                    @foreach(['10:00', '11:00', '13:00', '14:00', '15:00', '16:00'] as $time)
                                        <button type="button" wire:click="selectTime('{{ $time }}')" class="py-3 rounded-xl border-2 font-bold transition-colors {{ $appointmentTime === $time ? 'border-[#911c27] bg-[#911c27] text-white' : 'border-gray-200 bg-white text-gray-700 hover:border-[#911c27]' }}">
                                            {{ $time }}
                                        </button>
                                    @endforeach
                                </div>
                                @error('appointmentTime') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- ADIM 4: Kişisel Bilgiler -->
                    <div class="{{ $step === 4 ? 'block' : 'hidden' }}">
                        <h2 class="text-2xl font-bold mb-8 text-center text-[#911c27]">Size Ulaşabilmemiz İçin İletişim Bilgileriniz</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Adınız *</label>
                                <input type="text" wire:model="name" class="w-full bg-gray-50 border-gray-200 rounded-xl focus:ring-[#911c27] focus:border-[#911c27] text-gray-900 py-3">
                                @error('name') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Soyadınız *</label>
                                <input type="text" wire:model="surname" class="w-full bg-gray-50 border-gray-200 rounded-xl focus:ring-[#911c27] focus:border-[#911c27] text-gray-900 py-3">
                                @error('surname') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Telefon Numaranız *</label>
                                <input type="tel" wire:model="phone" placeholder="0532 000 00 00" class="w-full bg-gray-50 border-gray-200 rounded-xl focus:ring-[#911c27] focus:border-[#911c27] text-gray-900 py-3">
                                @error('phone') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">E-Posta Adresiniz *</label>
                                <input type="email" wire:model="email" class="w-full bg-gray-50 border-gray-200 rounded-xl focus:ring-[#911c27] focus:border-[#911c27] text-gray-900 py-3">
                                @error('email') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        
                        <div class="mt-8 p-6 bg-red-50 rounded-2xl border border-red-100 flex items-start gap-4">
                            <svg class="w-8 h-8 text-[#911c27] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <div>
                                <h4 class="font-bold text-[#911c27] mb-1">Onay ve Randevu Tarihi</h4>
                                <p class="text-red-800 text-sm font-medium">Randevu tarihi olarak <b>{{ $appointmentDate ? \Carbon\Carbon::parse($appointmentDate)->format('d.m.Y') : 'Seçilmedi' }}</b> saat <b>{{ $appointmentTime ?: 'Seçilmedi' }}</b> için kayıt oluşturulacaktır.</p>
                            </div>
                        </div>

                        <div class="mt-4 p-6 bg-gray-50 rounded-2xl border border-gray-200 flex items-start gap-4">
                            <svg class="w-8 h-8 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <div>
                                <h4 class="font-bold text-gray-700 mb-1">Fiyatlandırma Hakkında</h4>
                                <p class="text-gray-500 text-sm font-medium">Onarım, Özel Tasarım ve Kişiselleştirme işlemlerimizin net fiyatlandırılması, randevu gününde ustalarımızla yapacağınız detaylı görüşme ve fizibilite sonrasında belirlenecektir.</p>
                            </div>
                        </div>

                        <!-- KVKK Checkbox -->
                        <div class="mt-6 p-4 bg-white rounded-xl border border-gray-200">
                            <div class="flex items-start gap-3">
                                <input type="checkbox" id="kvkk" wire:model="kvkk" class="mt-1 w-5 h-5 rounded border-gray-300 text-[#911c27] focus:ring-[#911c27] cursor-pointer">
                                <label for="kvkk" class="text-sm text-gray-700 leading-relaxed cursor-pointer select-none">
                                    <button type="button" @click="$dispatch('open-modal', 'kvkk-modal')" class="font-bold underline text-[#911c27] hover:text-black transition-colors">KVKK Aydınlatma Metni ve Gizlilik Sözleşmesi</button>'ni okudum, anladım ve kabul ediyorum.
                                </label>
                            </div>
                            @error('kvkk') <span class="text-red-500 text-xs font-bold mt-2 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Butonlar (İleri / Geri / Onayla) -->
                    <div class="mt-12 flex justify-between items-center border-t border-gray-100 pt-8">
                        @if($step > 1)
                            <button type="button" wire:click="prevStep" class="font-bold text-gray-500 hover:text-black transition-colors px-6 py-3">
                                &larr; Geri Dön
                            </button>
                        @else
                            <div></div> <!-- Boşluk koruyucu -->
                        @endif

                        @if($step < 4)
                            <button type="button" wire:click="nextStep" wire:loading.attr="disabled" class="bg-black hover:bg-[#911c27] disabled:opacity-50 text-white font-bold py-3 px-8 rounded-xl shadow-lg transition-colors flex items-center gap-2">
                                <span wire:loading.remove wire:target="nextStep">Devam Et &rarr;</span>
                                <span wire:loading wire:target="nextStep">Yükleniyor...</span>
                            </button>
                        @else
                            <button type="submit" wire:loading.attr="disabled" class="bg-[#911c27] hover:bg-black disabled:opacity-50 text-white font-black py-4 px-10 rounded-xl shadow-xl shadow-red-900/20 hover:shadow-2xl hover:-translate-y-1 transition-all flex items-center gap-2 text-lg">
                                <span wire:loading.remove wire:target="submit">Randevuyu Oluştur</span>
                                <span wire:loading wire:target="submit">Lütfen Bekleyin...</span>
                                <svg wire:loading.remove wire:target="submit" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </button>
                        @endif
                    </div>

                </form>
            </div>
            
        @else
            <!-- BAŞARILI BİTİŞ EKRANI -->
            <div id="success-screen" x-data x-init="setTimeout(() => $el.scrollIntoView({ behavior: 'smooth', block: 'center' }), 100)" class="bg-white rounded-3xl shadow-[0_10px_40px_rgba(0,0,0,0.04)] border border-gray-100 p-12 md:p-20 text-center animate-fade-in relative overflow-hidden mt-12">
                <!-- Arkaplan Süsü -->
                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-red-50 via-white to-white opacity-60"></div>
                
                <div class="relative z-10">
                    <div class="w-24 h-24 bg-[#911c27] rounded-full flex items-center justify-center mx-auto mb-8 shadow-xl shadow-red-900/30">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    
                    <h2 class="text-4xl font-black text-gray-900 mb-4 tracking-tight">Talebiniz Bize Ulaştı!</h2>
                    <p class="text-xl text-gray-500 font-medium max-w-2xl mx-auto leading-relaxed mb-10">
                        Merhaba {{ $name }}, randevu talebinizi başarıyla aldık. Tasarım ekibimiz belirttiğiniz <b>{{ \Carbon\Carbon::parse($appointmentDate)->format('d.m.Y') }}</b> tarihinde saat <b>{{ $appointmentTime }}</b> civarında sizinle iletişime geçecektir.
                    </p>
                    
                    <a href="{{ route('home') }}" class="inline-block bg-gray-900 hover:bg-[#911c27] text-white font-bold py-4 px-10 rounded-xl shadow-lg transition-colors">
                        Anasayfaya Dön
                    </a>
                </div>
            </div>
            
            <!-- Konfeti Efekti -->
            <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    var end = Date.now() + (3 * 1000);
                    var colors = ['#911c27', '#ffffff', '#000000'];
                    (function frame() {
                        confetti({
                            particleCount: 5,
                            angle: 60,
                            spread: 55,
                            origin: { x: 0 },
                            colors: colors
                        });
                        confetti({
                            particleCount: 5,
                            angle: 120,
                            spread: 55,
                            origin: { x: 1 },
                            colors: colors
                        });
                        if (Date.now() < end) {
                            requestAnimationFrame(frame);
                        }
                    }());
                });
            </script>
        @endif
        
    </div>
</div>

<style>
    .animate-fade-in {
        animation: subtleFade 0.6s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
    }
    @keyframes subtleFade {
        from { opacity: 0; transform: scale(0.95) translateY(10px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
</style>

<!-- KVKK Modal -->
<div x-data="{ open: false }" 
     @open-modal.window="if ($event.detail === 'kvkk-modal') open = true"
     @keydown.escape.window="open = false"
     x-show="open" 
     style="display: none;" 
     class="fixed inset-0 z-50 flex items-center justify-center">
    
    <div x-show="open" x-transition.opacity class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="open = false"></div>
    
    <div x-show="open" 
         x-transition.scale.80 
         class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 max-h-[85vh] flex flex-col overflow-hidden z-10">
        
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h3 class="text-xl font-bold text-[#911c27]">KVKK ve Gizlilik Sözleşmesi</h3>
            <button @click="open = false" class="text-gray-400 hover:text-gray-700 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <div class="p-6 overflow-y-auto text-sm text-gray-600 leading-relaxed space-y-4 text-justify">
            <p><strong>1. VERİ SORUMLUSUNUN KİMLİĞİ</strong><br>
            6698 sayılı Kişisel Verilerin Korunması Kanunu ("KVKK") uyarınca, kişisel verileriniz veri sorumlusu sıfatıyla IkuToys ("Şirket") tarafından aşağıda açıklanan kapsamda işlenebilecektir.</p>

            <p><strong>2. KİŞİSEL VERİLERİN İŞLENME AMACI</strong><br>
            Toplanan kişisel verileriniz (Ad, Soyad, İletişim, Adres, Sipariş, vb.); Şirketimiz tarafından sunulan ürün ve hizmetlerden (randevu oluşturma, ürün satın alma, özel dikim) faydalanmanız, siparişlerinizin yönetilmesi, yasal yükümlülüklerin yerine getirilmesi, müşteri ilişkileri yönetim süreçlerinin yürütülmesi ve hizmet kalitesinin artırılması amaçlarıyla KVKK'nın 5. ve 6. maddelerine uygun olarak işlenmektedir.</p>

            <p><strong>3. KİŞİSEL VERİLERİN KİMLERE VE HANGİ AMAÇLA AKTARILABİLECEĞİ</strong><br>
            Kişisel verileriniz; kanuni yükümlülüklerimizi yerine getirmek amacıyla yetkili kamu kurum ve kuruluşlarına, siparişinizin tarafınıza ulaştırılması amacıyla lojistik/kargo iş ortaklarımıza, ödeme işlemlerinin gerçekleştirilmesi amacıyla lisanslı ödeme kuruluşlarına (örn. Iyzico) ve hukuki süreçlerin yürütülmesi amacıyla hukuk danışmanlarımıza KVKK'nın 8. ve 9. maddeleri çerçevesinde aktarılabilecektir.</p>

            <p><strong>4. KİŞİSEL VERİ TOPLAMANIN YÖNTEMİ VE HUKUKİ SEBEBİ</strong><br>
            Kişisel verileriniz, web sitemiz üzerindeki başvuru ve ödeme formları, e-posta iletişimleri ve çerezler vasıtasıyla elektronik ortamda toplanmaktadır. Bu veriler KVKK madde 5/2 uyarınca "bir sözleşmenin kurulması veya ifasıyla doğrudan doğruya ilgili olması" ve "veri sorumlusunun hukuki yükümlülüğünü yerine getirebilmesi için zorunlu olması" hukuki sebeplerine dayanılarak işlenmektedir.</p>

            <p><strong>5. VERİ SAHİBİNİN HAKLARI</strong><br>
            KVKK'nın 11. maddesi uyarınca; kişisel verilerinizin işlenip işlenmediğini öğrenme, bilgi talep etme, eksik/yanlış işlenmişse düzeltilmesini isteme, kanunda öngörülen şartlar çerçevesinde silinmesini/yok edilmesini isteme haklarına sahipsiniz.</p>

            <p><em>İşbu kutucuğu işaretleyerek; yukarıda yer alan Aydınlatma Metni'ni okuduğunuzu, anladığınızı ve belirtilen şartlar dahilinde kişisel verilerinizin işlenmesine ve aktarılmasına açık rıza gösterdiğinizi kabul ve beyan edersiniz.</em></p>
        </div>
        
        <div class="p-4 border-t border-gray-100 bg-gray-50 text-right">
            <button @click="open = false" class="bg-[#911c27] text-white px-6 py-2 rounded-xl font-bold hover:bg-black transition-colors">Okudum, Kapat</button>
        </div>
    </div>
</div>

</div>

