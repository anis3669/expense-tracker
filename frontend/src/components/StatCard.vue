<script setup>
defineProps({ label: String, value: String, tone: { type: String, default: 'slate' } })
const tones = { slate: 'text-slate-900', green: 'text-emerald-600', red: 'text-rose-600', indigo: 'text-indigo-600' }
</script>

<template>
  <div class="card">
    <p class="text-sm text-slate-500">{{ label }}</p>
    <p class="mt-1 text-2xl font-semibold" :class="tones[tone]">{{ value }}</p>
  </div>
</template>
