<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

new #[Layout('components.layouts.admin')] class extends Component {
    use WithFileUploads;

    public ?Product $product = null;

    public $name = '';
    public $slug = '';
    public $category_id = '';
    public $description = '';
    public $price = '';
    public $discount_price = '';
    public $sku = '';
    public $stock = 0;
    public $is_active = true;

    // Fotoğraf yükleme alanı
    public $new_images = [];
    public $existing_images = [];

    public function mount(?Product $product = null)
    {
        if ($product && $product->exists) {
            $this->product = $product;
            $this->name = $product->name;
            $this->slug = $product->slug;
            $this->category_id = $product->category_id;
            $this->description = $product->description;
            $this->price = $product->price;
            $this->discount_price = $product->discount_price;
            $this->sku = $product->sku;
            $this->stock = $product->stock;
            $this->is_active = $product->is_active;
            
            $this->existing_images = $product->images()->orderBy('sort_order')->get();
        }
    }

    public function updatedName()
    {
        if (!$this->product) {
            $this->slug = Str::slug($this->name);
        }
    }

    public function deleteImage($imageId)
    {
        $img = ProductImage::find($imageId);
        if ($img) {
            Storage::disk('public')->delete($img->image_path);
            $img->delete();
            $this->existing_images = $this->product->images()->orderBy('sort_order')->get();
            $this->dispatch('notify', title: 'Başarılı', description: 'Görsel silindi.', type: 'success');
        }
    }

    public function save()
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug,' . ($this->product?->id ?? 'NULL'),
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'sku' => 'nullable|string|max:255|unique:products,sku,' . ($this->product?->id ?? 'NULL'),
            'stock' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'new_images.*' => 'image|max:2048', // 2MB max
        ]);

        unset($validated['new_images']); // model attributes

        if ($this->product) {
            $this->product->update($validated);
            $message = 'Ürün başarıyla güncellendi.';
        } else {
            $this->product = Product::create($validated);
            $message = 'Yeni ürün başarıyla oluşturuldu.';
        }

        // Handle images
        if ($this->new_images && count($this->new_images) > 0) {
            foreach ($this->new_images as $photo) {
                $path = $photo->store('products', 'public');
                ProductImage::create([
                    'product_id' => $this->product->id,
                    'image_path' => $path,
                    'is_main' => false,
                    'sort_order' => 0
                ]);
            }
        }

        session()->flash('status', $message);
        $this->redirect(route('admin.products.index'), navigate: true);
    }

    public function with(): array
    {
        return [
            'categories' => Category::all(),
        ];
    }
}; ?>

<div>
<div>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $product ? 'Ürünü Düzenle' : 'Yeni Ürün Ekle' }}</h1>
            <p class="text-sm text-gray-500">{{ $product ? $product->name . ' ürününü düzenliyorsunuz.' : 'Sisteme yeni bir ürün ekleyin.' }}</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-sm font-medium rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3" />
            </svg>
            Geri Dön
        </a>
    </div>

    <form wire:submit="save">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <div class="lg:col-span-2 space-y-6">
                <!-- Genel Bilgiler -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Genel Bilgiler</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Ürün Adı <span class="text-red-500">*</span></label>
                            <input type="text" wire:model.blur="name" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#911c27] focus:ring focus:ring-[#911c27] focus:ring-opacity-50" placeholder="Örn: El Yapımı Ayıcık" />
                            @error('name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">SEO URL (Slug) <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="slug" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#911c27] focus:ring focus:ring-[#911c27] focus:ring-opacity-50" placeholder="el-yapimi-ayicik" />
                            @error('slug') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Açıklama</label>
                            <textarea wire:model="description" rows="5" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#911c27] focus:ring focus:ring-[#911c27] focus:ring-opacity-50" placeholder="Ürün detayları..."></textarea>
                            @error('description') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <!-- Görseller -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Görseller</h2>
                    
                    <div class="space-y-4">
                        <!-- Mevcut Resimler -->
                        @if(count($existing_images) > 0)
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                                @foreach($existing_images as $img)
                                    <div class="relative group rounded-md border border-gray-200 overflow-hidden bg-gray-50 aspect-square">
                                        <img src="{{ Storage::url($img->image_path) }}" class="w-full h-full object-cover" alt="Product Image">
                                        <button type="button" wire:click="deleteImage({{ $img->id }})" wire:confirm="Bu görseli silmek istediğinize emin misiniz?" class="absolute top-1 right-1 bg-red-600 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <!-- Yeni Resim Yükleme -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Yeni Görsel Yükle (Çoklu Seçim Yapabilirsiniz)</label>
                            <input type="file" wire:model="new_images" multiple accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-[#911c27] file:text-white hover:file:bg-[#6d1416] border border-gray-300 rounded-md p-2" />
                            @error('new_images.*') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Önizleme -->
                        @if($new_images)
                            <div class="mt-4">
                                <p class="text-sm font-medium text-gray-700 mb-2">Yüklenecek Yeni Görseller:</p>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                                    @foreach($new_images as $photo)
                                        <div class="rounded-md border border-gray-200 overflow-hidden bg-gray-50 aspect-square">
                                            <img src="{{ $photo->temporaryUrl() }}" class="w-full h-full object-cover">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <!-- Fiyat ve Stok -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Fiyat & Stok</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Fiyat (₺) <span class="text-red-500">*</span></label>
                            <input type="number" step="0.01" wire:model="price" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#911c27] focus:ring focus:ring-[#911c27] focus:ring-opacity-50" placeholder="0.00" />
                            @error('price') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">İndirimli Fiyat (₺)</label>
                            <input type="number" step="0.01" wire:model="discount_price" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#911c27] focus:ring focus:ring-[#911c27] focus:ring-opacity-50" placeholder="0.00" />
                            @error('discount_price') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Stok Adedi <span class="text-red-500">*</span></label>
                            <input type="number" wire:model="stock" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#911c27] focus:ring focus:ring-[#911c27] focus:ring-opacity-50" placeholder="0" />
                            @error('stock') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Stok Kodu (SKU)</label>
                            <input type="text" wire:model="sku" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#911c27] focus:ring focus:ring-[#911c27] focus:ring-opacity-50" placeholder="PRD-001" />
                            @error('sku') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <!-- Kategori ve Durum -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Kategori & Durum</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                            <select wire:model="category_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-[#911c27] focus:ring focus:ring-[#911c27] focus:ring-opacity-50">
                                <option value="">Kategorisiz</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex items-center mt-4">
                            <input type="checkbox" wire:model="is_active" id="is_active" class="rounded border-gray-300 text-[#911c27] shadow-sm focus:border-[#911c27] focus:ring focus:ring-[#911c27] focus:ring-opacity-50">
                            <label for="is_active" class="ml-2 block text-sm text-gray-900 font-medium">Satışta (Aktif)
                                <p class="text-xs text-gray-500 font-normal">Ürün müşteriler tarafından görülebilir.</p>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('admin.products.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#911c27]">İptal</a>
                    <button type="submit" class="px-4 py-2 bg-[#911c27] border border-transparent rounded-md text-sm font-medium text-white hover:bg-[#6d1416] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#911c27]">
                        Kaydet
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>
</div>
