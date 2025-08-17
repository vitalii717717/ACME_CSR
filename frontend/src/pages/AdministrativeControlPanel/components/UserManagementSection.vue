
<template>
  <div class="bg-white border rounded-lg">
    <div class="p-4 border-b">
      <h3 class="font-semibold">User Management</h3>
    </div>
    <div class="p-4 space-y-3">
      <div class="flex items-center justify-between">
        <div class="w-3/5">
          <div class="grid gap-2 md:grid-cols-3">
            <input 
              v-model="search" 
              @input="debouncedFetchUsers"
              placeholder="Search users..." 
              class="border rounded px-3 py-2" 
            />
            <select 
              v-model="dept" 
              @change="() => fetchUsers(1)"
              class="border rounded px-2 py-2"
            >
              <option value="">All Departments</option>
              <option v-for="department in departments" :key="department" :value="department">
                {{ department }}
              </option>
            </select>
            <select 
              v-model="role" 
              @change="() => fetchUsers(1)"
              class="border rounded px-2 py-2"
            >
              <option value="">All Roles</option>
              <option v-for="roleOption in roles" :key="roleOption" :value="roleOption">
                {{ roleOption }}
              </option>
            </select>
          </div>
        </div>
        
        <!-- Delete Button (appears when users are selected) -->
        <div v-if="selectedUsers.length > 0" class="flex items-center gap-2">
          <span class="text-sm text-gray-600">{{ selectedUsers.length }} selected</span>
          <button 
            @click="deleteSelectedUsers"
            class="px-4 py-2 bg-red-600 text-white text-sm rounded hover:bg-red-700 transition-colors flex items-center gap-2"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
            </svg>
            Delete
          </button>
        </div>
      </div>
      <table class="w-full text-sm border mt-2">
        <thead class="bg-gray-50">
          <tr>
            <th class="p-2 w-8">
              <input 
                type="checkbox" 
                :checked="isAllSelected"
                @change="toggleSelectAll"
                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
              />
            </th>
            <th class="p-2 text-left">Username</th>
            <th class="p-2 text-left">Department</th>
            <th class="p-2 text-left">Role</th>
            <th class="p-2 text-left">Status</th>
            <th class="p-2 text-left">Activity</th>
            <th class="p-2 text-center">Edit</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="loading" class="border-t">
            <td colspan="7" class="p-8 text-center text-gray-500">
              <div class="flex items-center justify-center gap-2">
                <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-blue-600"></div>
                Loading users...
              </div>
            </td>
          </tr>
          <tr v-else-if="filtered.length === 0" class="border-t">
            <td colspan="7" class="p-8 text-center text-gray-500">
              No users found
            </td>
          </tr>
          <tr v-else v-for="u in filtered" :key="u.id" class="border-t hover:bg-gray-50">
            <td class="p-2">
              <input 
                type="checkbox" 
                v-model="selectedUsers"
                :value="u.id"
                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
              />
            </td>
            <td class="p-2">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-sm font-medium text-gray-600 flex-shrink-0">
                  {{ getInitials(u.name) }}
                </div>
                <div class="flex flex-col">
                  <span class="font-medium">{{ u.name }}</span>
                  <span class="text-xs text-gray-500">{{ u.email }}</span>
                </div>
              </div>
            </td>
            <td class="p-2">{{ u.department }}</td>
            <td class="p-2">
              <span 
                :class="[
                  'px-2 py-1 text-xs rounded-full',
                  u.role === 'Admin' ? 'bg-purple-100 text-purple-700' :
                  u.role === 'Manager' ? 'bg-blue-100 text-blue-700' :
                  'bg-gray-100 text-gray-700'
                ]"
              >
                {{ u.role }}
              </span>
            </td>
            <td class="p-2">
              <span 
                :class="[
                  'px-2 py-1 text-xs rounded-full',
                  u.status === 'Active' ? 'bg-green-100 text-green-700' :
                  u.status === 'Suspended' ? 'bg-red-100 text-red-700' :
                  'bg-gray-100 text-gray-700'
                ]"
              >
                {{ u.status }}
              </span>
            </td>
            <td class="p-2 text-gray-600">{{ u.lastActivity }}</td>
            <td class="p-2 text-center">
              <button 
                @click="openEditModal(u)"
                class="px-3 py-1 text-blue-600 hover:text-white hover:bg-blue-600 border border-blue-600 rounded transition-colors"
              >
                Edit
              </button>
            </td>
          </tr>
        </tbody>
      </table>
      
      <!-- Pagination Controls -->
      <div v-if="pagination.last_page > 1" class="flex items-center justify-between px-4 py-3 border-t">
        <div class="flex items-center text-sm text-gray-700">
          <span>
            Showing {{ ((pagination.current_page - 1) * pagination.per_page) + 1 }} to 
            {{ Math.min(pagination.current_page * pagination.per_page, pagination.total) }} of 
            {{ pagination.total }} users
          </span>
        </div>
        
        <div class="flex items-center space-x-2">
          <!-- Previous Button -->
          <button
            @click="fetchUsers(pagination.current_page - 1)"
            :disabled="pagination.current_page <= 1"
            class="px-3 py-1 text-sm border rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            Previous
          </button>
          
          <!-- Page Numbers -->
          <div class="flex items-center space-x-1">
            <!-- First Page -->
            <button
              v-if="pagination.current_page > 3"
              @click="fetchUsers(1)"
              class="px-3 py-1 text-sm border rounded hover:bg-gray-50"
            >
              1
            </button>
            <span v-if="pagination.current_page > 4" class="px-2 text-gray-500">...</span>
            
            <!-- Pages around current -->
            <button
              v-for="page in getVisiblePages()"
              :key="page"
              @click="fetchUsers(page)"
              :class="[
                'px-3 py-1 text-sm border rounded',
                page === pagination.current_page
                  ? 'bg-blue-600 text-white border-blue-600'
                  : 'hover:bg-gray-50'
              ]"
            >
              {{ page }}
            </button>
            
            <!-- Last Page -->
            <span v-if="pagination.current_page < pagination.last_page - 3" class="px-2 text-gray-500">...</span>
            <button
              v-if="pagination.current_page < pagination.last_page - 2"
              @click="fetchUsers(pagination.last_page)"
              class="px-3 py-1 text-sm border rounded hover:bg-gray-50"
            >
              {{ pagination.last_page }}
            </button>
          </div>
          
          <!-- Next Button -->
          <button
            @click="fetchUsers(pagination.current_page + 1)"
            :disabled="pagination.current_page >= pagination.last_page"
            class="px-3 py-1 text-sm border rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            Next
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit User Modal -->
  <EditUserModal 
    :is-open="editModalOpen"
    :user="selectedUser"
    @close="closeEditModal"
    @updated="handleUserUpdated"
  />
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { adminApi } from '@/services/api'
import { useToastStore } from '@/stores/toast'
import EditUserModal from '@/components/ui/EditUserModal.vue'

