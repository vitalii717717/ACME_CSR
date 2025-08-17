
<template>
  <div class="bg-card border rounded-lg p-4">
    <h3 class="font-semibold mb-3 text-foreground">Analytics</h3>
    <div class="grid gap-6 md:grid-cols-2">
      <div>
        <div class="text-sm text-muted-foreground mb-1">Funding Over Time</div>
        <VChart class="h-64" :option="lineOption" autoresize />
      </div>
      <div>
        <div class="text-sm text-muted-foreground mb-1">Donor Segments</div>
        <VChart class="h-64" :option="pieOption" autoresize />
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { use } from 'echarts/core'
import { CanvasRenderer } from 'echarts/renderers'
import { LineChart, PieChart } from 'echarts/charts'
import { GridComponent, TooltipComponent, LegendComponent, TitleComponent } from 'echarts/components'
import VChart from 'vue-echarts'

use([CanvasRenderer, LineChart, PieChart, GridComponent, TooltipComponent, LegendComponent, TitleComponent])

const props = defineProps<{ campaign:any }>()

const lineOption = computed(() => ({
  tooltip: { trigger: 'axis' },
  xAxis: { type: 'category', data: ['Jan','Feb','Mar','Apr','May','Jun','Jul'] },
  yAxis: { type: 'value' },
  series: [{ type: 'line', smooth: true, data: [2,5,3,6,8,10,12] }]
}))

const pieOption = computed(() => ({
  tooltip: { trigger: 'item' },
  legend: { top: 'bottom' },
  series: [{
    type: 'pie',
    radius: '60%',
    data: [
      { value: 40, name: 'Employees' },
      { value: 25, name: 'Matching' },
      { value: 20, name: 'External' },
      { value: 15, name: 'Other' },
    ]
  }]
}))
</script>

<style scoped>
.h-64 { height: 16rem; }
</style>
