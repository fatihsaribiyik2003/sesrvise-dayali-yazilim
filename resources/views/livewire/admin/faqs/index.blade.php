<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Faq;
use Livewire\WithPagination;

new #[Layout('components.layouts.admin')] class extends Component {
    use WithPagination;
    public string $search = '';

    public function delete(int $id): void
    {
        Faq::find($id)?->delete();
        $this->dispatch('notify', title: 'Silindi', description: 'SSS kaydı silindi.');
    }

    public function with(): array
    {
        return [
            'faqs' => Faq::when($this->search, fn($q) => $q->where('question', 'like', "%{$this->search}%"))
                ->latest()->paginate(15),
        ];
    }
}; ?>
<div>
<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl" level="1">Sık Sorulan Sorular</flux:heading>
    </div>

    <flux:input wire:model.live.debounce.300ms="search" placeholder="Soru ara..." icon="magnifying-glass" class="mb-4 max-w-sm" />

    <flux:card>
        <div class="overflow-x-auto">
<table class="w-full text-left border-collapse min-w-[600px]">
            <thead>
<tr class="border-b border-zinc-200 dark:border-zinc-700 text-sm font-semibold text-zinc-500 dark:text-zinc-400">
                <th class="py-3 px-4">Soru</th>
                <th class="py-3 px-4">Cevap</th>
                <th class="py-3 px-4">Durum</th>
                <th class="py-3 px-4">İşlemler</th>
            </tr>
</thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                @forelse($faqs as $f)
                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                        <td class="py-3 px-4" class="font-medium max-w-xs truncate">{{ $f->question }}</td>
                        <td class="py-3 px-4" class="max-w-xs truncate text-gray-500">{{ Str::limit($f->answer, 60) }}</td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $f->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $f->is_active ? 'Aktif' : 'Pasif' }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <flux:button
                                variant="ghost" size="sm" icon="trash" class="text-red-600"
                                wire:click="delete({{ $f->id }})"
                                wire:confirm="Bu SSS kaydini silmek istediginizden emin misiniz?"
                                wire:loading.attr="disabled"
                            />
                        </td>
                    </tr>
                @empty
                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                        <td class="py-3 px-4" colspan="4" class="text-center text-gray-400 py-8">Henuz kayit yok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
</div>
        <div class="mt-4">{{ $faqs->links() }}</div>
    </flux:card>
</div>
</div>
