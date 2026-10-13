@props([
    'title' => session('notification.title', __('Success')), 
    'message' => session('notification.message', __('This operation was carried out successfully.')), 
    'status' => session('notification.status', true),
    'url' => session('notification.url', null),
    'urlTitle' => session('notification.urlTitle', null),
])

<div
    x-data='{
        shown: false, 
        timeout: null, 
        title: @json($title ?? __('Success')), 
        message: @json($message ?? __('This operation was carried out successfully.')), 
        status: @json($status ?? true),
        url: @json($url ?? null),
        urlTitle: @json($urlTitle ?? null),
    }'
    x-init="    
        document.addEventListener('notification', event => {
            clearTimeout(timeout); 
            timeout = setTimeout(() => { shown = false }, 4000);
            title = event.detail.title ?? '{{ __('Success') }}';
            message = event.detail.message ?? '{{ __('This operation was carried out successfully.') }}';
            status = event.detail.status ?? true;
            url = event.detail.url ?? false;
            urlTitle = event.detail.urlTitle ?? false;
            shown = true;
        });
    "
    aria-live="assertive" class="fixed inset-0 flex items-end sm:items-start z-50 px-4 py-6 pointer-events-none sm:p-6">
    <div class="w-full flex flex-col items-center space-y-4 sm:items-end">
        <div x-show="shown" x-transition:enter="transform ease-out duration-300 transition" x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2" x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="max-w-sm w-full bg-white shadow-lg rounded-lg pointer-events-auto ring-1 ring-black ring-opacity-5 overflow-hidden" @mouseleave="timeout = setTimeout(() => { shown = false }, 500)" @mouseenter="$nextTick(() => { clearTimeout(timeout) })" style="display: none;">
            <div class="p-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <flux:icon.check-circle x-show="status" class="h-6 w-6 text-corp-blue-light" />
                        <flux:icon.x-mark x-show="!status" class="h-6 w-6 text-corp-red" />
                    </div>
                    <div class="ml-3 w-0 flex-1 pt-0.5">
                        <p class="text-sm font-medium  text-corp-blue-light" x-text="title"></p>
                        <p class="mt-1 text-sm text-black" x-text="message"></p>
                        <template x-if="url">
                            <div class="mt-3 flex space-x-7">
                                <a :href="url" class="rounded-md bg-white text-sm font-medium text-corp-blue-light hover:text-corp-blue-light focus:outline-none focus:ring-2 focus:ring-corp-blue-light focus:ring-offset-2" x-show="url">
                                    <span x-text="urlTitle"></span>
                                </a>
                            </div>
                        </template>
                    </div>
                    <div class="ml-4 flex-shrink-0 flex">
                        <button @click="shown = false" type="button" class="bg-white rounded-md inline-flex text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-corp-blue-light">
                            <span class="sr-only">{{ __('Close') }}</span>
                            <x-heroicon-s-x-mark class="h-5 w-5"/>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
