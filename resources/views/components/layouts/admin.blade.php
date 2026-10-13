<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'IkuToys Admin' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />
    @livewireStyles
</head>
<body class="min-h-screen bg-white dark:bg-zinc-800">

    <flux:sidebar sticky stashable class="bg-zinc-50 dark:bg-zinc-900 border-r border-zinc-200 dark:border-zinc-700">
        <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

        <flux:brand wire:navigate href="/admin/dashboard" name="IkuToys Admin" class="px-2" />

        <flux:input as="button" variant="filled" placeholder="Ara..." icon="magnifying-glass" />

        <flux:navlist variant="outline">
            <flux:navlist.item icon="home" wire:navigate href="/admin/dashboard" :current="request()->is('admin/dashboard')">Dashboard</flux:navlist.item>
            <flux:navlist.item icon="photo" wire:navigate href="/admin/slides" :current="request()->is('admin/slides*')">Slider</flux:navlist.item>
            <flux:navlist.item icon="users" wire:navigate href="/admin/users" :current="request()->is('admin/users*')">Kullanıcılar</flux:navlist.item>
            <flux:navlist.item icon="envelope-open" wire:navigate href="/admin/applications" :current="request()->is('admin/applications*')">Başvurular</flux:navlist.item>
            <flux:navlist.item icon="academic-cap" wire:navigate href="/admin/universities" :current="request()->is('admin/universities*')">Kurumlar</flux:navlist.item>
            <flux:navlist.item icon="shopping-bag" wire:navigate href="/admin/products" :current="request()->is('admin/products*')">Ürünler</flux:navlist.item>
            <flux:navlist.item icon="folder" wire:navigate href="/admin/categories" :current="request()->is('admin/categories*')">Kategoriler</flux:navlist.item>
            <flux:navlist.item icon="shopping-cart" wire:navigate href="/admin/orders" :current="request()->is('admin/orders*')">Siparişler</flux:navlist.item>
        </flux:navlist>

        <flux:spacer />

        <flux:navlist variant="outline">
            <flux:navlist.item icon="cog-6-tooth" wire:navigate href="/admin/settings" :current="request()->is('admin/settings*')">Ayarlar</flux:navlist.item>
            <flux:navlist.item icon="question-mark-circle" wire:navigate href="/admin/faqs" :current="request()->is('admin/faqs*')">S.S.S.</flux:navlist.item>
            <flux:navlist.item icon="star" wire:navigate href="/admin/testimonials" :current="request()->is('admin/testimonials*')">Müşteri Yorumları</flux:navlist.item>
            <flux:navlist.item icon="paint-brush" wire:navigate href="/admin/designs" :current="request()->is('admin/designs*')">Özel Tasarımlar</flux:navlist.item>
            <flux:navlist.item icon="chat-bubble-left-ellipsis" wire:navigate href="/admin/contacts" :current="request()->is('admin/contacts*')">İletişim</flux:navlist.item>
            <flux:navlist.item icon="arrow-left" wire:navigate href="/">Siteye Dön</flux:navlist.item>
        </flux:navlist>
    </flux:sidebar>

    <flux:header class="lg:hidden">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-3" inset="left" />
        <flux:spacer />
    </flux:header>

    <flux:main>
        {{ $slot }}
    </flux:main>

    @fluxScripts
    @livewireScripts
</body>
</html>
