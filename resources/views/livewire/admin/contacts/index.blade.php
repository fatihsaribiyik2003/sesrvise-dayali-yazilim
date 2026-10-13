<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\ContactMessage;
use Livewire\WithPagination;

new #[Layout('components.layouts.admin')] class extends Component {
    use WithPagination;
    public string $search = '';

    public function delete(int $id): void
    {
        ContactMessage::find($id)?->delete();
        $this->dispatch('notify', title: 'Silindi', description: 'Mesaj silindi.');
    }

    public function markRead(int $id): void
    {
        ContactMessage::find($id)?->update(['is_read' => true]);
    }

    public function with(): array
    {
        return [
            'messages' => ContactMessage::when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%")->orWhere('email', 'like', "%{$this->search}%"))
                ->latest()->paginate(15),
        ];
    }
}; ?>
<div>
<div>
    <flux:heading size="xl" level="1" class="mb-6">Iletisim Mesajlari</flux:heading>

    <flux:input wire:model.live.debounce.300ms="search" placeholder="Isim veya e-posta ara..." icon="magnifying-glass" class="mb-4 max-w-sm" />

    <flux:card>
        <div class="overflow-x-auto">
<table class="w-full text-left border-collapse min-w-[600px]">
            <thead>
<tr class="border-b border-zinc-200 dark:border-zinc-700 text-sm font-semibold text-zinc-500 dark:text-zinc-400">
                <th class="py-3 px-4">Gonderen</th>
                <th class="py-3 px-4">Konu</th>
                <th class="py-3 px-4">Mesaj</th>
                <th class="py-3 px-4">Durum</th>
                <th class="py-3 px-4">Tarih</th>
                <th class="py-3 px-4">Islemler</th>
            </tr>
</thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                @forelse($messages as $msg)
                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors" class="{{ !$msg->is_read ? 'bg-blue-50/50 dark:bg-blue-900/10' : '' }}">
                        <td class="py-3 px-4">
                            <div class="font-medium">{{ $msg->name }}</div>
                            <div class="text-xs text-gray-500">{{ $msg->email }}</div>
                        </td>
                        <td class="py-3 px-4">{{ $msg->subject ?? '-' }}</td>
                        <td class="py-3 px-4" class="max-w-xs truncate text-gray-500">{{ Str::limit($msg->message, 50) }}</td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $msg->is_read ? 'bg-gray-100 text-gray-500' : 'bg-blue-100 text-blue-700' }}">
                                {{ $msg->is_read ? 'Okundu' : 'Yeni' }}
                            </span>
                        </td>
                        <td class="py-3 px-4" class="text-xs text-gray-500">{{ $msg->created_at->format('d.m.Y H:i') }}</td>
                        <td class="py-3 px-4">
                            <div class="flex gap-1">
                                @if(!$msg->is_read)
                                    <flux:button variant="ghost" size="sm" icon="check" class="text-blue-600" wire:click="markRead({{ $msg->id }})" wire:loading.attr="disabled" />
                                @endif
                                <flux:button
                                    variant="ghost" size="sm" icon="trash" class="text-red-600"
                                    wire:click="delete({{ $msg->id }})"
                                    wire:confirm="Bu mesaji silmek istediginizden emin misiniz?"
                                    wire:loading.attr="disabled"
                                />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors"><td class="py-3 px-4" colspan="6" class="text-center text-gray-400 py-8">Henuz mesaj yok.</td></tr>
                @endforelse
            </tbody>
        </table>
</div>
        <div class="mt-4">{{ $messages->links() }}</div>
    </flux:card>
</div>
</div>
