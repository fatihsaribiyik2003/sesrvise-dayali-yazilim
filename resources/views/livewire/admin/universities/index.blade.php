<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\University;
use Livewire\WithPagination;

new #[Layout('components.layouts.admin')] class extends Component {
    use WithPagination;

    public $search = '';

    public function delete($id)
    {
        $uni = University::find($id);
        if ($uni) {
            if ($uni->logo) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete(str_replace('storage/', '', $uni->logo));
            }
            if ($uni->image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete(str_replace('storage/', '', $uni->image));
            }
            $uni->delete();
            $this->dispatch('notify', title: 'Silindi', description: 'Kurum ve görselleri başarıyla silindi.');
        }
    }

    public function with(): array
    {
        return [
            'universities' => University::query()
                ->when($this->search, function($query) {
                    $query->where('name', 'like', '%'.$this->search.'%')
                          ->orWhere('location', 'like', '%'.$this->search.'%');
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
            <flux:heading size="xl" level="1">Kurumsal Anlaşmalar & Üniversiteler</flux:heading>
            <flux:subheading size="lg">Anlaşmalı olduğunuz kurumları yönetin.</flux:subheading>
        </div>
        <flux:button href="/admin/universities/create" variant="primary" icon="plus">Yeni Kurum Ekle</flux:button>
    </div>

    <flux:card>
        <div class="mb-6 max-w-md">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="Kurum adı veya konum ara..." />
        </div>

        <div class="overflow-x-auto">
<table class="w-full text-left border-collapse min-w-[600px]">
            <thead>
<tr class="border-b border-zinc-200 dark:border-zinc-700 text-sm font-semibold text-zinc-500 dark:text-zinc-400">
                <th class="py-3 px-4">Logo</th>
                <th class="py-3 px-4">Kurum Adı</th>
                <th class="py-3 px-4">Konum</th>
                <th class="py-3 px-4">Slug</th>
                <th class="py-3 px-4">İşlemler</th>
            </tr>
</thead>

            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                @forelse($universities as $uni)
                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                    <td class="py-3 px-4">
                        <div class="w-12 h-12 rounded-lg bg-zinc-50 border border-zinc-100 flex items-center justify-center overflow-hidden p-1">
                            @if($uni->logo)
                                <img src="{{ asset($uni->logo) }}" alt="{{ $uni->name }}" class="max-w-full max-h-full object-contain">
                            @else
                                <flux:icon.building-office-2 class="w-6 h-6 text-zinc-300" />
                            @endif
                        </div>
                    </td>
                    <td class="py-3 px-4" class="font-bold">{{ $uni->name }}</td>
                    <td class="py-3 px-4" class="text-zinc-500">{{ $uni->location ?? '-' }}</td>
                    <td class="py-3 px-4">
                        <flux:badge color="zinc">{{ $uni->slug }}</flux:badge>
                    </td>
                    <td class="py-3 px-4">
                        <flux:button variant="ghost" size="sm" icon="pencil-square" href="/admin/universities/{{ $uni->id }}/edit" />
                        <flux:button variant="ghost" size="sm" icon="trash" class="text-red-600" wire:click="delete({{ $uni->id }})" wire:confirm="Bu kurumu silmek istediğinize emin misiniz? (Altındaki tüm programlar da silinir)" />
                    </td>
                </tr>
                @empty
                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                    <td class="py-3 px-4" colspan="5" class="text-center text-zinc-500 py-8">Kayıtlı kurum bulunmuyor.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
</div>
        
        <div class="mt-4">
            {{ $universities->links() }}
        </div>
    </flux:card>
</div>
</div>
