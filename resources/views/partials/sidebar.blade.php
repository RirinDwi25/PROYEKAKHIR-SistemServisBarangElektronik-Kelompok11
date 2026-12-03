@php
    $userName = auth()->user()->name ?? 'User';
    $initials = collect(explode(' ', trim($userName)))->filter()->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
@endphp
<aside id="workspace-sidebar" class="hidden md:flex md:w-64 md:shrink-0 bg-gradient-to-b from-[#090E1A] via-[#0F172A] to-[#162036] border-r border-slate-800/80 text-white flex-col md:min-h-screen fixed md:sticky md:top-0 md:self-start inset-y-0 left-0 z-40 w-64 shadow-xl md:shadow-none max-h-screen">
    <div class="px-6 py-5 border-b border-white/10">
        <a href="{{ route('public.home') }}" class="flex items-center gap-3 text-xl font-extrabold tracking-tight text-white">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-[#2563EB] to-[#4F46E5] text-white shadow-md shadow-blue-600/30">
                <x-icon name="wrench" class="w-5 h-5"/>
            </span>
            <span>Service<span class="text-blue-400">Hub</span></span>
        </a>
        <p class="mt-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">{{ \App\Support\WorkspaceNavigation::roleLabel(auth()->user()) }}</p>
    </div>

    <nav class="px-3 py-4 space-y-1.5 flex-1 overflow-y-auto min-h-0" aria-label="Menu internal">
        @foreach(\App\Support\WorkspaceNavigation::forUser(auth()->user(), request()) as $item)
            <a href="{{ $item['href'] }}" data-nav-key="{{ $item['key'] }}" class="nav-item {{ $item['active'] ? 'nav-active' : '' }}" @if($item['active']) aria-current="page" @endif>
                <x-icon :name="$item['icon']" class="shrink-0"/>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="mt-auto border-t border-white/10 bg-black/20 p-4 shrink-0">
        <div class="flex items-center gap-3 px-1.5 mb-3">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-xs font-extrabold text-white ring-2 ring-white/15">
                {{ $initials }}
            </span>
            <div class="min-w-0">
                <p class="font-semibold text-sm text-white truncate">{{ $userName }}</p>
                <p class="text-xs text-blue-300/80 truncate">{{ \App\Support\WorkspaceNavigation::roleLabel(auth()->user()) }}</p>
            </div>
        </div>
        <x-form :action="route('logout')">
            <button class="nav-item w-full text-slate-300 hover:bg-red-500/15 hover:text-red-300">
                <x-icon name="logout"/>
                <span>Keluar</span>
            </button>
        </x-form>
    </div>
</aside>