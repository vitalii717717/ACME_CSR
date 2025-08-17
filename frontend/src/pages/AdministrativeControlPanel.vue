
<template>
  <section class="space-y-6">
    <h1 class="text-2xl font-bold">Administrative Control Panel</h1>

    <!-- Tab Navigation -->
    <div class="flex space-x-1 bg-gray-100 p-1 rounded-lg">
      <button
        @click="activeTab = 'users'"
        :class="[
          'flex-1 px-4 py-2 text-sm font-medium rounded-md transition-colors',
          activeTab === 'users'
            ? 'bg-blue-600 text-white shadow-sm'
            : 'text-gray-600 hover:text-white hover:bg-orange-500'
        ]"
      >
        User Management
      </button>
      <button
        @click="activeTab = 'campaigns'"
        :class="[
          'flex-1 px-4 py-2 text-sm font-medium rounded-md transition-colors',
          activeTab === 'campaigns'
            ? 'bg-blue-600 text-white shadow-sm'
            : 'text-gray-600 hover:text-white hover:bg-orange-500'
        ]"
      >
        Campaign Management
      </button>
      <button
        @click="activeTab = 'financial'"
        :class="[
          'flex-1 px-4 py-2 text-sm font-medium rounded-md transition-colors',
          activeTab === 'financial'
            ? 'bg-blue-600 text-white shadow-sm'
            : 'text-gray-600 hover:text-white hover:bg-orange-500'
        ]"
      >
        Financial Controls
      </button>
    </div>

    <!-- Tab Content -->
    <div class="space-y-6">
      <!-- User Management Tab -->
      <div v-if="activeTab === 'users'">
        <UserManagementSection />
      </div>

      <!-- Campaign Management Tab -->
      <div v-if="activeTab === 'campaigns'" class="grid gap-4 lg:grid-cols-5">
        <div class="lg:col-span-4">
          <CampaignManagementSection />
        </div>
        <div class="lg:col-span-1">
          <CampaignOversightSection />
        </div>
      </div>

      <!-- Financial Controls Tab -->
      <div v-if="activeTab === 'financial'" class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
          <FinancialControlsSection />
        </div>
        <div class="lg:col-span-1">
          <AuditTrailSection />
        </div>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import UserManagementSection from './AdministrativeControlPanel/components/UserManagementSection.vue'
import CampaignOversightSection from './AdministrativeControlPanel/components/CampaignOversightSection.vue'
import CampaignManagementSection from './AdministrativeControlPanel/components/CampaignManagementSection.vue'
import FinancialControlsSection from './AdministrativeControlPanel/components/FinancialControlsSection.vue'
import AuditTrailSection from './AdministrativeControlPanel/components/AuditTrailSection.vue'
import SystemHealthMonitor from './AdministrativeControlPanel/components/SystemHealthMonitor.vue'

// Active tab state
const activeTab = ref('users')
</script>
