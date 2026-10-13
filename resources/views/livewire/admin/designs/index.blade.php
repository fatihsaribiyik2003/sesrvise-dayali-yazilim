<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\DesignRequest;
use Livewire\WithPagination;

new #[Layout('components.layouts.admin')] class extends Component {
    use WithPagination;
    public string $search = '';
    public string $statusFilter = '';

    public function delete(int $id): void
    {
        DesignRequest::find($id)?->delete();
        $this->dispatch('notify', title: 'Silindi', description: 'Tasarim talebi silindi.');
    }

    public function updateStatus(int $id, string $status): void
    {
        DesignRequest::find($id)?->update(['status' => $status]);
    }

    public function with(): array
    {
        return [
            'designs' => DesignRequest::when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
                ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
                ->latest()->paginate(15),
        ];
    }
}; ?>
<div>
<div>
    <flux:heading size="xl" level="1" class="mb-6">Ozel Tasarim Talepleri</flux:heading>

    <div class="flex gap-3 mb-4">
        <flux:input wire:model.live.debounce.300ms="search" placeholder="Isim ara..." icon="magnifying-glass" class="max-w-sm" />
        <flux:select wire:model.live="statusFilter" class="max-w-xs">
            <option value="">Tum Durumlar</option>
            <option value="pending">Bekliyor</option>
            <option value="in_progress">Devam Ediyor</option>
            <option value="completed">Tamamlandi</option>
            <option value="cancelled">Iptal</option>
        </flux:select>
    </div>

    <flux:card>
        <div class="overflow-x-auto">
<table class="w-full text-left border-collapse min-w-[600px]">
            <thead>
<tr class="border-b border-zinc-200 dark:border-zinc-700 text-sm font-semibold text-zinc-500 dark:text-zinc-400">
                <th class="py-3 px-4">Musteri</th>
                <th class="py-3 px-4">Aciklama</th>
                <th class="py-3 px-4">Durum</th>
                <th class="py-3 px-4">Tarih</th>
                <th class="py-3 px-4">Islemler</th>
            </tr>
</thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                @forelse($designs as $d)
                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                        <td class="py-3 px-4">
                            <div class="font-medium">{{ $d->name }}</div>
                            <div class="text-xs text-gray-500">{{ $d->email }}</div>
                        </td>
                        <td class="py-3 px-4" class="max-w-xs truncate text-gray-500">{{ Str::limit($d->description, 60) }}</td>
                        <td class="py-3 px-4">
                            <flux:select wire:change="updateStatus({{ $d->id }}, $event.target.value)" class="text-xs py-0.5">
                                <option value="pending" {{ $d->status == 'pending' ? 'selected' : '' }}>Bekliyor</option>
                                <option value="in_progress" {{ $d->status == 'in_progress' ? 'selected' : '' }}>Devam Ediyor</option>
                                <option value="completed" {{ $d->status == 'completed' ? 'selected' : '' }}>Tamamlandi</option>
                                <option value="cancelled" {{ $d->status == 'cancelled' ? 'selected' : '' }}>Iptal</option>
                            </flux:select>
                        </td>
                        <td class="py-3 px-4" class="text-xs text-gray-500">{{ $d->created_at->format('d.m.Y') }}</td>
                        <td class="py-3 px-4">
                            <flux:button
                                variant="ghost" size="sm" icon="trash" class="text-red-600"
                                wire:click="delete({{ $d->id }})"
                                wire:confirm="Bu tasarim talebini silmek istediginizden emin misiniz?"
                                wire:loading.attr="disabled"
                            />
                        </td>
                    </tr>
                @empty
                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors"><td class="py-3 px-4" colspan="5" class="text-center text-gray-400 py-8">Henuz talep yok.</td></tr>
                @endforelse
            </tbody>
        </table>
</div>
        <div class="mt-4">{{ $designs->links() }}</div>
    </flux:card>
</div>
</div>
