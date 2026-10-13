<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Order;
use Livewire\WithPagination;

new #[Layout('components.layouts.admin')] class extends Component {
    use WithPagination;

    public $search = '';
    public $status = '';

    public function updateStatus($id, $newStatus)
    {
        Order::findOrFail($id)->changeStatus($newStatus);
        $this->dispatch('notify', title: 'Sipariş Güncellendi', description: 'Sipariş durumu başarıyla değiştirildi.');
    }

    public function with(): array
    {
        return [
            'orders' => Order::with('user')
                ->when($this->search, function($query) {
                    $query->where('id', 'like', '%'.$this->search.'%')
                          ->orWhereHas('user', fn($q) => $q->where('name', 'like', '%'.$this->search.'%'));
                })
                ->when($this->status, fn($query) => $query->where('status', $this->status))
                ->latest()
                ->paginate(10),
        ];
    }
}; ?>

<div>
    @error('status') <p role="alert" class="text-red-600 mb-4">{{ $message }}</p> @enderror
<div>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Siparişler</h1>
            <p class="text-sm text-gray-500">Gelen tüm siparişleri ve durumlarını yönetin.</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <div class="mb-6 flex flex-col sm:flex-row gap-4 max-w-2xl">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Sipariş No veya Müşteri ara..." class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-[#911c27] focus:ring focus:ring-[#911c27] focus:ring-opacity-50" />
            <select wire:model.live="status" class="rounded-md border-gray-300 shadow-sm focus:border-[#911c27] focus:ring focus:ring-[#911c27] focus:ring-opacity-50">
                <option value="">Tüm Durumlar</option>
                <option value="pending">Bekliyor</option>
                <option value="paid">Ödendi</option>
                <option value="shipped">Kargolandı</option>
                <option value="delivered">Teslim Edildi</option>
                <option value="cancelled">İptal Edildi</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[600px]">
                <thead>
                    <tr class="border-b border-gray-200 text-sm font-semibold text-gray-500">
                        <th class="py-3 px-4">Sipariş No</th>
                        <th class="py-3 px-4">Müşteri</th>
                        <th class="py-3 px-4">Tutar</th>
                        <th class="py-3 px-4">Tarih</th>
                        <th class="py-3 px-4">Durum</th>
                        <th class="py-3 px-4">İşlemler</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="py-3 px-4 font-bold">#ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-3 px-4">
                            @if($order->user)
                                <div>
                                    <div class="font-medium text-gray-900">{{ $order->user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $order->user->email }}</div>
                                </div>
                            @else
                                <span class="text-gray-400">Silinmiş Kullanıcı</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 font-medium">₺{{ number_format($order->total_amount, 2, ',', '.') }}</td>
                        <td class="py-3 px-4 text-gray-500">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                        <td class="py-3 px-4">
                            @php
                                $color = match($order->status) {
                                    'paid' => 'bg-blue-100 text-blue-800',
                                    'shipped' => 'bg-indigo-100 text-indigo-800',
                                    'delivered' => 'bg-green-100 text-green-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                    default => 'bg-amber-100 text-amber-800', // pending
                                };
                                $statusText = match($order->status) {
                                    'paid' => 'Ödendi',
                                    'shipped' => 'Kargolandı',
                                    'delivered' => 'Teslim Edildi',
                                    'cancelled' => 'İptal',
                                    default => 'Bekliyor',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $color }}">
                                {{ $statusText }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-2 relative" x-data="{ open: false }">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="text-xs font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 py-1.5 px-3 rounded-md transition-colors">
                                    Detay
                                </a>
                                <button @click="open = !open" @click.away="open = false" class="text-gray-400 hover:text-gray-600 p-1 rounded-md hover:bg-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z" />
                                    </svg>
                                </button>
                                
                                <div x-show="open" style="display: none;" class="absolute right-0 top-8 w-48 bg-white rounded-md shadow-lg border border-gray-100 z-10 py-1">
                                    <button wire:click="updateStatus({{ $order->id }}, 'paid')" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Ödendi İşaretle</button>
                                    <button wire:click="updateStatus({{ $order->id }}, 'shipped')" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Kargolandı İşaretle</button>
                                    <button wire:click="updateStatus({{ $order->id }}, 'cancelled')" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-50">İptal Et</button>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-gray-500">Sipariş bulunamadı.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    </div>
</div>
</div>
