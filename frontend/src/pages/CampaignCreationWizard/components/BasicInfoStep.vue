
<template>
  <div class="bg-white border rounded-lg p-4 space-y-3">
    <h3 class="font-semibold">Basic Information</h3>
    <label class="block text-sm">Title
      <input v-model="model.title" class="mt-1 w-full border rounded px-3 py-2" placeholder="Campaign title" />
    </label>
    <div class="grid gap-3 sm:grid-cols-2">
      <label class="block text-sm">Category
        <select v-model="model.category" class="mt-1 w-full border rounded px-2 py-2">
          <option>Education</option><option>Environment</option><option>Health</option>
        </select>
      </label>
      <label class="block text-sm">Department
        <select v-model="model.department" class="mt-1 w-full border rounded px-2 py-2">
          <option>Engineering</option><option>Sustainability</option><option>HR</option>
        </select>
      </label>
    </div>
    <label class="block text-sm">Goal (USD)
      <input type="number" v-model.number="model.goal" class="mt-1 w-full border rounded px-3 py-2" />
    </label>
    <label class="block text-sm">Deadline
      <input type="date" v-model="model.deadline" class="mt-1 w-full border rounded px-3 py-2" />
    </label>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
const props = defineProps<{ modelValue:any }>()
const emit = defineEmits<{ (e:'update:modelValue', v:any): void }>()
const model = computed({ get:()=>props.modelValue, set:v=>emit('update:modelValue', v) })
</script>
