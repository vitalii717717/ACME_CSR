
import { defineStore } from 'pinia'

export type Donation = { id:string, campaignId:string, amount:number, method:'card'|'bank_account'|'payroll', createdAt:string }

export const useDonationsStore = defineStore('donations', {
  state: () => ({
    history: [
      { id:'d1', campaignId:'1', amount:50, method:'card', createdAt:'2025-08-01' },
      { id:'d2', campaignId:'2', amount:100, method:'bank_account', createdAt:'2025-08-05' },
    ] as Donation[]
  }),
  getters: {
    total30d: (s) => s.history.reduce((a,d)=>a+d.amount,0)
  },
  actions: {
    add(d: Donation){ this.history.unshift(d) }
  }
})