const toastStore = useToastStore()
const search = ref('')
const dept = ref('')
const role = ref('')
const selectedUsers = ref<number[]>([])
const users = ref<any[]>([])
const loading = ref(false)
const departments = ref<string[]>([])
const roles = ref<string[]>([])
const pagination = ref({
  current_page: 1,
  last_page: 1,
  per_page: 20,
  total: 0
})
const editModalOpen = ref(false)
const selectedUser = ref<any>(null)
let searchTimeout: NodeJS.Timeout | null = null

onMounted(async () => {
  await fetchUsers()
})

// No longer need frontend filtering since we're doing server-side pagination
const filtered = computed(() => users.value)

const isAllSelected = computed(() => {
  return filtered.value.length > 0 && filtered.value.every(u => selectedUsers.value.includes(u.id))
})

function toggleSelectAll() {
  if (isAllSelected.value) {
    // Deselect all visible users
    selectedUsers.value = selectedUsers.value.filter(id => !filtered.value.some(u => u.id === id))
  } else {
    // Select all visible users
    const visibleIds = filtered.value.map(u => u.id)
    selectedUsers.value = [...new Set([...selectedUsers.value, ...visibleIds])]
  }
}

async function fetchUsers(page: number = 1) {
  loading.value = true
  try {
    const response = await adminApi.getUsers({
      search: search.value || undefined,
      department: dept.value || undefined,
      role: role.value || undefined,
      per_page: 20,
      page: page
    })
    
    users.value = response.data
    
    // Laravel pagination data is at root level, not in meta object
    pagination.value = {
      current_page: response.current_page,
      last_page: response.last_page,
      per_page: response.per_page,
      total: response.total
    }
    
    // Extract unique departments and roles for filter options (only on first load)
    if (page === 1) {
      // Get all users for filter options (without pagination)
      try {
        const allUsersResponse = await adminApi.getUsers({ per_page: 1000 })
        departments.value = [...new Set(allUsersResponse.data.map(u => u.department).filter(Boolean))]
        roles.value = [...new Set(allUsersResponse.data.map(u => u.role).filter(Boolean))]
      } catch {
        // Fallback to current page data
        departments.value = [...new Set(response.data.map(u => u.department).filter(Boolean))]
        roles.value = [...new Set(response.data.map(u => u.role).filter(Boolean))]
      }
    }
    
  } catch (error: any) {
    console.error('Failed to fetch users:', error)
    toastStore.error('Failed to load users')
  } finally {
    loading.value = false
  }
}

function debouncedFetchUsers() {
  if (searchTimeout) {
    clearTimeout(searchTimeout)
  }
  searchTimeout = setTimeout(() => {
    fetchUsers(1) // Reset to page 1 when searching
  }, 300)
}

function getVisiblePages(): number[] {
  const current = pagination.value.current_page
  const last = pagination.value.last_page
  const pages: number[] = []
  
  // Show pages around current page
  const start = Math.max(1, current - 1)
  const end = Math.min(last, current + 1)
  
  for (let i = start; i <= end; i++) {
    pages.push(i)
  }
  
  return pages
}

function getInitials(name: string): string {
  return name
    .split(' ')
    .map(word => word.charAt(0).toUpperCase())
    .join('')
    .substring(0, 2)
}

function openEditModal(user: any) {
  selectedUser.value = user
  editModalOpen.value = true
}

function closeEditModal() {
  editModalOpen.value = false
  selectedUser.value = null
}

function handleUserUpdated() {
  // Refresh the user list after update/delete
  fetchUsers(pagination.value.current_page)
}

async function deleteSelectedUsers() {
  if (selectedUsers.value.length === 0) return
  
  const selectedCount = selectedUsers.value.length
  const selectedNames = users.value
    .filter(u => selectedUsers.value.includes(u.id))
    .map(u => u.name)
    .join(', ')
  
  if (confirm(`Are you sure you want to delete ${selectedCount} user(s)?\n\nUsers: ${selectedNames}`)) {
    try {
      const response = await adminApi.deleteUsers(selectedUsers.value)
      
      // Clear selection
      selectedUsers.value = []
      
      // Refresh user list
      await fetchUsers()
      
      toastStore.success(response.message)
    } catch (error: any) {
      console.error('Failed to delete users:', error)
      toastStore.error('Failed to delete users. Please try again.')
    }
  }
}
</script>
