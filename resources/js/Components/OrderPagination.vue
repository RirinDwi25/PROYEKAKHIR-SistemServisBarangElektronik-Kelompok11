<script setup>
import { Link } from '@inertiajs/vue3';
defineProps({meta:Object,filters:Object,landing:String,busy:Boolean});
</script>
<template><div v-if="meta" class="flex flex-wrap justify-between items-center gap-3 text-sm text-slate-600"><span>Halaman {{ meta.current_page }} / {{ meta.last_page }} · {{ meta.total }} transaksi</span><div class="flex gap-2"><Link v-if="meta.current_page>1&&!busy" :href="landing" :data="{...filters,page:Math.min(meta.last_page,meta.current_page-1)}" preserve-scroll class="border rounded-lg px-3 py-2 bg-white">Sebelumnya</Link><Link v-if="meta.current_page<meta.last_page&&!busy" :href="landing" :data="{...filters,page:meta.current_page+1}" preserve-scroll class="border rounded-lg px-3 py-2 bg-white">Berikutnya</Link></div></div></template>
