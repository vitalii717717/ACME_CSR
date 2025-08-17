
<template>
  <div v-if="open" class="fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-black/30" @click="$emit('close')"></div>
    <div class="relative bg-white text-gray-900 border border-gray-200 rounded-2xl shadow-xl w-[90vw] max-w-md p-4">
      <div class="font-semibold text-lg mb-2">{{ title }}</div>
      <div class="text-sm mb-4"><slot /></div>
      <div class="flex justify-end gap-2">
        <button class="px-3 py-2 border border-gray-300 rounded text-gray-700 hover:bg-gray-50" @click="$emit('close')">Cancel</button>
        <button class="px-3 py-2 rounded bg-blue-600 text-white hover:bg-blue-700" @click="$emit('confirm')">{{ confirmText }}</button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
withDefaults(defineProps<{ open:boolean, title:string, confirmText?:string }>(), { confirmText: 'Confirm' })
defineEmits<{ (e:'close'):void, (e:'confirm'):void }>()
</script>
