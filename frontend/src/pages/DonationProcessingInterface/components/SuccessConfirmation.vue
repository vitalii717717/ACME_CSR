
<template>
  <div class="bg-green-50 border border-green-300 rounded-lg p-4">
    <h3 class="font-semibold text-green-800 mb-1">Thank you!</h3>
    <p class="text-sm text-green-700">
      Your donation of {{ formatCurrency(amount) }} to <strong>{{ campaign.title }}</strong> was successful.
      A confirmation email with a tax receipt has been sent.
    </p>
  </div>
</template>

<script setup lang="ts">
const props = defineProps<{ campaign:any, amount:number, options:any }>()
function formatCurrency(v:number){ return `$${v.toLocaleString()}` }
</script>
