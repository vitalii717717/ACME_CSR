
<template>
  <div class="bg-white border rounded-lg">
    <div class="p-4 border-b"><h3 class="font-semibold">System Configuration</h3></div>
    <div class="p-4 space-y-3">
      <label class="flex items-center justify-between text-sm">
        Enable Maintenance Mode
        <input type="checkbox" v-model="maintenance" />
      </label>
      <label class="block text-sm">Default Matching %
        <input type="number" v-model.number="match" min="0" max="100" class="mt-1 border rounded px-3 py-2 w-32" />
      </label>
      <div class="flex gap-2">
        <button class="px-3 py-2 border rounded" @click="save">Save</button>
        <button class="px-3 py-2 border rounded" @click="reset">Reset</button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
const maintenance = ref(false)
const match = ref(50)
function save(){ alert('Settings saved (demo)') }
function reset(){ maintenance.value=false; match.value=50 }
</script>
