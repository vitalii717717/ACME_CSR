
import { defineStore } from 'pinia'

export type User = { id:number, name:string, email:string, department:string, role:'Admin'|'Manager'|'Employee', status:'Active'|'Suspended' }

export const useUsersStore = defineStore('users', {
  state: () => ({
    users: [
      { id:1, name:'Sarah Johnson', email:'sarah.johnson@acme.com', department:'Marketing', role:'Employee', status:'Active' },
      { id:2, name:'Michael Chen', email:'michael.chen@acme.com', department:'Engineering', role:'Manager', status:'Active' },
      { id:3, name:'Priya Singh', email:'priya.singh@acme.com', department:'HR', role:'Admin', status:'Suspended' },
      { id:4, name:'Diego López', email:'diego.lopez@acme.com', department:'Engineering', role:'Employee', status:'Active' },
      { id:5, name:'Lina Müller', email:'lina.muller@acme.com', department:'Marketing', role:'Manager', status:'Active' },
    ] as User[]
  }),
  actions: {
    bulk(action:'activate'|'suspend'|'delete', ids:number[]){
      if(action==='delete'){
        this.users = this.users.filter(u => !ids.includes(u.id))
      } else {
        this.users = this.users.map(u => ids.includes(u.id) ? { ...u, status: action==='activate' ? 'Active' : 'Suspended' } : u)
      }
    },
    setRole(id:number, role:User['role']){
      const u = this.users.find(x => x.id === id); if(u) u.role = role
    }
  }
})
