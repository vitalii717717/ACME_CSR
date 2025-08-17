
<template>
  <div class="bg-white border rounded-lg">
    <div class="p-4 border-b">
      <h3 class="font-semibold">Financial Controls</h3>
    </div>
    <div class="p-4 space-y-4">
      <div class="grid gap-3 md:grid-cols-3">
        <Metric label="Total Donations (30d)" value="$128,450" />
        <Metric label="Refunds (30d)" value="$1,240" />
        <Metric label="Chargebacks (30d)" value="$320" />
      </div>
      <div class="flex flex-wrap gap-2">
        <button class="px-3 py-2 border rounded">Export CSV</button>
        <button class="px-3 py-2 border rounded">Review Refunds</button>
        <button class="px-3 py-2 border rounded">Configure Matching</button>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent } from 'vue'
export default {
  components: {
    Metric: defineComponent({
      props: { label:String, value:String },
      template:`<div class='border rounded p-3'><div class='text-xs text-gray-500 mb-1'>{{label}}</div><div class='text-lg font-semibold'>{{value}}</div></div>`
    })
  }
}
</script>
