
<template>
  <div class="bg-white border rounded-lg p-4 space-y-3">
    <h3 class="font-semibold">Review & Submit</h3>
    <ul class="text-sm space-y-1">
      <li><strong>Title:</strong> {{ model.title || '-' }}</li>
      <li><strong>Category:</strong> {{ model.category }}</li>
      <li><strong>Department:</strong> {{ model.department }}</li>
      <li><strong>Goal:</strong> {{ model.goal }}</li>
      <li><strong>Deadline:</strong> {{ model.deadline || '-' }}</li>
      <li><strong>Summary:</strong> {{ model.summary || '-' }}</li>
      <li><strong>Description:</strong> {{ model.description || '-' }}</li>
      <li><strong>Media:</strong> {{ model.media.length }} item(s)</li>
    </ul>
    <div class="p-3 border rounded bg-gray-50 text-xs text-gray-600">
      Once submitted, campaign details may require approval to change. Donations are final per company policy.
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
const props = defineProps<{ modelValue:any }>()
const emit = defineEmits<{ (e:'update:modelValue', v:any): void }>()
const model = computed({ get:()=>props.modelValue, set:v=>emit('update:modelValue', v) })
</script>
