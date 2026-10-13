<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Order;

new #[Layout('components.layouts.admin')] class extends Component {
    public Order $order;

    public function mount(Order $order)
    {
        $this->order = $order->load(['user', 'items.product']);
    }

    public function updateStatus($newStatus)
    {
        $this->order->changeStatus($newStatus);
        $this->dispatch('notify', title: 'Sipariş Güncellendi', description: 'Sipariş durumu başarıyla değiştirildi.');
    }
}; ?>

<div>
    @error('status') <p role="alert" class="text-red-600 mb-4">{{ $message }}</p> @enderror
<div>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Sipariş Detayı</h1>
            <p class="text-sm text-gray-500">#ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }} numaralı siparişin detaylarını görüntülüyorsunuz.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-sm font-medium rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                Geri Dön
            </a>
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" @click.away="open = false" class="inline-flex items-center px-4 py-2 bg-[#911c27] text-white text-sm font-medium rounded-md hover:bg-[#6d1416] transition-colors">
                    Durum Değiştir
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2" viewBox="0 0 20 20" fill="currentColor">
                      <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
                <div x-show="open" style="display: none;" class="absolute right-0 top-10 w-48 bg-white rounded-md shadow-lg border border-gray-100 z-10 py-1">
                    <button wire:click="updateStatus('pending')" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Bekliyor</button>
                    <button wire:click="updateStatus('paid')" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Ödendi</button>
                    <button wire:click="updateStatus('shipped')" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Kargolandı</button>
                    <button wire:click="updateStatus('delivered')" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Teslim Edildi</button>
                    <button wire:click="updateStatus('cancelled')" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-50">İptal Et</button>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Sipariş Detayları ve Ürünler -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                <div class="flex justify-between items-center border-b border-gray-100 pb-4 mb-4">
                    <h2 class="text-lg font-bold text-gray-900">Sipariş Edilen Ürünler</h2>
                    @php
                        $color = match($order->status) {
                            'paid' => 'bg-blue-100 text-blue-800',
                            'shipped' => 'bg-indigo-100 text-indigo-800',
                            'delivered' => 'bg-green-100 text-green-800',
                            'cancelled' => 'bg-red-100 text-red-800',
                            default => 'bg-amber-100 text-amber-800',
                        };
                        $statusText = match($order->status) {
                            'paid' => 'Ödendi',
                            'shipped' => 'Kargolandı',
                            'delivered' => 'Teslim Edildi',
                            'cancelled' => 'İptal',
                            default => 'Bekliyor',
                        };
                    @endphp
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $color }}">
                        {{ $statusText }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 text-sm font-semibold text-gray-500">
                                <th class="py-3 px-4">Ürün</th>
                                <th class="py-3 px-4 text-center">Adet</th>
                                <th class="py-3 px-4 text-right">Birim Fiyat</th>
                                <th class="py-3 px-4 text-right">Toplam</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($order->items as $item)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        @if($item->product && $item->product->images->count() > 0)
                                            <div class="w-12 h-12 bg-gray-100 rounded-md overflow-hidden flex-shrink-0">
                                                <img src="{{ Storage::url($item->product->images->first()->image_path) }}" class="w-full h-full object-cover">
                                            </div>
                                        @else
                                            <div class="w-12 h-12 bg-gray-100 rounded-md flex-shrink-0 flex items-center justify-center text-gray-400">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $item->product_name ?? $item->product?->name ?? 'Silinmiş Ürün' }}</p>
                                            <p class="text-xs text-gray-500">{{ implode(', ', $item->options ?? []) }}</p>
                                            @if($item->product)
                                                <p class="text-xs text-gray-500">SKU: {{ $item->product->sku ?? '-' }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-center">{{ $item->quantity }}</td>
                                <td class="py-3 px-4 text-right">₺{{ number_format($item->unit_price, 2, ',', '.') }}</td>
                                <td class="py-3 px-4 text-right font-medium">₺{{ number_format($item->total_price, 2, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="py-4 px-4 text-right font-bold text-gray-900">Genel Toplam:</td>
                                <td class="py-4 px-4 text-right font-bold text-xl text-[#911c27]">₺{{ number_format($order->total_amount, 2, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Müşteri ve Teslimat Bilgileri -->
        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Müşteri Bilgileri</h2>
                
                @if($order->user)
                <div class="space-y-3">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Ad Soyad</p>
                        <p class="font-medium text-gray-900">{{ $order->contact_name ?? $order->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">E-Posta</p>
                        <p class="text-gray-900"><a href="mailto:{{ $order->contact_email ?? $order->user->email }}" class="text-[#911c27] hover:underline">{{ $order->contact_email ?? $order->user->email }}</a></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Telefon</p>
                        <p class="text-gray-900">{{ $order->contact_phone ?? $order->user->phone ?? 'Belirtilmemiş' }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Kayıt Tarihi</p>
                        <p class="text-gray-900">{{ $order->user->created_at->format('d.m.Y') }}</p>
                    </div>
                </div>
                @else
                <div class="py-4 text-center text-gray-500">
                    Kullanıcı hesabı silinmiş.
                </div>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Teslimat Adresi</h2>
                
                <div class="text-gray-700 whitespace-pre-line">
                    {{ $order->shipping_address ?: 'Adres bilgisi bulunamadı.' }}
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Ödeme Yöntemi</h2>
                
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-gray-400">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                    </svg>
                    <span class="font-medium text-gray-900">
                        {{ $order->payment_method === 'iyzico' ? 'iyzico' : ($order->payment_method === 'credit_card' ? 'Kredi / Banka Kartı' : 'Ödeme bekliyor') }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
