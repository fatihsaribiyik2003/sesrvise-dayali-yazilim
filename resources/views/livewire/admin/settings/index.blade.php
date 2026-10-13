<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Setting;

new #[Layout('components.layouts.admin')] class extends Component {
    public function with(): array { return ['settings' => Setting::all()]; }
}; ?>
<div>
<div>
    <flux:heading size='xl' level='1'>Ayarlar</flux:heading>
    <flux:card class='mt-6'><div class="overflow-x-auto">
<table class="w-full text-left border-collapse min-w-[600px]"><thead>
<tr class="border-b border-zinc-200 dark:border-zinc-700 text-sm font-semibold text-zinc-500 dark:text-zinc-400"><th class="py-3 px-4">Anahtar</th><th class="py-3 px-4">Değer</th></tr>
</thead><tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">@foreach($settings as $s)<tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors"><td class="py-3 px-4">{{ $s->key }}</td><td class="py-3 px-4">{{ $s->value }}</td></tr>@endforeach</tbody></table>
</div></flux:card>
</div>
</div>
