<aside id="workspace-sidebar" class="hidden md:flex md:w-64 md:shrink-0 bg-navy text-white flex-col md:min-h-screen fixed md:sticky md:top-0 md:self-start inset-y-0 left-0 z-40 w-64 shadow-lg md:shadow-none max-h-screen">
    <a href="{{ route('public.home') }}" class="flex items-center gap-2 p-6 text-xl font-bold"><x-icon name="wrench" class="w-7 h-7 text-industrial"/>ServiceHub</a>
    <div class="px-4 pb-4 text-xs uppercase tracking-widest text-slate-400">Ruang kerja</div>
    <nav class="px-3 space-y-1 flex-1 overflow-y-auto min-h-0" aria-label="Menu internal">
        @foreach(\App\Support\WorkspaceNavigation::forUser(auth()->user(), request()) as $item)
            <a href="{{ $item['href'] }}" data-nav-key="{{ $item['key'] }}" class="nav-item {{ $item['active'] ? 'nav-active' : '' }}" @if($item['active']) aria-current="page" @endif><x-icon :name="$item['icon']" class="shrink-0"/>{{ $item['label'] }}</a>
        @endforeach
    </nav>
    <div class="mt-auto border-t border-slate-700 p-4 shrink-0">
        <p class="font-semibold truncate">{{ auth()->user()->name }}</p>
        <p class="text-xs text-slate-400">{{ \App\Support\WorkspaceNavigation::roleLabel(auth()->user()) }}</p>
        <x-form :action="route('logout')" class="mt-3"><button class="nav-item w-full"><x-icon name="logout"/> Keluar</button></x-form>
    </div>
</aside>
