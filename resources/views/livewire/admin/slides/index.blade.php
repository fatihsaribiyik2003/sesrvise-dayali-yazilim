<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Slide;

new #[Layout('components.layouts.admin')] class extends Component {
    public function delete($id)
    {
        $slide = Slide::find($id);
        if ($slide) {
            if ($slide->image_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete(str_replace('storage/', '', $slide->image_path));
            }
            $slide->delete();
            $this->dispatch('notify', title: 'Slayt Silindi', description: 'Kayıt ve görsel başarıyla silindi.');
        }
    }

    public function with(): array
    {
        return [
            'slides' => Slide::orderBy('order')->get(),
        ];
    }
}; ?>

<div>
<div>
    <div class="flex justify-between items-center mb-6">
        <div>
            <flux:heading size="xl" level="1">Ana Sayfa Slider</flux:heading>
            <flux:subheading size="lg">Ana sayfada dönen görsel ve metinleri yönetin.</flux:subheading>
        </div>
        <flux:button href="/admin/slides/create" variant="primary" icon="plus">Yeni Slayt</flux:button>
    </div>

    <flux:card>
        <div class="overflow-x-auto">
<table class="w-full text-left border-collapse min-w-[600px]">
            <thead>
<tr class="border-b border-zinc-200 dark:border-zinc-700 text-sm font-semibold text-zinc-500 dark:text-zinc-400">
                <th class="py-3 px-4">Görsel</th>
                <th class="py-3 px-4">Başlık</th>
                <th class="py-3 px-4">Sıra</th>
                <th class="py-3 px-4">Durum</th>
                <th class="py-3 px-4">İşlemler</th>
            </tr>
</thead>

            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                @forelse($slides as $slide)
                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                    <td class="py-3 px-4">
                        <div class="w-32 h-16 rounded-md overflow-hidden bg-zinc-100">
                            @if($slide->image_path)
                                <img src="{{ asset($slide->image_path) }}" alt="{{ $slide->title }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                    </td>
                    <td class="py-3 px-4" class="font-medium">
                        {{ $slide->title }}
                        <div class="text-xs text-zinc-500 truncate max-w-xs">{{ $slide->subtitle }}</div>
                    </td>
                    <td class="py-3 px-4">{{ $slide->order }}</td>
                    <td class="py-3 px-4">
                        @if($slide->is_active)
                            <flux:badge color="green">Aktif</flux:badge>
                        @else
                            <flux:badge color="zinc">Pasif</flux:badge>
                        @endif
                    </td>
                    <td class="py-3 px-4">
                        <flux:button variant="ghost" size="sm" icon="pencil-square" href="/admin/slides/{{ $slide->id }}/edit" />
                        <flux:button variant="ghost" size="sm" icon="trash" class="text-red-600" wire:click="delete({{ $slide->id }})" wire:confirm="Bu slaytı silmek istediğinize emin misiniz?" />
                    </td>
                </tr>
                @empty
                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                    <td class="py-3 px-4" colspan="5" class="text-center text-zinc-500 py-8">Kayıtlı slayt bulunmuyor.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
</div>
    </flux:card>
</div>
</div>
