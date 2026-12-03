<header class="print:hidden bg-white/95 backdrop-blur border-b border-slate-200/90 shadow-[0_1px_2px_rgba(15,23,42,0.04)] px-4 md:px-8 py-3.5 flex items-center justify-between gap-4 sticky top-0 z-20">
    <div class="flex items-center gap-3">
        <button type="button" class="md:hidden p-2 rounded-lg border border-slate-200 text-[#1E293B] hover:bg-slate-100" data-sidebar-toggle aria-controls="workspace-sidebar" aria-expanded="false" aria-label="Buka menu">
            <x-icon name="menu"/>
        </button>
        <div class="text-sm text-slate-400">
            <span>ServiceHub</span>
            <span class="mx-1.5 text-slate-300">/</span>
            <span class="font-semibold text-[#1E293B]">@yield('title', 'Dashboard')</span>
        </div>
    </div>
    <a class="flex items-center gap-2.5 rounded-full border border-slate-200/80 bg-[#F8FAFC] px-3 py-1.5 text-sm font-semibold text-[#1E293B] hover:border-blue-300 hover:bg-blue-50/50 transition" href="{{ route('profile.edit') }}">
        <span class="grid place-items-center bg-[#2563EB] text-white rounded-full w-7 h-7">
            <x-icon name="user" class="w-4 h-4"/>
        </span>
        <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
    </a>
</header>