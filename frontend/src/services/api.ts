const API_BASE_URL = 'http://localhost:8000/api'

interface User {
  id: number
  name: string
  email: string
  department: string
  role: string
  status: string
  avatar?: string
  phone?: string
  employee_id?: string
  bio?: string
  created_at: string
  updated_at: string
  unread_notifications_count?: number
}

export interface Notification {
  id: number
  type: string
  title: string
  message: string
  read_at: string | null
  metadata: any
  created_at: string
  updated_at: string
}

interface AuthResponse {
  user: User
  token: string
  message?: string
}

interface ApiResponse<T = any> {
  data?: T
  message?: string
  errors?: Record<string, string[]>
}

class ApiService {
  private getAuthHeaders(includeAuth: boolean = true): Record<string, string> {
    const headers: Record<string, string> = {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
    }
    
    if (includeAuth) {
      const token = localStorage.getItem('auth_token')
      if (token) {
        headers['Authorization'] = `Bearer ${token}`
      }
    }
    
    return headers
  }

  private async handleResponse<T>(response: Response): Promise<T> {
    // Handle empty responses (like 204 No Content) which don't have JSON
    if (response.status === 204 || response.headers.get('content-length') === '0') {
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`)
      }
      return undefined as T
    }
    
    const data = await response.json()
    
    if (!response.ok) {
      // Check for suspension error
      if (response.status === 403 && data.suspended) {
        // Emit a global suspension event
        window.dispatchEvent(new CustomEvent('userSuspended', { 
          detail: { message: data.message } 
        }))
        throw new Error(data.message || 'Account suspended')
      }
      
      // Check for deleted user error
      if (response.status === 401 && data.deleted) {
        // Emit a global user deleted event
        window.dispatchEvent(new CustomEvent('userDeleted', { 
          detail: { message: data.message } 
        }))
        throw new Error(data.message || 'Account deleted')
      }
      
      // If it's a validation error (422), throw with the full error data
      if (response.status === 422 && data.errors) {
        throw new Error(JSON.stringify(data))
      }
      throw new Error(data.message || `HTTP error! status: ${response.status}`)
    }
    
    return data
  }

  async get<T>(endpoint: string): Promise<T> {
    const response = await fetch(`${API_BASE_URL}${endpoint}`, {
      method: 'GET',
      headers: this.getAuthHeaders(),
    })
    
    return this.handleResponse<T>(response)
  }

  async post<T>(endpoint: string, data: any): Promise<T> {
    const response = await fetch(`${API_BASE_URL}${endpoint}`, {
      method: 'POST',
      headers: this.getAuthHeaders(),
      body: JSON.stringify(data),
    })
    
    return this.handleResponse<T>(response)
  }

  async patch<T>(endpoint: string, data: any): Promise<T> {
    const response = await fetch(`${API_BASE_URL}${endpoint}`, {
      method: 'PATCH',
      headers: this.getAuthHeaders(),
      body: JSON.stringify(data),
    })
    
    return this.handleResponse<T>(response)
  }

  async put<T>(endpoint: string, data: any): Promise<T> {
    const response = await fetch(`${API_BASE_URL}${endpoint}`, {
      method: 'PUT',
      headers: this.getAuthHeaders(),
      body: JSON.stringify(data),
    })
    
    return this.handleResponse<T>(response)
  }

  async delete<T>(endpoint: string, data?: any): Promise<T> {
    const response = await fetch(`${API_BASE_URL}${endpoint}`, {
      method: 'DELETE',
      headers: this.getAuthHeaders(),
      body: data ? JSON.stringify(data) : undefined,
    })
    
    return this.handleResponse<T>(response)
  }
}

export const apiService = new ApiService()

// Auth-specific methods
export const authApi = {
  async login(credentials: { email: string; password: string }): Promise<AuthResponse> {
    // Don't include auth header for login
    const response = await fetch(`${API_BASE_URL}/auth/login`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
      body: JSON.stringify(credentials),
    })
    
    const data = await response.json()
    
    if (!response.ok) {
      if (response.status === 422 && data.errors) {
        throw new Error(JSON.stringify(data))
      }
      throw new Error(data.message || `HTTP error! status: ${response.status}`)
    }
    
    return data
  },

  async register(userData: {
    name: string
    email: string
    password: string
    password_confirmation: string
    department?: string
  }): Promise<AuthResponse> {
    // Don't include auth header for register
    const response = await fetch(`${API_BASE_URL}/auth/register`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
      body: JSON.stringify(userData),
    })
    
    const data = await response.json()
    
    if (!response.ok) {
      if (response.status === 422 && data.errors) {
        throw new Error(JSON.stringify(data))
      }
      throw new Error(data.message || `HTTP error! status: ${response.status}`)
    }
    
    return data
  },

  async logout(): Promise<{ message: string }> {
    return apiService.post<{ message: string }>('/auth/logout', {})
  },

  async getUser(): Promise<{ user: User }> {
    return apiService.get<{ user: User }>('/auth/user')
  },

  async checkUserExists(): Promise<{ exists: boolean }> {
    return apiService.get<{ exists: boolean }>('/auth/check-exists')
  },

  async updateProfile(profileData: {
    name: string
    phone?: string
    employee_id?: string
    bio?: string
  }): Promise<{ message: string; user: User }> {
    return apiService.put('/auth/profile', profileData)
  },

  async getUserDonations(): Promise<{
    donations: Array<{
      id: number
      campaignTitle: string
      amount: number
      date: string
      status: string
    }>
    stats: {
      totalDonated: number
      campaignsSupported: number
      avgDonation: number
      donationsThisYear: number
    }
  }> {
    return apiService.get('/auth/profile/donations')
  },

  async getUserCampaigns(): Promise<{
    campaigns: Array<{
      id: number
      title: string
      category: string
      image: string
      raised: number
      goal: number
      status: string
      contributorCount: number
      createdAt: string
    }>
  }> {
    return apiService.get('/auth/profile/campaigns')
  },

  async getNotifications(): Promise<{
    data: Notification[]
    current_page: number
    last_page: number
    per_page: number
    total: number
  }> {
    return apiService.get('/auth/notifications')
  },

  async markNotificationAsRead(notificationId: number): Promise<{
    message: string
    unread_count: number
  }> {
    return apiService.patch(`/auth/notifications/${notificationId}/read`, {})
  },

  async getNotificationPreferences(): Promise<{
    preferences: {
      email_notifications: boolean
      campaign_updates: boolean
      achievement_alerts: boolean
      suspension_notifications: boolean
    }
  }> {
    return apiService.get('/auth/notification-preferences')
  },

  async updateNotificationPreferences(preferences: {
    email_notifications: boolean
    campaign_updates: boolean
    achievement_alerts: boolean
    suspension_notifications: boolean
  }): Promise<{
    message: string
    preferences: {
      email_notifications: boolean
      campaign_updates: boolean
      achievement_alerts: boolean
      suspension_notifications: boolean
    }
  }> {
    return apiService.put('/auth/notification-preferences', preferences)
  }
}

// Dashboard-specific methods
export const dashboardApi = {
  async getDonationSummary(): Promise<{
    ytdContributions: number
    ytdGrowth: number
    avgDonation: number
    monthlyDonations: number[]
    recurringDonations: number
    oneTimeDonations: number
    pendingDonations: number
  }> {
    return apiService.get('/dashboard/donations/summary')
  },

  async getDepartmentLeaderboard(): Promise<Array<{
    name: string
    total: number
    campaigns: number
    participants: number
  }>> {
    return apiService.get('/dashboard/departments/leaderboard')
  },

  async getTopContributors(): Promise<{
    top10: Array<{
      name: string
      total: number
      campaigns: number
    }>
    userRanking: {
      name: string
      total: number
      campaigns: number
      rank: number
    } | null
  }> {
    return apiService.get('/dashboard/contributors/top')
  },

  async getRecommendedCampaigns(): Promise<Array<{
    id: number
    title: string
    summary: string
    description: string
    category: string
    department: string
    image_url: string
    goal_amount: number
    raised: number
    total_donors: number
    days_left: number
    progress_percentage: number
    recommendation_types: Array<'latest' | 'highest_raised' | 'department_favorite' | 'featured'>
    created_at: string
    ends_at: string
  }>> {
    return apiService.get('/dashboard/campaigns/recommended')
  },

  async getRecentActivity(limit?: number, scope?: 'all' | 'me'): Promise<Array<{
    id: string
    type: string
    title: string
    description: string
    time: string
    amount?: number
    user_id?: string
    user_name?: string
  }>> {
    const params = new URLSearchParams()
    if (limit) params.append('limit', limit.toString())
    if (scope) params.append('scope', scope)
    
    const queryString = params.toString()
    const url = `/dashboard/activity/recent${queryString ? '?' + queryString : ''}`
    
    return apiService.get(url)
  }
}

// Campaign-specific methods
export const campaignApi = {
  async create(campaignData: {
    title: string
    summary?: string
    description?: string
    category?: string
    department?: string
    image?: string
    media?: string[]
    goal?: number
    match?: number
    starts_at?: string
    deadline?: string
  }): Promise<{
    data: {
      id: string
      title: string
      category: string
      department: string
      image: string | null
      media: string[]
      goal: number
      raised: number
      match: number
      daysLeft: number | null
      status: string
      createdAt: string
    }
  }> {
    return apiService.post('/campaigns', campaignData)
  },

  async getAll(params?: {
    search?: string
    category?: string
    department?: string
    sort?: string
    per_page?: number
    include_deleted?: boolean
  }): Promise<{
    data: Array<{
      id: string
      title: string
      category: string
      department: string
      image: string | null
      media: string[]
      goal: number
      raised: number
      match: number
      daysLeft: number | null
      status: string
      createdAt: string
      deletedAt?: string | null
    }>
    meta: {
      current_page: number
      last_page: number
      per_page: number
      total: number
    }
    links: any
  }> {
    const queryParams = new URLSearchParams()
    if (params?.search) queryParams.append('search', params.search)
    if (params?.category) queryParams.append('category', params.category)
    if (params?.department) queryParams.append('department', params.department)
    if (params?.sort) queryParams.append('sort', params.sort)
    if (params?.per_page) queryParams.append('per_page', params.per_page.toString())
    if (params?.include_deleted) queryParams.append('include_deleted', 'true')
    
    const endpoint = `/campaigns${queryParams.toString() ? `?${queryParams.toString()}` : ''}`
    return apiService.get(endpoint)
  },

  async discover(params?: {
    search?: string
    category?: string
    department?: string
    sort?: string
    per_page?: number
  }): Promise<{
    data: Array<{
      id: string
      title: string
      summary: string
      description: string
      category: string
      department: string
      image: string | null
      media: string[]
      goal: number
      raised: number
      match: number
      daysLeft: number | null
      status: string
      createdAt: string
      ownerName: string
    }>
    meta: {
      current_page: number
      last_page: number
      per_page: number
      total: number
    }
    links: any
  }> {
    const queryParams = new URLSearchParams()
    if (params?.search) queryParams.append('search', params.search)
    if (params?.category) queryParams.append('category', params.category)
    if (params?.department) queryParams.append('department', params.department)
    if (params?.sort) queryParams.append('sort', params.sort)
    if (params?.per_page) queryParams.append('per_page', params.per_page.toString())
    
    const endpoint = `/campaigns/discover${queryParams.toString() ? `?${queryParams.toString()}` : ''}`
    return apiService.get(endpoint)
  },

  async getById(id: number): Promise<{
    data: {
      id: string
      title: string
      summary: string
      description: string
      category: string
      department: string
      image: string | null
      media: string[]
      goal: number
      raised: number
      match: number
      daysLeft: number | null
      status: string
      createdAt: string
      deadline: string | null
      ownerId: string
      ownerName: string
    }
  }> {
    return apiService.get(`/campaigns/${id}`)
  },

  async update(id: string, campaignData: {
    title: string
    summary?: string
    description?: string
    category?: string
    department?: string
    image?: string
    media?: string[]
    goal?: number
    match?: number
    starts_at?: string
    deadline?: string
  }): Promise<{
    data: {
      id: string
      title: string
      category: string
      department: string
      image: string | null
      media: string[]
      goal: number
      raised: number
      match: number
      daysLeft: number | null
      status: string
      createdAt: string
    }
  }> {
    return apiService.patch(`/campaigns/${id}`, campaignData)
  },

  async delete(id: string): Promise<void> {
    return apiService.delete(`/campaigns/${id}`)
  },

  async createDonation(campaignId: number, donationData: {
    amount: number
    currency: string
    method: string
    recurring: boolean
    anonymous: boolean
    message?: string
    nickname?: string
  }): Promise<{
    id: string
    status: string
    reference: string
    createdAt: string
  }> {
    return apiService.post(`/campaigns/${campaignId}/donations`, donationData)
  },

  async getCampaignDonations(campaignId: number): Promise<{
    data: Array<{
      id: string
      amount: number
      currency: string
      status: string
      is_anonymous: boolean
      note: string | null
      created_at: string
      meta: any
      user: {
        id: string
        name: string
      } | null
    }>
    meta: {
      current_page: number
      last_page: number
      per_page: number
      total: number
    }
  }> {
    return apiService.get(`/campaigns/${campaignId}/donations`)
  },

  async toggle(id: string, reason?: string): Promise<{
    data: {
      id: string
      status: string
      message: string
    }
  }> {
    const requestData = reason ? { reason } : {}
    return apiService.patch(`/campaigns/${id}/toggle`, requestData)
  }

}

// Upload-specific methods
export const uploadApi = {
  async uploadCampaignImage(file: File): Promise<{
    success: boolean
    url: string
    filename: string
    path: string
    message?: string
  }> {
    const formData = new FormData()
    formData.append('image', file)
    
    const token = localStorage.getItem('auth_token')
    const response = await fetch(`${API_BASE_URL}/upload/campaign-image`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
      },
      body: formData
    })
    
    const data = await response.json()
    
    if (!response.ok) {
      throw new Error(data.message || 'Upload failed')
    }
    
    return data
  },

  async uploadAvatar(file: File): Promise<{
    success: boolean
    url: string
    filename: string
    path: string
    message?: string
  }> {
    const formData = new FormData()
    formData.append('avatar', file)
    
    const token = localStorage.getItem('auth_token')
    const response = await fetch(`${API_BASE_URL}/upload/avatar`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
      },
      body: formData
    })
    
    const data = await response.json()
    
    if (!response.ok) {
      throw new Error(data.message || 'Avatar upload failed')
    }
    
    return data
  }
}

// Admin APIs
export const adminApi = {
  async getUsers(params?: {
    search?: string
    department?: string
    role?: string
    status?: string
    per_page?: number
    page?: number
  }): Promise<{
    data: Array<{
      id: number
      name: string
      email: string
      role: string
      department: string
      status: string
      lastActivity: string
      created_at: string
      updated_at: string
    }>
    current_page: number
    last_page: number
    per_page: number
    total: number
    from: number
    to: number
    links: any
  }> {
    const queryParams = new URLSearchParams()
    if (params?.search) queryParams.append('search', params.search)
    if (params?.department) queryParams.append('department', params.department)
    if (params?.role) queryParams.append('role', params.role)
    if (params?.status) queryParams.append('status', params.status)
    if (params?.per_page) queryParams.append('per_page', params.per_page.toString())
    if (params?.page) queryParams.append('page', params.page.toString())
    
    const endpoint = `/admin/users${queryParams.toString() ? `?${queryParams.toString()}` : ''}`
    return apiService.get(endpoint)
  },

  async updateUser(userId: number, data: {
    role?: string
    department?: string
    status?: string
    suspension_message?: string
  }): Promise<any> {
    return apiService.patch(`/admin/users/${userId}`, data)
  },

  async deleteUsers(userIds: number[], deletionReason?: string): Promise<{
    message: string
    deleted_count: number
  }> {
    const data: { user_ids: number[], deletion_reason?: string } = { user_ids: userIds }
    if (deletionReason) {
      data.deletion_reason = deletionReason
    }
    return apiService.delete('/admin/users', data)
  },

  async getCampaigns(params?: {
    search?: string
    status?: string
    category?: string
    per_page?: number
    page?: number
  }): Promise<{
    data: Array<{
      id: number
      title: string
      description: string
      creator_name: string
      category: string
      status: string
      goal_amount: number
      raised_amount: number
      created_at: string
    }>
    current_page: number
    last_page: number
    per_page: number
    total: number
    from: number
    to: number
    links: any
  }> {
    const queryParams = new URLSearchParams()
    if (params?.search) queryParams.append('search', params.search)
    if (params?.status) queryParams.append('status', params.status)
    if (params?.category) queryParams.append('category', params.category)
    if (params?.per_page) queryParams.append('per_page', params.per_page.toString())
    if (params?.page) queryParams.append('page', params.page.toString())
    
    const endpoint = `/admin/campaigns${queryParams.toString() ? `?${queryParams.toString()}` : ''}`
    return apiService.get(endpoint)
  },

  async getCampaignOverview(): Promise<{
    active: number
    paused: number
    expired: number
    deleted: number
  }> {
    return apiService.get('/admin/campaigns/overview')
  },

  async updateCampaignStatus(campaignId: number, status: string): Promise<{
    message: string
    campaign: any
  }> {
    return apiService.patch(`/admin/campaigns/${campaignId}/status`, { status })
  },

  async bulkUpdateCampaignStatus(campaignIds: number[], status: string): Promise<{
    message: string
    updated_count: number
  }> {
    return apiService.patch('/admin/campaigns/bulk-status', {
      campaign_ids: campaignIds,
      status
    })
  },

  async deleteCampaigns(campaignIds: number[]): Promise<{
    message: string
    deleted_count: number
  }> {
    return apiService.delete('/admin/campaigns', { campaign_ids: campaignIds })
  }
} 