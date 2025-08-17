
<template>
  <div class="bg-white border rounded-lg p-4 flex items-center gap-3">
    <label class="text-sm text-gray-600">Select Campaign</label>
    <select v-model="model" class="border rounded px-2 py-1">
      <option v-for="c in campaigns" :key="c.id" :value="c.id">{{ c.title }}</option>
    </select>
    <span v-if="active?.status!=='active'" class="ml-auto text-xs px-2 py-1 rounded bg-yellow-100 text-yellow-800 capitalize">{{ active?.status }}</span>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
const props = defineProps<{ campaigns:any[], modelValue:string }>()
const emit = defineEmits<{ (e:'update:modelValue', v:string): void }>()
const model = computed({ get:()=>props.modelValue, set:v=>emit('update:modelValue', v) })
const active = computed(() => props.campaigns.find(c => c.id===props.modelValue))
</script>
