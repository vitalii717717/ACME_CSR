
<template>
  <div class="bg-white border rounded-lg p-4">
    <h3 class="font-semibold mb-2">Choose amount</h3>
    <div class="flex flex-wrap gap-2 mb-2">
      <button v-for="v in suggested" :key="v" class="px-3 py-2 border rounded" @click="model=v">
        {{ formatCurrency(v) }}
      </button>
    </div>
    <div class="flex items-center gap-2">
      <span class="text-sm text-gray-600">$</span>
      <input type="number" v-model.number="model" class="border rounded px-3 py-2 w-40" min="1" />
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
const props = defineProps<{ modelValue:number, suggested:number[] }>()
const emit = defineEmits<{ (e:'update:modelValue', v:number): void }>()
const model = computed({ get:()=>props.modelValue, set:v=>emit('update:modelValue', v) })
function formatCurrency(v:number){ return `$${v.toLocaleString()}` }
</script>
