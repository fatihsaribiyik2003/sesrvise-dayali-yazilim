<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new
#[Layout('components.layouts.frontend')]
class extends Component {
    public function with(): array
    {
        return ['featuredProducts' => \App\Models\Product::with('images', 'category')->active()->latest('id')->take(4)->get()];
    }

    public function addToCart(int $productId): void
    {
        $this->resetValidation();
        app(\App\Services\Cart::class)->add($productId);
        $this->dispatch('cart-updated');
        $this->dispatch('open-cart');
    }

    public function toggleFavorite(int $productId): void
    {
        abort_unless(\App\Models\Product::active()->whereKey($productId)->exists(), 404);
        $favorites = session('favorites', []);
        $favorites = in_array($productId, $favorites) ? array_values(array_diff($favorites, [$productId])) : [...$favorites, $productId];
        session(['favorites' => $favorites]);
    }
}; ?>

<div>
    @include('livewire.components.ecommerce-hero')
    @include('livewire.components.ecommerce-categories')
    @include('livewire.components.ecommerce-products')
    @include('livewire.components.images')
    @include('livewire.components.tasarim-gunlugu')
    @include('livewire.components.ecommerce-testimonials')
    @include('livewire.components.ecommerce-faq')
</div>
