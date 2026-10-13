<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\University;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;

new #[Layout('components.layouts.admin')] class extends Component {
    use WithFileUploads;

    public ?University $university = null;
    
    public $name = '';
    public $slug = '';
    public $location = '';
    public $description = '';
    public $discount_note = '';
    
    public $logo;
    public $existing_logo = null;
    
    public $image;
    public $existing_image = null;

    public function mount(University $university = null)
    {
        if ($university && $university->exists) {
            $this->university = $university;
            $this->name = $university->name;
            $this->slug = $university->slug;
            $this->location = $university->location;
            $this->description = $university->description;
            $this->discount_note = $university->discount_note;
            $this->existing_logo = $university->logo;
            $this->existing_image = $university->image;
        }
    }

    public function updatedName()
    {
        if (!$this->university || !$this->university->exists) {
            $this->slug = Str::slug($this->name);
        }
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:universities,slug,' . ($this->university->id ?? 'NULL'),
            'location' => 'nullable|string|max:255',
            'logo' => 'nullable|image|max:1024',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = [
            'name' => $this->name,
            'slug' => Str::slug($this->slug),
            'location' => $this->location,
            'description' => $this->description,
            'discount_note' => $this->discount_note,
        ];

        if ($this->logo) {
            if ($this->university && $this->university->logo) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete(str_replace('storage/', '', $this->university->logo));
            }
            $logoPath = $this->logo->store('universities', 'public');
            $data['logo'] = 'storage/' . $logoPath;
        }
        
        if ($this->image) {
            if ($this->university && $this->university->image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete(str_replace('storage/', '', $this->university->image));
            }
            $imagePath = $this->image->store('universities', 'public');
            $data['image'] = 'storage/' . $imagePath;
        }

        if ($this->university && $this->university->exists) {
            $this->university->update($data);
            $this->dispatch('notify', title: 'Başarılı', description: 'Kurum güncellendi.');
        } else {
            University::create($data);
            $this->dispatch('notify', title: 'Başarılı', description: 'Yeni kurum eklendi.');
        }

        return redirect()->route('admin.universities.index');
    }
}; ?>

<div>
<div>
    <div class="flex items-center gap-4 mb-6">
        <flux:button variant="ghost" icon="arrow-left" href="/admin/universities" />
        <div>
            <flux:heading size="xl" level="1">{{ $university ? 'Kurumu Düzenle' : 'Yeni Kurum Ekle' }}</flux:heading>
        </div>
    </div>

    <div class="max-w-4xl">
        <flux:card>
            <form wire:submit="save" class="space-y-6">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input wire:model.live="name" label="Kurum Adı *" placeholder="Örn: ABC Üniversitesi" />
                    <flux:input wire:model="slug" label="URL (Slug) *" placeholder="abc-universitesi" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input wire:model="location" label="Konum / Şehir" placeholder="Örn: İstanbul" />
                    <flux:input wire:model="discount_note" label="İndirim / Kampanya Notu" placeholder="Örn: Öğrencilere %15 İndirim" />
                </div>

                <flux:textarea wire:model="description" label="Açıklama" rows="4" placeholder="Kurum hakkında kısa bilgi..." />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-zinc-100">
                    <div class="space-y-2">
                        <flux:label>Kurum Logosu</flux:label>
                        <input type="file" wire:model="logo" class="block w-full text-sm text-zinc-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-zinc-50 file:text-zinc-700 hover:file:bg-zinc-100" />
                        @error('logo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        
                        @if ($logo)
                            <div class="mt-2"><img src="{{ $logo->temporaryUrl() }}" class="w-24 h-24 object-contain rounded-md border border-zinc-200"></div>
                        @elseif($existing_logo)
                            <div class="mt-2"><img src="{{ asset($existing_logo) }}" class="w-24 h-24 object-contain rounded-md border border-zinc-200"></div>
                        @endif
                    </div>
                    
                    <div class="space-y-2">
                        <flux:label>Kapak Görseli</flux:label>
                        <input type="file" wire:model="image" class="block w-full text-sm text-zinc-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-zinc-50 file:text-zinc-700 hover:file:bg-zinc-100" />
                        @error('image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        
                        @if ($image)
                            <div class="mt-2"><img src="{{ $image->temporaryUrl() }}" class="w-full max-h-32 object-cover rounded-md border border-zinc-200"></div>
                        @elseif($existing_image)
                            <div class="mt-2"><img src="{{ asset($existing_image) }}" class="w-full max-h-32 object-cover rounded-md border border-zinc-200"></div>
                        @endif
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-zinc-100">
                    <flux:button variant="ghost" href="/admin/universities">İptal</flux:button>
                    <flux:button type="submit" variant="primary">{{ $university ? 'Güncelle' : 'Kaydet' }}</flux:button>
                </div>
            </form>
        </flux:card>
    </div>
</div>
</div>
