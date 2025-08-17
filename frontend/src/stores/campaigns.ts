
import { defineStore } from 'pinia'

export type Campaign = {
  id: string
  title: string
  category: string
  department: string
  image: string
  raised: number
  goal: number
  match: number
  daysLeft: number
  createdAt?: string
}

export const useCampaignsStore = defineStore('campaigns', {
  state: () => ({
    loading: false as boolean,
    error: '' as string,
    campaigns: [
      { id:'1', title:'Education for Underprivileged Children', category:'Education', department:'Engineering', image:'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=800&h=400&fit=crop', raised:12000, goal:30000, match:50, daysLeft:20, createdAt:'2025-07-20' },
      { id:'2', title:'Urban Greening Initiative', category:'Environment', department:'Sustainability', image:'https://images.unsplash.com/photo-1482192596544-9eb780fc7f66?w=800&h=400&fit=crop', raised:22000, goal:50000, match:30, daysLeft:12, createdAt:'2025-07-28' },
      { id:'3', title:'Health Screening Camps', category:'Health', department:'HR', image:'https://images.unsplash.com/photo-1516726817505-f5ed825624d8?w=800&h=400&fit=crop', raised:5400, goal:20000, match:60, daysLeft:35, createdAt:'2025-08-02' },
    ] as Campaign[]
  }),
  getters: {
    byId: (s) => (id: string) => s.campaigns.find(c => c.id === id),
    categories: (s) => Array.from(new Set(s.campaigns.map(c => c.category)))
  },
  actions: {
    async load(){
      this.loading = true; this.error = ''
      try {
        const { fetchCampaigns } = await import('@/services/mockApi')
        this.campaigns = await fetchCampaigns()
      } catch (e:any) { this.error = e?.message || 'Failed to load' }
      finally { this.loading = false }
    },
    addCampaign(c: Campaign){ this.campaigns.push(c) },
    updateProgress(id:string, raised:number){ const c = this.campaigns.find(x=>x.id===id); if(c) c.raised = raised }
  }
})
