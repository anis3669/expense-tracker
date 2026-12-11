<script setup>
defineProps({ open: Boolean, title: String })
defineEmits(['close'])
</script>

<template>
  <Teleport to="body">
    <div v-if="open" class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.esc="$emit('close')">
      <div class="absolute inset-0 bg-slate-900/50" @click="$emit('close')"></div>
      <div class="relative w-full max-w-md rounded-xl bg-white p-6 shadow-xl" role="dialog" aria-modal="true">
        <div class="mb-4 flex items-center justify-between">
          <h2 class="text-lg font-semibold">{{ title }}</h2>
          <button class="text-slate-400 hover:text-slate-600" aria-label="Close" @click="$emit('close')">✕</button>
        </div>
        <slot />
      </div>
    </div>
  </Teleport>
</template>
