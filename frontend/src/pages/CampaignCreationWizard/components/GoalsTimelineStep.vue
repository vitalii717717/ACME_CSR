
<template>
  <div class="bg-white border rounded-lg p-4 space-y-3">
    <h3 class="font-semibold">Goals & Timeline</h3>
    <label class="block text-sm">Summary
      <textarea v-model="model.summary" rows="3" class="mt-1 w-full border rounded px-3 py-2" placeholder="Short summary"></textarea>
    </label>
    <label class="block text-sm">Description
      <textarea v-model="model.description" rows="6" class="mt-1 w-full border rounded px-3 py-2" placeholder="Full description"></textarea>
    </label>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
const props = defineProps<{ modelValue:any }>()
const emit = defineEmits<{ (e:'update:modelValue', v:any): void }>()
const model = computed({ get:()=>props.modelValue, set:v=>emit('update:modelValue', v) })
</script>
