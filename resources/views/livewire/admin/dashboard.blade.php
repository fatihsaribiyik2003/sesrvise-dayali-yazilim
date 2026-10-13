<?php
use Livewire\Volt\Component;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use App\Models\Application;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.admin')] class extends Component {
    public function with(): array
    {
        return [
            'totalProducts' => Product::count(),
            'totalOrders' => Order::count(),
            'totalCategories' => Category::count(),
            'totalRevenue' => Order::sum('total_amount'),
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'completedOrders' => Order::whereIn('status', ['paid', 'delivered'])->count(),
            'pendingApplications' => Application::whereNull('deleted_at')->count(),
            'recentOrders' => Order::with('user')->latest()->take(7)->get(),
            'recentApplications' => Application::latest()->take(7)->get(),
        ];
    }
}; ?>

<div class="p-6 md:p-8 max-w-7xl mx-auto w-full space-y-8" wire:poll.30s>
        
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-zinc-900 tracking-tight">Dashboard</h1>
                <p class="text-sm text-zinc-500 mt-1">İşletmenizin genel durumu ve son gelişmeleri buradan takip edin.</p>
            </div>
            <div class="flex items-center gap-3 bg-white border border-zinc-200 shadow-sm rounded-xl px-4 py-2 text-sm text-zinc-600">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="font-medium">Canlı Veri Akışı Aktif</span>
            </div>
        </div>

        <!-- Metric Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 gap-6">
            
            <!-- Revenue Card -->
            <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm p-6 relative overflow-hidden group hover:shadow-md transition-shadow">
                <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-gradient-to-br from-emerald-100 to-emerald-50 opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            12.5%
                        </span>
                    </div>
                    <p class="text-sm font-medium text-zinc-500 mb-1">Toplam Ciro</p>
                    <h3 class="text-3xl font-bold text-zinc-900 tracking-tight">₺{{ number_format((float)$totalRevenue, 0, ',', '.') }}</h3>
                </div>
            </div>

            <!-- Orders Card -->
            <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm p-6 relative overflow-hidden group hover:shadow-md transition-shadow">
                <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-gradient-to-br from-blue-100 to-blue-50 opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        </div>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            8.2%
                        </span>
                    </div>
                    <p class="text-sm font-medium text-zinc-500 mb-1">Toplam Sipariş</p>
                    <div class="flex items-baseline gap-2">
                        <h3 class="text-3xl font-bold text-zinc-900 tracking-tight">{{ $totalOrders }}</h3>
                    </div>
                </div>
            </div>

            <!-- Pending Orders Card -->
            <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm p-6 relative overflow-hidden group hover:shadow-md transition-shadow">
                <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-gradient-to-br from-amber-100 to-amber-50 opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <p class="text-sm font-medium text-zinc-500 mb-1">Bekleyen Siparişler</p>
                    <div class="flex items-baseline gap-2">
                        <h3 class="text-3xl font-bold text-zinc-900 tracking-tight">{{ $pendingOrders }}</h3>
                        <span class="text-xs font-medium text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">İşlem Bekliyor</span>
                    </div>
                </div>
            </div>

            <!-- Completed Orders Card -->
            <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm p-6 relative overflow-hidden group hover:shadow-md transition-shadow">
                <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-gradient-to-br from-emerald-100 to-emerald-50 opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                    </div>
                    <p class="text-sm font-medium text-zinc-500 mb-1">Tamamlanan Siparişler</p>
                    <div class="flex items-baseline gap-2">
                        <h3 class="text-3xl font-bold text-zinc-900 tracking-tight">{{ $completedOrders }}</h3>
                        <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">Ödendi & Teslim Edildi</span>
                    </div>
                </div>
            </div>

            <!-- Products Card -->
            <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm p-6 relative overflow-hidden group hover:shadow-md transition-shadow">
                <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-gradient-to-br from-violet-100 to-violet-50 opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-violet-100 text-violet-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                    </div>
                    <p class="text-sm font-medium text-zinc-500 mb-1">Kayıtlı Ürün</p>
                    <h3 class="text-3xl font-bold text-zinc-900 tracking-tight">{{ $totalProducts }}</h3>
                </div>
            </div>

            <!-- Applications Card -->
            <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm p-6 relative overflow-hidden group hover:shadow-md transition-shadow">
                <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-gradient-to-br from-rose-100 to-rose-50 opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                    </div>
                    <p class="text-sm font-medium text-zinc-500 mb-1">Yeni Başvurular</p>
                    <div class="flex items-baseline gap-2">
                        <h3 class="text-3xl font-bold text-zinc-900 tracking-tight">{{ $pendingApplications }}</h3>
                        <span class="text-xs font-medium text-rose-600 bg-rose-50 px-2 py-0.5 rounded-full">İncelenmeyi Bekliyor</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
            <!-- Recent Orders Table -->
            <flux:card class="p-0! flex flex-col overflow-hidden">
                <div class="px-6 py-5 border-b border-zinc-200 bg-zinc-50/50 flex items-center justify-between">
                    <h3 class="text-base font-bold text-zinc-900">Son Siparişler</h3>
                    <a wire:navigate href="{{ route('admin.orders.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800 flex items-center gap-1 transition-colors">
                        Tümünü Gör
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
                
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left whitespace-nowrap min-w-[500px]">
                        <thead>
                            <tr class="bg-white border-b border-zinc-200 text-xs font-semibold text-zinc-500 uppercase tracking-wider">
                                <th class="px-6 py-4">Sipariş No</th>
                                <th class="px-6 py-4">Müşteri</th>
                                <th class="px-6 py-4">Tutar</th>
                                <th class="px-6 py-4 text-right">Durum</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 bg-white">
                            @forelse($recentOrders as $order)
                            <tr class="hover:bg-zinc-50/80 transition-colors group">
                                <td class="px-6 py-4">
                                    <span class="font-mono font-bold text-zinc-900">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs">
                                            {{ substr($order->user?->name ?? 'M', 0, 1) }}
                                        </div>
                                        <span class="font-medium text-zinc-900">{{ $order->user?->name ?? 'Misafir' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-bold text-zinc-900">₺{{ number_format($order->total_amount, 2, ',', '.') }}</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @php
                                        $statusClasses = match($order->status) {
                                            'paid', 'delivered' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                                            'pending' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                                            'shipped' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
                                            'cancelled' => 'bg-red-50 text-red-700 ring-red-600/10',
                                            default => 'bg-zinc-50 text-zinc-700 ring-zinc-600/20'
                                        };
                                        
                                        $statusText = match($order->status) {
                                            'pending' => 'Onay Bekliyor',
                                            'paid' => 'Ödendi',
                                            'shipped' => 'Kargoda',
                                            'delivered' => 'Teslim',
                                            'cancelled' => 'İptal',
                                            default => Str::title($order->status)
                                        };
                                    @endphp
                                    <span class="inline-flex items-center rounded-md px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusClasses }}">
                                        {{ $statusText }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-zinc-500">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <svg class="w-8 h-8 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                        <p class="font-medium">Henüz hiçbir sipariş bulunmuyor.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </flux:card>
            
            <!-- Recent Applications Table -->
            <flux:card class="p-0! flex flex-col overflow-hidden">
                <div class="px-6 py-5 border-b border-zinc-200 bg-zinc-50/50 flex items-center justify-between">
                    <h3 class="text-base font-bold text-zinc-900">Son Gelen Başvurular</h3>
                    <a wire:navigate href="{{ route('admin.applications.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800 flex items-center gap-1 transition-colors">
                        Tümünü Gör
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
                
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left whitespace-nowrap min-w-[500px]">
                        <thead>
                            <tr class="bg-white border-b border-zinc-200 text-xs font-semibold text-zinc-500 uppercase tracking-wider">
                                <th class="px-6 py-4">ID</th>
                                <th class="px-6 py-4">Müşteri</th>
                                <th class="px-6 py-4">Telefon</th>
                                <th class="px-6 py-4 text-right">Hizmet Tipi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 bg-white">
                            @forelse($recentApplications as $app)
                            <tr class="hover:bg-zinc-50/80 transition-colors group">
                                <td class="px-6 py-4">
                                    <span class="font-mono font-bold text-zinc-900">#{{ str_pad($app->id, 5, '0', STR_PAD_LEFT) }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center font-bold text-xs">
                                            {{ substr($app->name, 0, 1) }}
                                        </div>
                                        <span class="font-medium text-zinc-900">{{ $app->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-zinc-600">{{ $app->phone }}</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @php
                                        $serviceType = is_array($app->data) && isset($app->data['service_type']) ? $app->data['service_type'] : 'Bilinmiyor';
                                        $serviceTypeBadge = [
                                            'repair' => 'Onarım',
                                            'new_sewing' => 'Özel Dikim',
                                            'personalization' => 'Özel',
                                            'corporate' => 'Kurumsal',
                                        ][$serviceType] ?? 'Diğer';
                                    @endphp
                                    <span class="inline-flex items-center rounded-md px-2.5 py-1 text-xs font-semibold ring-1 ring-inset bg-blue-50 text-blue-700 ring-blue-600/20">
                                        {{ $serviceTypeBadge }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-zinc-500">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <svg class="w-8 h-8 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                        <p class="font-medium">Henüz hiçbir başvuru bulunmuyor.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </flux:card>
        </div>
        
    </div>
</div>
