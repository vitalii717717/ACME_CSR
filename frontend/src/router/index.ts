
import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const AdministrativeControlPanel = () => import('@/pages/AdministrativeControlPanel.vue')
const CampaignCreationWizard = () => import('@/pages/CampaignCreationWizard.vue')
const CampaignDiscoverySearch = () => import('@/pages/CampaignDiscoverySearch.vue')
const EmployeeDashboard = () => import('@/pages/EmployeeDashboard.vue')
const CampaignManagementDashboard = () => import('@/pages/CampaignManagementDashboard.vue')
const DonationProcessingInterface = () => import('@/pages/DonationProcessingInterface.vue')
const ProfilePage = () => import('@/pages/ProfilePage.vue')
const LoginPage = () => import('@/pages/Auth/LoginPage.vue')
const RegisterPage = () => import('@/pages/Auth/RegisterPage.vue')
const NotFound = () => import('@/pages/NotFound.vue')

const router = createRouter({
  history: createWebHistory(),
  routes: [
    // Public routes
    { path: '/login', component: LoginPage, meta: { requiresGuest: true } },
    { path: '/register', component: RegisterPage, meta: { requiresGuest: true } },
    
    // Protected routes
    { path: '/', redirect: '/employee-dashboard' },
    { path: '/administrative-control-panel', component: AdministrativeControlPanel, meta: { requiresAuth: true, requiresAdmin: true } },
    { path: '/campaign-creation-wizard', component: CampaignCreationWizard, meta: { requiresAuth: true, requiresNotSuspended: true } },
    { path: '/campaign-creation-wizard/edit/:id', component: CampaignCreationWizard, meta: { requiresAuth: true, requiresNotSuspended: true } },
    { path: '/campaign-discovery-search', component: CampaignDiscoverySearch, meta: { requiresAuth: true } },
    { path: '/campaign-management-dashboard', component: CampaignManagementDashboard, meta: { requiresAuth: true } },
    { path: '/donation-processing-interface', component: DonationProcessingInterface, meta: { requiresAuth: true, requiresNotSuspended: true } },
    { path: '/donation-processing-interface/campaign/:id', component: DonationProcessingInterface, meta: { requiresAuth: true, requiresNotSuspended: true } },
    { path: '/employee-dashboard', component: EmployeeDashboard, meta: { requiresAuth: true } },
    { path: '/profile', component: ProfilePage, meta: { requiresAuth: true } },
    
    // 404 route
    { path: '/:pathMatch(.*)*', name: 'NotFound', component: NotFound },
  ],
  scrollBehavior: () => ({ top: 0 })
})

// Navigation guards
router.beforeEach(async (to, from, next) => {
  const authStore = useAuthStore()
  
  // Check authentication status if we have a token
  if (authStore.token && !authStore.isAuthenticated) {
    await authStore.checkAuth()
  }

  // Handle routes that require authentication
  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next('/login')
    return
  }

  // Handle routes that require admin access
  if (to.meta.requiresAdmin && !authStore.isAdmin) {
    next('/employee-dashboard')
    return
  }

  // Handle routes that require non-suspended user
  if (to.meta.requiresNotSuspended && authStore.user?.status?.toLowerCase() === 'suspended') {
    next('/profile')
    return
  }

  // Handle routes that require guest (not authenticated)
  if (to.meta.requiresGuest && authStore.isAuthenticated) {
    if (authStore.isAdmin) {
      next('/administrative-control-panel')
    } else {
      next('/employee-dashboard')
    }
    return
  }

  next()
})

export default router
