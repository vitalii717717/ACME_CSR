
<template>
  <aside class="bg-white border rounded-lg p-4 h-max sticky top-20">
    <h3 class="font-semibold mb-2">Progress</h3>
    <ol class="space-y-2">
      <li v-for="(s,i) in steps" :key="s.key" class="flex items-center gap-2">
        <span class="w-6 text-xs text-gray-500">#{{ i+1 }}</span>
        <span :class="badge(i)">{{ label(i) }}</span>
      </li>
    </ol>
    <div class="mt-4 h-2 bg-gray-100 rounded">
      <div class="h-2 bg-black rounded" :style="{ width: Math.min(100, ((completedSteps.length + (currentStep+1)) / totalSteps) * 100) + '%' }"></div>
    </div>
  </aside>
</template>

<script setup lang="ts">
const props = defineProps<{ currentStep:number, totalSteps:number, completedSteps:number[] }>()
const steps = [{key:'basic'},{key:'goals'},{key:'content'},{key:'review'}]
function label(i:number){ return ['Basic Info','Goals & Timeline','Content & Media','Review & Submit'][i] }
function badge(i:number){
  const status = props.completedSteps.includes(i) ? 'completed' : (i===props.currentStep ? 'current' : 'pending')
  return ['px-2 py-1 rounded text-xs',
    status==='completed' ? 'bg-green-100 text-green-800' :
    status==='current' ? 'bg-black text-white' : 'bg-gray-100 text-gray-600'
  ].join(' ')
}
</script>
