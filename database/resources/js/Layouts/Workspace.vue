<script setup>
import { computed, ref, onMounted, onUnmounted } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import WorkspaceIcon from '../Components/WorkspaceIcon.vue';

const page = usePage();
const customer = computed(() => page.props.auth?.role === 'customer');
const menu = computed(() => page.props.navigation ?? []);
const profile = computed(() => menu.value.find(item => item.key === 'profile'));
const navigating = ref(false), mobile = ref(false), navError = ref('');
const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
let offStart, offFinish, offHttp, offNetwork;
function onEscape(event) { if (event.key === 'Escape') mobile.value = false; }
onMounted(() => {
    offStart = router.on('start', () => { navigating.value = true; mobile.value = false; navError.value = ''; });
    offFinish = router.on('finish', () => { navigating.value = false; });
    offHttp = router.on('httpException', event => {
        event.preventDefault(); const status = event.detail.response?.status;
        navError.value = status === 403 ? 'Akses halaman ditolak.' : status === 404 ? 'Halaman tidak ditemukan.' : status === 429 ? 'Terlalu banyak permintaan. Coba lagi nanti.' : 'Halaman tidak dapat dimuat. Sesi mungkin berakhir; masuk kembali atau muat ulang.';
    });
    offNetwork = router.on('networkError', event => { event.preventDefault(); navError.value = 'Navigasi gagal. Periksa koneksi dan muat ulang.'; });
    document.addEventListener('keydown', onEscape);
});
onUnmounted(() => { offStart?.(); offFinish?.(); offHttp?.(); offNetwork?.(); document.removeEventListener('keydown', onEscape); });
</script>
<template>
    <div class="min-h-screen" :class="customer ? '' : 'md:flex'">
        <header v-if="customer" class="bg-navy text-white">
            <nav class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-3 px-5 py-4" aria-label="Menu pelanggan">
                <a href="/" class="flex items-center gap-2 text-xl font-bold"><WorkspaceIcon name="wrench" class="text-industrial w-7 h-7"/>ServiceHub</a>
                <div class="flex flex-wrap items-center gap-3 text-sm">
                    <template v-for="item in menu" :key="item.key">
                        <component :is="item.inertia ? Link : 'a'" :href="item.href" :data-nav-key="item.key" :class="item.active ? 'font-bold underline' : 'hover:underline'" :aria-current="item.active ? 'page' : undefined">{{ item.label }}</component>
                    </template>
                    <form action="/logout" method="post"><input type="hidden" name="_token" :value="csrf"><button class="inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold transition bg-royal text-white hover:bg-blue-700">Keluar</button></form>
                </div>
            </nav>
        </header>
        <template v-else>
            <aside id="workspace-sidebar" class="md:flex md:w-64 md:shrink-0 bg-navy text-white flex-col md:min-h-screen fixed md:sticky md:top-0 md:self-start inset-y-0 left-0 z-40 w-64 shadow-lg md:shadow-none max-h-screen" :class="mobile ? 'flex' : 'hidden'">
                <a href="/" class="flex items-center gap-2 p-6 text-xl font-bold"><WorkspaceIcon name="wrench" class="w-7 h-7 text-industrial"/>ServiceHub</a>
                <div class="px-4 pb-4 text-xs uppercase tracking-widest text-slate-400">Ruang kerja</div>
                <nav class="px-3 space-y-1 flex-1 overflow-y-auto min-h-0" aria-label="Menu internal">
                    <template v-for="item in menu" :key="item.key">
                        <component :is="item.inertia ? Link : 'a'" :href="item.href" :data-nav-key="item.key" class="nav-item" :class="{'nav-active':item.active}" :aria-current="item.active ? 'page' : undefined"><WorkspaceIcon :name="item.icon" class="shrink-0"/>{{ item.label }}</component>
                    </template>
                </nav>
                <div class="mt-auto border-t border-slate-700 p-4 shrink-0">
                    <p class="font-semibold truncate">{{ page.props.auth?.name }}</p>
                    <p class="text-xs text-slate-400">{{ page.props.auth?.roleLabel }}</p>
                    <form action="/logout" method="post" class="mt-3"><input type="hidden" name="_token" :value="csrf"><button class="nav-item w-full"><WorkspaceIcon name="logout"/> Keluar</button></form>
                </div>
            </aside>
            <button v-if="mobile" type="button" data-sidebar-overlay aria-label="Tutup menu" class="fixed inset-0 bg-slate-900/50 z-30 md:hidden" @click="mobile=false"></button>
        </template>
        <div class="flex-1 min-w-0">
            <header v-if="!customer" class="print:hidden bg-white border-b border-slate-200 px-4 md:px-8 py-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3"><button type="button" class="md:hidden p-2 rounded-lg border border-slate-200" aria-controls="workspace-sidebar" :aria-expanded="mobile" aria-label="Buka menu" @click="mobile=!mobile"><WorkspaceIcon name="menu"/></button><span class="text-sm font-medium text-slate-500">Ruang kerja / {{ page.props.workspaceTitle }}</span></div>
                <a v-if="profile" :href="profile.href" class="flex items-center gap-2 text-sm font-semibold text-slate-700"><span class="grid place-items-center bg-blue-50 text-royal rounded-full w-9 h-9"><WorkspaceIcon name="user"/></span><span class="hidden sm:inline">{{ page.props.auth?.name }}</span></a>
                <span v-else class="text-sm font-semibold text-slate-700">{{ page.props.auth?.name }}</span>
            </header>
            <div v-if="navigating" role="status" class="bg-blue-50 text-blue-800 px-4 py-2 text-sm">Memuat halaman…</div>
            <main :class="customer ? 'max-w-6xl mx-auto px-5 py-8' : 'p-4 md:p-8 max-w-7xl mx-auto'"><div v-if="navError" role="alert" class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-red-800 text-sm">{{ navError }} <a href="/login" class="underline ml-2">Masuk kembali</a></div><slot/></main>
        </div>
    </div>
</template>
