
<template>
  <div class="bg-white border rounded-lg p-4 space-y-2">
    <h3 class="font-semibold">Payment Method</h3>
    <div class="grid gap-2">
      <label class="flex items-center gap-2 text-sm">
        <input type="radio" value="card" v-model="model.method" /> Card ({{ model.brand }} •••• {{ model.last4 }})
      </label>
      <label class="flex items-center gap-2 text-sm">
        <input type="radio" value="bank_account" v-model="model.method" /> Bank Account •••• 6789
      </label>
      <label class="flex items-center gap-2 text-sm">
        <input type="radio" value="payroll" v-model="model.method" /> Payroll Deduction - Monthly
      </label>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
const props = defineProps<{ modelValue:any }>()
const emit = defineEmits<{ (e:'update:modelValue', v:any): void }>()
const model = computed({ get:()=>props.modelValue, set:v=>emit('update:modelValue', v) })
</script>
