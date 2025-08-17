<template>
  <div v-if="isOpen" class="fixed inset-0 z-50 flex items-center justify-center">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black bg-opacity-50 backdrop-blur-sm" @click="$emit('close')"></div>
    
    <!-- Modal -->
    <div class="relative bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
      <!-- Header -->
      <div class="flex items-center justify-between p-6 border-b">
        <h2 class="text-xl font-semibold">Edit User</h2>
        <button 
          @click="$emit('close')"
          class="text-gray-400 hover:text-gray-600 transition-colors"
        >
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      
      <!-- Content -->
      <div class="p-6">
        <form @submit.prevent="handleSubmit" class="space-y-4">
          <!-- Avatar and Name -->
          <div class="flex items-center gap-4 mb-6">
            <div class="w-16 h-16 rounded-full bg-gray-200 flex items-center justify-center text-lg font-medium text-gray-600 flex-shrink-0">
              {{ getInitials(form.name) }}
            </div>
            <div class="flex-1">
              <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
              <input
                v-model="form.name"
                type="text"
                required
                class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Enter username"
              />
            </div>
          </div>

          <!-- Department -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
            <select
              v-model="form.department"
              class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="">Select Department</option>
              <option value="Engineering">Engineering</option>
              <option value="Marketing">Marketing</option>
              <option value="HR">HR</option>
              <option value="Sales">Sales</option>
              <option value="Finance">Finance</option>
              <option value="Administration">Administration</option>
            </select>
          </div>

          <!-- Role -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
            <select
              v-model="form.role"
              required
              class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="employee">Employee</option>
              <option value="manager">Manager</option>
              <option value="admin">Admin</option>
              <option value="SuperManager">Super Manager</option>
            </select>
          </div>

          <!-- Status -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select
              v-model="form.status"
              required
              class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="active">Active</option>
              <option value="suspended">Suspended</option>
            </select>
          </div>

          <!-- Suspension Message (appears when suspended is selected) -->
          <div v-if="form.status === 'suspended'" class="transition-all duration-200">
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Suspension Reason <span class="text-red-500">*</span>
            </label>
            <textarea
              v-model="form.suspensionMessage"
              required
              rows="3"
              placeholder="Please provide a reason for suspending this account..."
              class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
            ></textarea>
            <p class="text-xs text-gray-500 mt-1">This message will be sent to the user via email.</p>
          </div>

          <!-- Action Buttons -->
          <div class="flex items-center gap-3 pt-4">
            <button
              type="submit"
              :disabled="loading"
              class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {{ loading ? 'Saving...' : 'Save Changes' }}
            </button>
            <button
              type="button"
              @click="$emit('close')"
              class="px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50"
            >
              Cancel
            </button>
          </div>
        </form>

        <!-- Delete Section -->
        <div class="mt-6 pt-6 border-t border-gray-200">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="text-sm font-medium text-gray-900">Delete User</h3>
              <p class="text-xs text-gray-500">This action cannot be undone</p>
            </div>
            <button
              @click="showDeleteConfirm = true"
              type="button"
              class="px-3 py-1 text-sm bg-red-600 text-white rounded hover:bg-red-700"
            >
              Delete
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Delete Confirmation Dialog -->
    <div v-if="showDeleteConfirm" class="fixed inset-0 z-60 flex items-center justify-center">
      <div class="absolute inset-0 bg-black bg-opacity-50"></div>
      <div class="relative bg-white rounded-lg shadow-xl max-w-sm w-full mx-4 p-6">
        <div class="flex items-center gap-3 mb-4">
          <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
            </svg>
          </div>
          <div>
            <h3 class="text-lg font-medium text-gray-900">Delete User</h3>
            <p class="text-sm text-gray-500">Are you sure you want to delete this user?</p>
          </div>
        </div>
        
        <div class="bg-gray-50 rounded-lg p-3 mb-4">
          <p class="text-sm font-medium text-gray-900">{{ form.name }}</p>
          <p class="text-xs text-gray-500">{{ form.email }}</p>
        </div>
        
        <!-- Deletion Reason -->
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-1">
            Deletion Reason <span class="text-red-500">*</span>
          </label>
          <textarea
            v-model="deletionReason"
            required
            rows="3"
            placeholder="Please provide a reason for deleting this account..."
            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 resize-none"
          ></textarea>
          <p class="text-xs text-gray-500 mt-1">This reason will be sent to the user's external email.</p>
        </div>
        
        <div class="flex gap-3">
          <button
            @click="handleDelete"
            :disabled="loading"
            class="flex-1 px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 disabled:opacity-50"
          >
            {{ loading ? 'Deleting...' : 'Delete' }}
          </button>
          <button
            @click="showDeleteConfirm = false"
            class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded hover:bg-gray-50"
          >
            Cancel
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue'
import { adminApi } from '@/services/api'
import { useToastStore } from '@/stores/toast'

