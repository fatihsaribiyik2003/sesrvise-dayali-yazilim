<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Application;
use Livewire\WithPagination;

new #[Layout('components.layouts.admin')] class extends Component {
    use WithPagination;

    public $search = '';

    public function delete($id)
    {
        Application::find($id)?->delete();
        $this->dispatch('notify', title: 'Başvuru Silindi', description: 'Kayıt başarıyla silindi.');
    }

    public function with(): array
    {
        return [
            'applications' => Application::query()
                ->when($this->search, function($query) {
                    $query->where('name', 'like', '%'.$this->search.'%')
                          ->orWhere('surname', 'like', '%'.$this->search.'%')
                          ->orWhere('phone', 'like', '%'.$this->search.'%')
                          ->orWhere('email', 'like', '%'.$this->search.'%');
                })
                ->latest()
                ->paginate(10),
        ];
    }
}; ?>

<div>
<div>
    <div class="flex justify-between items-center mb-6">
        <div>
            <flux:heading size="xl" level="1">Başvurular & Randevular</flux:heading>
            <flux:subheading size="lg">Siteden gelen oyuncak hastanesi ve özel dikim randevularını yönetin.</flux:subheading>
        </div>
    </div>

    <flux:card>
        <div class="mb-6 max-w-md">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="İsim, telefon veya e-posta ara..." />
        </div>

        <div class="overflow-x-auto">
<table class="w-full text-left border-collapse min-w-[600px]">
            <thead>
<tr class="border-b border-zinc-200 dark:border-zinc-700 text-sm font-semibold text-zinc-500 dark:text-zinc-400">
                <th class="py-3 px-4">ID</th>
                <th class="py-3 px-4">Ad Soyad</th>
                <th class="py-3 px-4">İletişim</th>
                <th class="py-3 px-4">Hizmet Tipi</th>
                <th class="py-3 px-4">Tarih</th>
                <th class="py-3 px-4">İşlemler</th>
            </tr>
</thead>

            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                @forelse($applications as $app)
                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                    <td class="py-3 px-4" class="font-bold">#{{ $app->id }}</td>
                    <td class="py-3 px-4" class="font-medium">{{ $app->name }} {{ $app->surname }}</td>
                    <td class="py-3 px-4">
                        <div class="text-sm">{{ $app->phone }}</div>
                        <div class="text-xs text-zinc-500">{{ $app->email }}</div>
                    </td>
                    <td class="py-3 px-4">
                        @php
                            $serviceType = is_array($app->data) && isset($app->data['service_type']) ? $app->data['service_type'] : 'Bilinmiyor';
                            $serviceTypeBadge = [
                                'repair' => 'Onarım',
                                'new_sewing' => 'Özel Dikim',
                                'personalization' => 'Kişiselleştirme',
                                'corporate' => 'Kurumsal',
                            ][$serviceType] ?? $serviceType;
                        @endphp
                        <flux:badge color="blue">{{ $serviceTypeBadge }}</flux:badge>
                    </td>
                    <td class="py-3 px-4" class="text-zinc-500">{{ $app->created_at->format('d.m.Y H:i') }}</td>
                    <td class="py-3 px-4">
                        <flux:modal.trigger :name="'view-modal-'.$app->id">
                            <flux:button variant="ghost" size="sm" icon="eye" />
                        </flux:modal.trigger>
                        
                        <flux:button variant="ghost" size="sm" icon="trash" class="text-red-600 hover:text-red-700 hover:bg-red-50" wire:click="delete({{ $app->id }})" wire:confirm="Bu başvuruyu silmek istediğinize emin misiniz?" />

                        <flux:modal :name="'view-modal-'.$app->id" class="min-w-[500px]">
                            <div class="space-y-6">
                                <div>
                                    <flux:heading size="lg">Başvuru Detayı (#{{ $app->id }})</flux:heading>
                                    <flux:subheading>Müşterinin form üzerinden gönderdiği bilgiler.</flux:subheading>
                                </div>

                                <div class="space-y-3">
                                    <div class="grid grid-cols-3 gap-4 border-b border-zinc-100 pb-2">
                                        <div class="text-zinc-500 font-medium">Ad Soyad</div>
                                        <div class="col-span-2 font-medium">{{ $app->name }} {{ $app->surname }}</div>
                                    </div>
                                    <div class="grid grid-cols-3 gap-4 border-b border-zinc-100 pb-2">
                                        <div class="text-zinc-500 font-medium">Telefon</div>
                                        <div class="col-span-2">{{ $app->phone }}</div>
                                    </div>
                                    <div class="grid grid-cols-3 gap-4 border-b border-zinc-100 pb-2">
                                        <div class="text-zinc-500 font-medium">E-posta</div>
                                        <div class="col-span-2">{{ $app->email }}</div>
                                    </div>
                                    
                                    @if(isset($app->data) && is_array($app->data))
                                        @php
                                            $keyTranslations = [
                                                'service_type' => 'Hizmet Türü',
                                                'appointment_date' => 'Randevu Tarihi',
                                                'appointment_time' => 'Randevu Saati',
                                                'notes' => 'Notlar',
                                                'damage_detail' => 'Hasar Detayı',
                                                'fabric_preference' => 'Kumaş Tercihi',
                                                'character_type' => 'Karakter Cinsi',
                                                'personalization_text' => 'Kişiselleştirme Yazısı',
                                                'corporate_size' => 'Kurumsal Ölçek',
                                                'photo_path' => 'Yüklenen Fotoğraf',
                                            ];
                                            $valueTranslations = [
                                                'repair' => 'Onarım (Oyuncak Hastanesi)',
                                                'new_sewing' => 'Sıfırdan Özel Dikim',
                                                'personalization' => 'Kişiselleştirme',
                                                'corporate' => 'Kurumsal Üretim',
                                            ];
                                        @endphp
                                        @foreach($app->data as $key => $value)
                                            <div class="grid grid-cols-3 gap-4 border-b border-zinc-100 pb-2">
                                                <div class="text-zinc-500 font-medium capitalize">{{ $keyTranslations[$key] ?? str_replace('_', ' ', $key) }}</div>
                                                <div class="col-span-2">
                                                    @if($key === 'photo_path' && is_string($value))
                                                        <a href="{{ Storage::url($value) }}" target="_blank" class="inline-block mt-2">
                                                            <img src="{{ Storage::url($value) }}" alt="Fotoğraf" class="w-32 h-32 object-cover rounded-lg border border-zinc-200 shadow-sm hover:shadow-md transition-shadow">
                                                        </a>
                                                    @else
                                                        {{ is_string($value) ? ($valueTranslations[$value] ?? $value) : json_encode($value) }}
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>

                                <div class="flex justify-end gap-2">
                                    <flux:modal.close>
                                        <flux:button variant="ghost">Kapat</flux:button>
                                    </flux:modal.close>
                                </div>
                            </div>
                        </flux:modal>
                    </td>
                </tr>
                @empty
                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                    <td class="py-3 px-4" colspan="6" class="text-center text-zinc-500 py-8">Henüz hiç başvuru bulunmuyor.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
</div>

        <div class="mt-4">
            {{ $applications->links() }}
        </div>
    </flux:card>
</div>
</div>
