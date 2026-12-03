<script setup>
defineProps({name:{type:String,required:true}});
</script>
<template>
  <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <g v-if="name === 'wrench'"><path d="M14.7 6.3a5 5 0 0 0-6.4 6.4L3 18l3 3 5.3-5.3a5 5 0 0 0 6.4-6.4L15 12l-3-3z"/></g>
    <g v-else-if="name === 'dashboard'"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></g>
    <g v-else-if="name === 'users'"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/><circle cx="9" cy="7" r="4"/></g>
    <g v-else-if="name === 'user'"><circle cx="12" cy="8" r="4"/><path d="M4 21v-2a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v2"/></g>
    <g v-else-if="name === 'logout'"><path d="M10 17l5-5-5-5m5 5H3m12-9h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/></g>
    <g v-else-if="name === 'menu'"><path d="M4 6h16M4 12h16M4 18h16"/></g>
    <g v-else-if="name === 'layers'"><path d="m12 3 9 5-9 5-9-5 9-5zm-9 9 9 5 9-5M3 16l9 5 9-5"/></g>
    <g v-else-if="name === 'device'"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8m-4-4v4"/></g>
    <g v-else-if="name === 'inbox'"><path d="M22 13h-6l-2 3h-4l-2-3H2l3-8h14zM2 13v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6"/></g>
    <g v-else><circle cx="12" cy="12" r="8"/><path d="M12 8v4l2 2"/></g>
  </svg>
</template>
