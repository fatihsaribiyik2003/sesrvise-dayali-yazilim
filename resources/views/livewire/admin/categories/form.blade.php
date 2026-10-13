<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Category;
use Illuminate\Support\Str;

new #[Layout('components.layouts.admin')] class extends Component {
    public ?Category $category = null;

    public $name = '';
    public $slug = '';
    public $parent_id = '';
    public $is_active = true;

    public function mount(?Category $category = null)
    {
        if ($category && $category->exists) {
            $this->category = $category;
            $this->name = $category->name;
            $this->slug = $category->slug;
            $this->parent_id = $category->parent_id;
            $this->is_active = $category->is_active;
        }
    }

    public function updatedName()
    {
        if (!$this->category) {
            $this->slug = Str::slug($this->name);
        }
    }

    public function save()
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . ($this->category?->id ?? 'NULL'),
            'parent_id' => 'nullable|exists:categories,id',
            'is_active' => 'boolean',
        ]);

        // Kategori kendi kendisinin üst kategorisi olamaz
        if ($this->category && $this->parent_id == $this->category->id) {
            $this->addError('parent_id', 'Bir kategori kendisinin üst kategorisi olamaz.');
            return;
        }

        if ($this->category) {
            $this->category->update($validated);
            $message = 'Kategori başarıyla güncellendi.';
        } else {
            Category::create($validated);
            $message = 'Yeni kategori başarıyla oluşturuldu.';
        }

        session()->flash('status', $message);
        $this->redirect(route('admin.categories.index'), navigate: true);
    }

    public function with(): array
    {
        $query = Category::query();
        
        // Düzenleniyorsa, kendini ve kendi alt kategorilerini seçeneklerden çıkar
        if ($this->category) {
            $query->where('id', '!=', $this->category->id)
                  ->where(function($q) {
                      $q->whereNull('parent_id')
                        ->orWhere('parent_id', '!=', $this->category->id);
                  });
        }
        
        return [
            'availableCategories' => $query->get(),
        ];
    }
}; ?>

<div>
<div>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $category ? 'Kategoriyi Düzenle' : 'Yeni Kategori Ekle' }}</h1>
            <p class="text-sm text-gray-500">{{ $category ? $category->name . ' kategorisini düzenliyorsunuz.' : 'Sisteme yeni bir kategori ekleyin.' }}</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-sm font-medium rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3" />
            </svg>
            Geri Dön
        </a>
    </div>

    <div class="max-w-2xl bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <form wire:submit="save" class="space-y-6">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori Adı <span class="text-red-500">*</span></label>
                    <input type="text" wire:model.blur="name" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#911c27] focus:ring focus:ring-[#911c27] focus:ring-opacity-50" placeholder="Örn: Eğitici Oyuncaklar" />
                    @error('name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">SEO URL (Slug) <span class="text-red-500">*</span></label>
                    <input type="text" wire:model="slug" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#911c27] focus:ring focus:ring-[#911c27] focus:ring-opacity-50" placeholder="egitici-oyuncaklar" />
                    @error('slug') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Üst Kategori</label>
                    <select wire:model="parent_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#911c27] focus:ring focus:ring-[#911c27] focus:ring-opacity-50">
                        <option value="">(Ana Kategori Olarak Belirle)</option>
                        @foreach($availableCategories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('parent_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex items-center mt-4">
                    <input type="checkbox" wire:model="is_active" id="is_active" class="rounded border-gray-300 text-[#911c27] shadow-sm focus:border-[#911c27] focus:ring focus:ring-[#911c27] focus:ring-opacity-50">
                    <label for="is_active" class="ml-2 block text-sm text-gray-900 font-medium">Aktif
                        <p class="text-xs text-gray-500 font-normal">Bu kategori sitede görünür olsun.</p>
                    </label>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#911c27]">İptal</a>
                <button type="submit" class="px-4 py-2 bg-[#911c27] border border-transparent rounded-md text-sm font-medium text-white hover:bg-[#6d1416] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#911c27]">
                    Kaydet
                </button>
            </div>

        </form>
    </div>
</div>
</div>
