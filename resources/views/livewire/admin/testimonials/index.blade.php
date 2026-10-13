<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Testimonial;
use Livewire\WithPagination;

new #[Layout('components.layouts.admin')] class extends Component {
    use WithPagination;
    public string $search = '';

    public function delete(int $id): void
    {
        Testimonial::find($id)?->delete();
        $this->dispatch('notify', title: 'Silindi', description: 'Musteri yorumu silindi.');
    }

    public function with(): array
    {
        return [
            'testimonials' => Testimonial::when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
                ->latest()->paginate(15),
        ];
    }
}; ?>
<div>
<div>
    <flux:heading size="xl" level="1" class="mb-6">Musteri Yorumlari</flux:heading>

    <flux:input wire:model.live.debounce.300ms="search" placeholder="Isim ara..." icon="magnifying-glass" class="mb-4 max-w-sm" />

    <flux:card>
        <div class="overflow-x-auto">
<table class="w-full text-left border-collapse min-w-[600px]">
            <thead>
<tr class="border-b border-zinc-200 dark:border-zinc-700 text-sm font-semibold text-zinc-500 dark:text-zinc-400">
                <th class="py-3 px-4 w-20">Resim</th>
                <th class="py-3 px-4">Isim</th>
                <th class="py-3 px-4">Yorum</th>
                <th class="py-3 px-4">Puan</th>
                <th class="py-3 px-4">Durum</th>
                <th class="py-3 px-4">Islemler</th>
            </tr>
</thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                @forelse($testimonials as $t)
                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                        <td class="py-3 px-4">
                            @if($t->image)
                                <img src="{{ $t->image }}" alt="{{ $t->name }}" class="w-12 h-12 object-cover rounded-md shadow-sm border border-zinc-200" />
                            @else
                                <div class="w-12 h-12 rounded-md bg-zinc-100 flex items-center justify-center text-zinc-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            @endif
                        </td>
                        <td class="py-3 px-4" class="font-medium">{{ $t->name }}</td>
                        <td class="py-3 px-4" class="max-w-xs truncate text-gray-500">{{ Str::limit($t->content, 50) }}</td>
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-1 text-amber-400">
                                @for($i=1;$i<=5;$i++)
                                    <svg class="w-3.5 h-3.5 {{ $i <= $t->rating ? 'fill-current' : 'text-gray-200 fill-current' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $t->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $t->is_active ? 'Aktif' : 'Pasif' }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <flux:button
                                variant="ghost" size="sm" icon="trash" class="text-red-600"
                                wire:click="delete({{ $t->id }})"
                                wire:confirm="Bu yorumu silmek istediginizden emin misiniz?"
                                wire:loading.attr="disabled"
                            />
                        </td>
                    </tr>
                @empty
                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors"><td class="py-3 px-4" colspan="5" class="text-center text-gray-400 py-8">Henuz kayit yok.</td></tr>
                @endforelse
            </tbody>
        </table>
</div>
        <div class="mt-4">{{ $testimonials->links() }}</div>
    </flux:card>
</div>
</div>
