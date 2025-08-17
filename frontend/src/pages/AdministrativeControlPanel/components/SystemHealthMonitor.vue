
<template>
  <div class="bg-white border rounded-lg">
    <div class="p-4 border-b"><h3 class="font-semibold">System Health</h3></div>
    <div class="p-4 space-y-3">
      <div class="grid gap-3 md:grid-cols-2">
        <HealthCard label="API Status" status="Operational" />
        <HealthCard label="DB Replication" status="Degraded" />
        <HealthCard label="Background Jobs" status="Operational" />
        <HealthCard label="Email Delivery" status="Operational" />
      </div>
      <div class="flex flex-wrap gap-2">
        <button class="px-3 py-2 border rounded">Refresh</button>
        <button class="px-3 py-2 border rounded">View All Alerts</button>
        <RouterLink class="px-3 py-2 border rounded" to="/campaign-management-dashboard">Go to Reports</RouterLink>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent } from 'vue'
export default {
  components: {
    HealthCard: defineComponent({
      props: { label:String, status:String },
      template:`<div class='border rounded p-3'><div class='text-xs text-gray-500 mb-1'>{{label}}</div><div class='font-medium' :class="status==='Operational' ? 'text-green-600' : 'text-yellow-700'">{{ status }}</div></div>`
    })
  }
}
</script>
