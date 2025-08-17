
<template>
  <div class="bg-white border rounded-lg p-4 sticky top-20 h-max">
    <h3 class="font-semibold mb-3">Filters</h3>
    <label class="block mb-2 text-sm">Category
      <select v-model="local.category" class="mt-1 w-full border rounded px-2 py-1">
        <option :value="null">Any</option>
        <option>Education</option>
        <option>Environment</option>
        <option>Health</option>
      </select>
    </label>
    <label class="block mb-4 text-sm">Department
      <select v-model="local.department" class="mt-1 w-full border rounded px-2 py-1">
        <option :value="null">Any</option>
        <option>Engineering</option>
        <option>HR</option>
        <option>Marketing</option>
        <option>Sustainability</option>
        <option>Testing</option>
      </select>
    </label>

    <!-- Quick Filter Section -->
    <div class="border-t pt-4">
      <h4 class="font-semibold mb-3 text-sm">Quick Filter</h4>
      <div class="space-y-2">
        <label class="flex items-center text-sm cursor-pointer">
          <input 
            type="radio" 
            name="quickFilter" 
            value="none" 
            v-model="local.quickFilter"
            class="mr-2"
          />
          <span>All Campaigns</span>
        </label>
        <label class="flex items-center text-sm cursor-pointer">
          <input 
            type="radio" 
            name="quickFilter" 
            value="ending-soon" 
            v-model="local.quickFilter"
            class="mr-2"
          />
          <span>Ending Soon</span>
        </label>
        <label class="flex items-center text-sm cursor-pointer">
          <input 
            type="radio" 
            name="quickFilter" 
            value="highly-raised" 
            v-model="local.quickFilter"
            class="mr-2"
          />
          <span>Highly Raised</span>
        </label>
        <label class="flex items-center text-sm cursor-pointer">
          <input 
            type="radio" 
            name="quickFilter" 
            value="recently-created" 
            v-model="local.quickFilter"
            class="mr-2"
          />
          <span>Recently Created</span>
        </label>
        <label class="flex items-center text-sm cursor-pointer">
          <input 
            type="radio" 
            name="quickFilter" 
            value="high-goal" 
            v-model="local.quickFilter"
            class="mr-2"
          />
          <span>High Goal Amount</span>
        </label>
        <label class="flex items-center text-sm cursor-pointer">
          <input 
            type="radio" 
            name="quickFilter" 
            value="most-contributors" 
            v-model="local.quickFilter"
            class="mr-2"
          />
          <span>Most Contributors</span>
        </label>
      </div>
    </div>

  </div>
</template>

<script setup lang="ts">
import { reactive, watch } from 'vue'

const props = defineProps<{ filters: any }>()
const emit = defineEmits<{ update: [filters: any] }>()

const local = reactive({ 
  category: props.filters?.category ?? null, 
  department: props.filters?.department ?? null,
  quickFilter: props.filters?.quickFilter ?? 'none'
})

// Watch for prop changes from parent
watch(() => props.filters, (v) => Object.assign(local, v ?? {}))

// Watch for local changes and emit immediately
watch(() => local.category, () => {
  emit('update', { ...local })
})

watch(() => local.department, () => {
  emit('update', { ...local })
})

watch(() => local.quickFilter, () => {
  emit('update', { ...local })
})
</script>