interface User {
  id: number
  name: string
  email: string
  role: string
  department: string
  status: string
}

interface Props {
  isOpen: boolean
  user: User | null
}

interface Emits {
  (e: 'close'): void
  (e: 'updated'): void
}

const props = defineProps<Props>()
const emit = defineEmits<Emits>()
const toastStore = useToastStore()

const loading = ref(false)
const showDeleteConfirm = ref(false)
const deletionReason = ref('')
const form = ref({
  name: '',
  email: '',
  role: 'employee',
  department: '',
  status: 'active',
  suspensionMessage: ''
})

// Watch for user changes to populate form
watch(() => props.user, (newUser) => {
  if (newUser) {
    form.value = {
      name: newUser.name,
      email: newUser.email,
      role: newUser.role,
      department: newUser.department || '',
      status: newUser.status,
      suspensionMessage: ''
    }
  }
}, { immediate: true })

// Watch for modal close to reset form
watch(() => props.isOpen, (isOpen) => {
  if (!isOpen) {
    showDeleteConfirm.value = false
    deletionReason.value = ''
  }
})

function getInitials(name: string): string {
  return name
    .split(' ')
    .map(word => word.charAt(0).toUpperCase())
    .join('')
    .substring(0, 2)
}

async function handleSubmit() {
  if (!props.user) return
  
  // Validate suspension message if user is being suspended
  if (form.value.status === 'suspended' && !form.value.suspensionMessage.trim()) {
    toastStore.error('Please provide a suspension reason')
    return
  }
  
  loading.value = true
  try {
    const updateData: any = {
      role: form.value.role,
      department: form.value.department || undefined,
      status: form.value.status
    }
    
    // Include suspension message if user is being suspended
    if (form.value.status === 'suspended') {
      updateData.suspension_message = form.value.suspensionMessage.trim()
    }
    
    const response = await adminApi.updateUser(props.user.id, updateData)
    
    // Show specific success message based on what happened
    if (response.notification_sent === 'suspension') {
      toastStore.success('User suspended and notification sent to their account')
    } else if (response.notification_sent === 'unsuspension') {
      toastStore.success('User unsuspended and welcome back notification sent')
    } else {
      toastStore.success('User updated successfully')
    }
    
    emit('updated')
    emit('close')
  } catch (error: any) {
    console.error('Failed to update user:', error)
    toastStore.error('Failed to update user. Please try again.')
  } finally {
    loading.value = false
  }
}

async function handleDelete() {
  if (!props.user || !deletionReason.value.trim()) {
    toastStore.error('Please provide a deletion reason')
    return
  }
  
  loading.value = true
  try {
    await adminApi.deleteUsers([props.user.id], deletionReason.value.trim())
    
    toastStore.success('User deleted successfully and notification sent to their email')
    emit('updated')
    emit('close')
  } catch (error: any) {
    console.error('Failed to delete user:', error)
    toastStore.error('Failed to delete user. Please try again.')
  } finally {
    loading.value = false
  }
}
</script>