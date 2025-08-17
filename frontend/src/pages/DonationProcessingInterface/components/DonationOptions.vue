
<template>
  <div class="bg-white border rounded-lg p-4 space-y-3">
    <h3 class="font-semibold">Options</h3>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" v-model="model.recurring" /> Make this monthly</label>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" v-model="model.anonymous" /> Donate anonymously</label>
    <label class="block text-sm">Message (optional)
      <textarea v-model="model.message" rows="3" class="mt-1 w-full border rounded px-3 py-2" placeholder="Say something nice"></textarea>
    </label>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
const props = defineProps<{ modelValue:{recurring:boolean, anonymous:boolean, message:string} }>()
const emit = defineEmits<{ (e:'update:modelValue', v:any): void }>()
const model = computed({ get:()=>props.modelValue, set:v=>emit('update:modelValue', v) })
</script>
