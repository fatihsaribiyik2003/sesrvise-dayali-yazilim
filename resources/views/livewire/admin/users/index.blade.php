<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\User;
use Livewire\WithPagination;

new #[Layout('components.layouts.admin')] class extends Component {
    use WithPagination;

    public $search = '';

    public function delete($id)
    {
        $user = User::find($id);
        
        if ($user && $user->id !== auth()->id()) {
            $user->delete();
            $this->dispatch('notify', title: 'Kullanıcı Silindi', description: 'Kullanıcı başarıyla silindi.');
        } else {
            $this->dispatch('notify', title: 'Hata', description: 'Kendi hesabınızı veya bulunamayan bir kullanıcıyı silemezsiniz.');
        }
    }

    public function toggleAdmin($id)
    {
        $user = User::find($id);
        if ($user && $user->id !== auth()->id()) {
            if ($user->hasRole('admin')) {
                $user->removeRole('admin');
                $this->dispatch('notify', title: 'Yetki Alındı', description: 'Kullanıcının admin yetkisi kaldırıldı.');
            } else {
                $user->assignRole('admin');
                $this->dispatch('notify', title: 'Yetki Verildi', description: 'Kullanıcıya admin yetkisi verildi.');
            }
        }
    }

    public function with(): array
    {
        return [
            'users' => User::query()
                ->when($this->search, function($query) {
                    $query->where('name', 'like', '%'.$this->search.'%')
                          ->orWhere('email', 'like', '%'.$this->search.'%');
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
            <flux:heading size="xl" level="1">Kullanıcılar</flux:heading>
            <flux:subheading size="lg">Sisteme kayıtlı müşterileri ve yöneticileri yönetin.</flux:subheading>
        </div>
    </div>

    <flux:card>
        <div class="mb-6 max-w-md">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="İsim veya e-posta ara..." />
        </div>

        <div class="overflow-x-auto">
<table class="w-full text-left border-collapse min-w-[600px]">
            <thead>
<tr class="border-b border-zinc-200 dark:border-zinc-700 text-sm font-semibold text-zinc-500 dark:text-zinc-400">
                <th class="py-3 px-4">ID</th>
                <th class="py-3 px-4">Kullanıcı</th>
                <th class="py-3 px-4">Rol</th>
                <th class="py-3 px-4">Kayıt Tarihi</th>
                <th class="py-3 px-4">İşlemler</th>
            </tr>
</thead>

            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                @forelse($users as $user)
                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                    <td class="py-3 px-4" class="font-bold text-zinc-500">#{{ $user->id }}</td>
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-3">
                            <flux:avatar size="sm" src="{{ $user->profile_photo_url ?? '' }}" />
                            <div>
                                <div class="font-medium">{{ $user->name }}</div>
                                <div class="text-xs text-zinc-500">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="py-3 px-4">
                        @if($user->hasRole('admin'))
                            <flux:badge color="red">Admin</flux:badge>
                        @elseif($user->hasRole('editor'))
                            <flux:badge color="blue">Editör</flux:badge>
                        @else
                            <flux:badge color="zinc">Müşteri</flux:badge>
                        @endif
                    </td>
                    <td class="py-3 px-4" class="text-zinc-500">{{ $user->created_at->format('d.m.Y') }}</td>
                    <td class="py-3 px-4">
                        @if($user->id !== auth()->id())
                            <flux:dropdown>
                                <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal" />
                                <flux:menu>
                                    @if($user->hasRole('admin'))
                                        <flux:menu.item wire:click="toggleAdmin({{ $user->id }})">Admin Yetkisini Al</flux:menu.item>
                                    @else
                                        <flux:menu.item wire:click="toggleAdmin({{ $user->id }})">Admin Yetkisi Ver</flux:menu.item>
                                    @endif
                                    <flux:menu.separator />
                                    <flux:menu.item wire:click="delete({{ $user->id }})" wire:confirm="Bu kullanıcıyı tamamen silmek istediğinize emin misiniz? Bu işlem geri alınamaz." class="text-red-600">Sil</flux:menu.item>
                                </flux:menu>
                            </flux:dropdown>
                        @endif
                    </td>
                </tr>
                @empty
                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                    <td class="py-3 px-4" colspan="5" class="text-center text-zinc-500 py-8">Kullanıcı bulunamadı.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
</div>

        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </flux:card>
</div>
</div>
