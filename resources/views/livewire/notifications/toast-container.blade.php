<div x-data="{ open: false, toasts: [] }"
     @show-toast.window="
         const id = Date.now();
         toasts.push({ id, message: $event.detail.message, type: $event.detail.type ?? 'success' });
         setTimeout(() => toasts = toasts.filter(t => t.id !== id), 4000);
     ">

    {{-- Cloche --}}
    <div class="relative">
        <button @click="open = !open" class="btn btn-ghost btn-sm relative">
            <span>🔔</span>
            @if($unreadCount > 0)
                <span class="absolute -top-1 -right-1 w-4 h-4 bg-rose-500 rounded-full text-xs flex items-center justify-center text-white font-bold leading-none">
                    {{ min($unreadCount, 9) }}
                </span>
            @endif
        </button>

        <div x-show="open"
             x-transition
             @click.away="open = false"
             class="absolute right-0 top-10 w-80 bg-zinc-900 border border-zinc-800 rounded-xl shadow-2xl z-50 overflow-hidden">

            <div class="flex items-center justify-between px-4 py-3 border-b border-zinc-800">
                <span class="text-sm font-medium text-zinc-200">Notifications</span>
                @if($unreadCount > 0)
                    <button wire:click="markAllRead" class="text-xs text-indigo-400 hover:text-indigo-300">Tout lire</button>
                @endif
            </div>

            <div class="max-h-72 overflow-y-auto">
                @forelse($notifications as $notif)
                    <div class="flex items-start gap-3 px-4 py-3 border-b border-zinc-800 last:border-0 {{ $notif->read_at ? 'opacity-50' : '' }}">
                        <span class="text-lg mt-0.5">🔔</span>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-medium text-zinc-200">{{ $notif->data['title'] ?? 'Notification' }}</p>
                            <p class="text-xs text-zinc-500 mt-0.5">{{ $notif->data['message'] ?? '' }}</p>
                            <p class="text-xs text-zinc-700 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <div class="px-4 py-8 text-center text-zinc-600 text-sm">Aucune notification</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Toasts --}}
    <div class="fixed bottom-4 right-4 z-50 space-y-2 pointer-events-none">
        <template x-for="toast in toasts" :key="toast.id">
            <div x-show="true"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-end="opacity-0"
                 :class="{
                     'bg-emerald-950 border-emerald-700 text-emerald-300': toast.type === 'success',
                     'bg-rose-950 border-rose-700 text-rose-300': toast.type === 'error',
                     'bg-amber-950 border-amber-700 text-amber-300': toast.type === 'warning',
                 }"
                 class="pointer-events-auto px-4 py-3 rounded-xl border text-sm font-medium shadow-lg max-w-xs">
                <span x-text="toast.message"></span>
            </div>
        </template>
    </div>
</div>