
<template>
  <input
    class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-black"
    :value="modelValue"
    @input="$emit('update:modelValue', ($event.target as HTMLInputElement).value)"
    v-bind="$attrs"
  />
</template>

<script setup lang="ts">
defineProps<{ modelValue: string | number | undefined }>()
defineEmits<{ (e:'update:modelValue', v: string): void }>()
</script>
