
<template>
  <aside class="bg-card border rounded-lg p-4 h-max sticky top-20">
    <h3 class="font-semibold mb-2 text-foreground">Summary</h3>
    <div class="text-sm text-muted-foreground">Amount: <strong class="text-foreground">{{ formatCurrency(amount) }}</strong></div>
    <div class="text-sm text-muted-foreground">Recurring: <strong class="text-foreground">{{ options.recurring ? 'Yes' : 'No' }}</strong></div>
    <div class="text-sm text-muted-foreground">Anonymous: <strong class="text-foreground">{{ options.anonymous ? 'Yes' : 'No' }}</strong></div>
    <div class="text-sm text-muted-foreground">Payment: <strong class="text-foreground">{{ paymentLabel }}</strong></div>

    <div class="my-3 border-t border-border"></div>

    <div class="text-sm">
      <div class="flex justify-between"><span>Processing fee (2.9% + $0.30)</span><span>{{ formatCurrency(fee) }}</span></div>
      <div class="flex justify-between"><span>Company match</span><span>+ {{ formatCurrency(match) }}</span></div>
      <div class="flex justify-between font-medium"><span>Total impact</span><span>{{ formatCurrency(totalImpact) }}</span></div>
    </div>

    <button class="w-full mt-3 px-3 py-2 rounded bg-foreground text-background" @click="$emit('confirm')">Confirm Donation</button>
  </aside>
</template>

<script setup lang="ts">
import { computed } from 'vue'
const props = defineProps<{ campaign:any, amount:number, options:any, payment:any }>()

const fee = computed(() => Math.max(0, props.amount * 0.029 + 0.3))
const match = computed(() => Math.round((props.campaign?.matchPercentage ?? 0) * 0.01 * props.amount))
const totalImpact = computed(() => Math.max(0, props.amount - fee.value) + match.value)

const paymentLabel = computed(() => {
  switch(props.payment?.method){
    case 'card': return `${props.payment?.brand} •••• ${props.payment?.last4}`
    case 'bank_account': return `Bank •••• 6789`
    case 'payroll': return `Payroll Deduction - Monthly`
    default: return 'Unknown method'
  }
})
function formatCurrency(v:number){ return `$${v.toFixed(2)}` }
</script>
