<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Slide;
use Livewire\WithFileUploads;

new #[Layout('components.layouts.admin')] class extends Component {
    use WithFileUploads;

    public ?Slide $slide = null;
    
    public $title = '';
    public $subtitle = '';
    public $description = '';
    public $button_text = '';
    public $button_link = '';
    public $order = 0;
    public $is_active = true;
    
    public $image;
    public $existing_image = null;

    public function mount(Slide $slide = null)
    {
        if ($slide && $slide->exists) {
            $this->slide = $slide;
            $this->title = $slide->title;
            $this->subtitle = $slide->subtitle;
            $this->description = $slide->description;
            $this->button_text = $slide->button_text;
            $this->button_link = $slide->button_link;
            $this->order = $slide->order;
            $this->is_active = (bool)$slide->is_active;
            $this->existing_image = $slide->image_path;
        }
    }

    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'order' => 'required|integer',
            'image' => $this->slide ? 'nullable|image|max:2048' : 'required|image|max:2048',
        ]);

        $data = [
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'description' => $this->description,
            'button_text' => $this->button_text,
            'button_link' => $this->button_link,
            'order' => $this->order,
            'is_active' => $this->is_active,
        ];

        if ($this->image) {
            if ($this->slide && $this->slide->image_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete(str_replace('storage/', '', $this->slide->image_path));
            }
            $filename = $this->image->store('slides', 'public');
            $data['image_path'] = 'storage/' . $filename;
        }

        if ($this->slide && $this->slide->exists) {
            $this->slide->update($data);
            $this->dispatch('notify', title: 'Başarılı', description: 'Slayt güncellendi.');
        } else {
            Slide::create($data);
            $this->dispatch('notify', title: 'Başarılı', description: 'Yeni slayt oluşturuldu.');
        }

        return redirect()->route('admin.slides.index');
    }
}; ?>

<div>
<div>
    <div class="flex items-center gap-4 mb-6">
        <flux:button variant="ghost" icon="arrow-left" href="/admin/slides" />
        <div>
            <flux:heading size="xl" level="1">{{ $slide ? 'Slaytı Düzenle' : 'Yeni Slayt Ekle' }}</flux:heading>
        </div>
    </div>

    <div class="max-w-3xl">
        <flux:card>
            <form wire:submit="save" class="space-y-6">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input wire:model="title" label="Ana Başlık *" placeholder="Slayt başlığı" />
                    <flux:input wire:model="subtitle" label="Alt Başlık" placeholder="Kısa vurgu cümlesi" />
                </div>

                <flux:textarea wire:model="description" label="Açıklama" rows="3" placeholder="Slayt açıklaması (isteğe bağlı)" />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input wire:model="button_text" label="Buton Metni" placeholder="Örn: Hemen Keşfet" />
                    <flux:input wire:model="button_link" label="Buton Linki" placeholder="Örn: /urunlerimiz" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input type="number" wire:model="order" label="Sıralama (Küçükten Büyüğe)" />
                    <flux:switch wire:model="is_active" label="Aktif mi?" class="mt-8" />
                </div>

                <div class="space-y-2">
                    <flux:label>Görsel (Masaüstü için yatay geniş görsel önerilir) *</flux:label>
                    <input type="file" wire:model="image" class="block w-full text-sm text-zinc-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-zinc-50 file:text-zinc-700 hover:file:bg-zinc-100" />
                    <div wire:loading wire:target="image" class="text-sm text-blue-600 mt-1">Yükleniyor...</div>
                    @error('image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                @if ($image)
                    <div class="mt-2">
                        <p class="text-sm text-zinc-500 mb-2">Yeni Görsel Önizleme:</p>
                        <img src="{{ $image->temporaryUrl() }}" class="w-full max-h-64 object-cover rounded-md border border-zinc-200">
                    </div>
                @elseif($existing_image)
                    <div class="mt-2">
                        <p class="text-sm text-zinc-500 mb-2">Mevcut Görsel:</p>
                        <img src="{{ asset($existing_image) }}" class="w-full max-h-64 object-cover rounded-md border border-zinc-200">
                    </div>
                @endif

                <div class="flex justify-end gap-3 pt-4 border-t border-zinc-100">
                    <flux:button variant="ghost" href="/admin/slides">İptal</flux:button>
                    <flux:button type="submit" variant="primary">{{ $slide ? 'Güncelle' : 'Kaydet' }}</flux:button>
                </div>
            </form>
        </flux:card>
    </div>
</div>
</div>
