
<script lang="ts">
import { defineComponent, h } from 'vue'
export default defineComponent({
  name: 'ErrorBoundary',
  data: () => ({ error: null as any }),
  errorCaptured(err) {
    this.error = err
    return false
  },
  render() {
    if (this.error) {
      return h('div', { class: 'p-4 bg-red-50 border-red-200 border rounded' }, [
        h('div', { class: 'font-semibold mb-1' }, 'Something went wrong.'),
        h('div', { class: 'text-sm text-red-700' }, String(this.error)),
      ])
    }
    // @ts-ignore
    return this.$slots.default?.()
  }
})
</script>
