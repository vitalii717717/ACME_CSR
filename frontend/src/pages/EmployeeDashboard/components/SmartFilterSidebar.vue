
<template>
  <div class="bg-white border rounded-lg p-4">
    <h3 class="font-semibold mb-3">Smart Filters</h3>
    <label class="block mb-2 text-sm">Category
      <select v-model="local.category" class="mt-1 w-full border rounded px-2 py-1">
        <option :value="null">Any</option>
        <option>Education</option>
        <option>Environment</option>
        <option>Health</option>
      </select>
    </label>
    <label class="block mb-2 text-sm">Department
      <select v-model="local.department" class="mt-1 w-full border rounded px-2 py-1">
        <option :value="null">Any</option>
        <option>Engineering</option>
        <option>Marketing</option>
        <option>Sales</option>
      </select>
    </label>
    <label class="block mb-3 text-sm">Min Match %
      <input type="number" v-model.number="local.minMatch" class="mt-1 w-full border rounded px-2 py-1" min="0" max="100"/>
    </label>
    <Button block @click="$emit('apply', { ...local })">Apply Filters</Button>
  </div>
</template>

<script setup lang="ts">
import { reactive, watch } from 'vue'
import Button from '@/components/ui/Button.vue'
const props = defineProps<{ filters: any }>()
const local = reactive({ category: props.filters?.category ?? null, department: props.filters?.department ?? null, minMatch: props.filters?.minMatch ?? null })
watch(() => props.filters, (v) => Object.assign(local, v ?? {}))
</script>
