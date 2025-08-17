# ACME CSR - Campaign Management System

## 📋 Table of Contents
- [Overview](#overview)
- [Campaign Status Management](#campaign-status-management)
- [Administrative Features](#administrative-features)
- [API Documentation](#api-documentation)
- [Database Schema](#database-schema)
- [Frontend Components](#frontend-components)
- [Best Practices](#best-practices)
- [Development Guidelines](#development-guidelines)

## 🎯 Overview

The ACME CSR (Corporate Social Responsibility) platform is a comprehensive campaign management system that allows employees to create, manage, and contribute to charitable campaigns within their organization.

### Key Features
- **Campaign Lifecycle Management**: Create, edit, pause, expire, and delete campaigns
- **Real-time Data**: Live statistics and campaign tracking
- **Administrative Control**: Comprehensive admin panel for campaign oversight
- **User Management**: Role-based access control and user administration
- **Donation Processing**: Integrated donation system with payment gateways

## 📊 Campaign Status Management

### Campaign Statuses

| Status | Description | Behavior |
|--------|-------------|----------|
| `active` | Campaign is live and accepting donations | Visible to all users, donations allowed |
| `paused` | Campaign temporarily stopped | Visible but donations disabled |
| `expired` | Campaign reached end date or manually expired | Read-only, no donations |
| `deleted` | Campaign removed from system | Hidden from public, admin-only visibility |

### Deletion Types

The system supports two types of campaign deletion:

1. **Soft Delete** (`deleted_at` timestamp)
   - Preserves data for auditing
   - Campaign invisible to regular users
   - Admin can view with strikethrough styling

2. **Status Delete** (`status = 'deleted'`)
   - Explicit deletion via status change
   - Same visibility rules as soft delete
   - Consistent UI treatment

> **Best Practice**: All deleted campaigns (regardless of deletion method) display consistently as "Deleted" status in the admin interface.

## 🛡️ Administrative Features

### Campaign Management Dashboard

Located at `/administrative-control-panel`, the admin dashboard provides:

#### Campaign Management Table
- **Real-time data** from database (no mock data)
- **Comprehensive filtering**: by status, category, search terms
- **Bulk operations**: Activate, pause, delete multiple campaigns
- **Pagination**: Efficient handling of large datasets
- **Visual indicators**: Strikethrough for soft-deleted campaigns

#### Campaign Oversight Panel
- **Live statistics**: Active, paused, expired, deleted counts
- **Includes soft-deleted** campaigns for complete admin visibility
- **Compact vertical layout** for efficient space usage

### User Management
- **Advanced search** and filtering capabilities
- **Role-based permissions**: Admin, Manager, Employee
- **Bulk user operations**: Suspend, delete, role changes
- **Activity tracking**: Last activity monitoring

## 🔌 API Documentation

### Campaign Management Endpoints

```http
# Get paginated campaigns with filters
GET /api/admin/campaigns?search=term&status=active&category=Education&page=1&per_page=20

# Get campaign statistics
GET /api/admin/campaigns/overview

# Update single campaign status
PATCH /api/admin/campaigns/{id}/status
Content-Type: application/json
{
  "status": "paused"
}

# Bulk update campaign statuses
PATCH /api/admin/campaigns/bulk-status
Content-Type: application/json
{
  "campaign_ids": [1, 2, 3],
  "status": "active"
}

# Bulk delete campaigns (sets status to 'deleted')
DELETE /api/admin/campaigns
Content-Type: application/json
{
  "campaign_ids": [1, 2, 3]
}
```

### Response Formats

#### Campaign List Response
```json
{
  "data": [
    {
      "id": 1,
      "title": "Emergency Relief Fund",
      "description": "Supporting families affected by disasters",
      "creator_name": "John Smith",
      "category": "Emergency",
      "status": "active",
      "goal_amount": 50000.00,
      "raised_amount": 32500.00,
      "created_at": "2024-01-15T00:00:00Z",
      "deleted_at": null
    }
  ],
  "current_page": 1,
  "last_page": 5,
  "per_page": 20,
  "total": 98
}
```

#### Overview Response
```json
{
  "active": 29,
  "paused": 1,
  "expired": 2,
  "deleted": 1
}
```

## 🗄️ Database Schema

### Campaigns Table

```sql
CREATE TABLE campaigns (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    owner_id BIGINT NOT NULL,
    title VARCHAR(255) NOT NULL,
    summary VARCHAR(255) NULL,
    description TEXT NULL,
    category VARCHAR(255) NULL,
    department VARCHAR(255) NULL,
    image_url VARCHAR(255) NULL,
    media JSON NULL,
    goal_amount DECIMAL(12,2) NULL,
    match_percentage TINYINT UNSIGNED DEFAULT 0,
    starts_at DATE NULL,
    ends_at DATE NULL,
    status VARCHAR(255) DEFAULT 'active',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    
    FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_status_category_department (status, category, department)
);
```

### Key Relationships

- **Campaigns → Users**: `owner_id` foreign key
- **Campaigns → Donations**: One-to-many relationship
- **Users → Donations**: One-to-many relationship

## 🎨 Frontend Components

### Core Components

#### `CampaignManagementSection.vue`
- **Purpose**: Main admin table for campaign management
- **Features**: Search, filter, pagination, bulk operations
- **Data Source**: Real-time API calls to `/api/admin/campaigns`

#### `CampaignOversightSection.vue`
- **Purpose**: Campaign statistics dashboard
- **Features**: Live counts, loading states
- **Data Source**: `/api/admin/campaigns/overview`

#### `AdminCampaignController.php`
- **Purpose**: Backend API for campaign administration
- **Features**: CRUD operations, bulk actions, statistics

## 📋 Best Practices

### Database Operations

1. **Use Soft Deletes Consistently**
   ```php
   // Good: Use soft delete for data preservation
   $campaign->delete(); // Sets deleted_at timestamp
   
   // Alternative: Status-based deletion
   $campaign->update(['status' => 'deleted']);
   ```

2. **Include Soft Deleted in Admin Queries**
   ```php
   // Admin queries should show all data
   Campaign::withTrashed()->where('status', 'active')->get();
   
   // Public queries exclude soft deleted
   Campaign::where('status', 'active')->get();
   ```

3. **Optimize Database Queries**
   ```php
   // Good: Eager load relationships
   Campaign::with(['owner:id,name'])
     ->withSum(['donations' => fn($q) => $q->where('status', 'succeeded')], 'amount')
     ->paginate(20);
   ```

### API Design

1. **Consistent Response Formats**
   - Always return JSON
   - Include pagination metadata
   - Provide meaningful error messages

2. **Input Validation**
   ```php
   $request->validate([
       'status' => 'required|in:active,paused,expired,deleted',
       'campaign_ids' => 'required|array',
       'campaign_ids.*' => 'integer|exists:campaigns,id'
   ]);
   ```

3. **Error Handling**
   ```php
   try {
       // Operation
       return response()->json(['message' => 'Success']);
   } catch (Exception $e) {
       return response()->json(['error' => 'Operation failed'], 500);
   }
   ```

### Frontend Development

1. **State Management**
   ```typescript
   // Use reactive refs for real-time updates
   const campaigns = ref<Campaign[]>([])
   const loading = ref(false)
   const pagination = ref<PaginationData>({})
   ```

2. **API Integration**
   ```typescript
   // Centralized API service
   import { adminApi } from '@/services/api'
   
   const response = await adminApi.getCampaigns({
     search: searchTerm.value,
     status: statusFilter.value,
     page: currentPage.value
   })
   ```

3. **User Experience**
   ```vue
   <!-- Loading states -->
   <div v-if="loading" class="flex items-center justify-center">
     <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-blue-600"></div>
     Loading...
   </div>
   
   <!-- Visual feedback for deleted items -->
   <span :class="campaign.deleted_at ? 'line-through text-gray-400' : ''">
     {{ campaign.title }}
   </span>
   ```

### Security Considerations

1. **Authentication & Authorization**
   ```php
   // Protect admin routes
   Route::middleware(['auth:sanctum', 'can:admin'])->group(function () {
       Route::get('/admin/campaigns', [AdminCampaignController::class, 'index']);
   });
   ```

2. **Input Sanitization**
   ```php
   // Sanitize search input
   $search = $request->string('search')->toString();
   $query->where('title', 'like', '%' . addslashes($search) . '%');
   ```

3. **Rate Limiting**
   ```php
   // Apply rate limiting to API endpoints
   Route::middleware(['throttle:60,1'])->group(function () {
       // API routes
   });
   ```

## 🚀 Development Guidelines

### Code Organization

```
backend/
├── app/
│   ├── Http/Controllers/Admin/     # Admin-specific controllers
│   ├── Models/                     # Eloquent models
│   ├── Policies/                   # Authorization policies
│   └── Mail/                       # Email templates
├── database/
│   ├── migrations/                 # Database schema changes
│   └── seeders/                    # Sample data
└── routes/
    └── api.php                     # API route definitions

frontend/
├── src/
│   ├── components/ui/              # Reusable UI components
│   ├── pages/AdministrativeControlPanel/  # Admin page components
│   ├── services/                   # API service layer
│   ├── stores/                     # State management
│   └── utils/                      # Utility functions
```

### Testing Strategy

1. **Backend Testing**
   ```php
   // Feature tests for API endpoints
   public function test_admin_can_list_campaigns()
   {
       $admin = User::factory()->admin()->create();
       
       $response = $this->actingAs($admin)
           ->getJson('/api/admin/campaigns');
           
       $response->assertOk()
           ->assertJsonStructure(['data', 'current_page', 'total']);
   }
   ```

2. **Frontend Testing**
   ```typescript
   // Component tests
   import { mount } from '@vue/test-utils'
   import CampaignManagementSection from '@/components/CampaignManagementSection.vue'
   
   test('displays campaigns correctly', async () => {
     const wrapper = mount(CampaignManagementSection)
     // Test implementation
   })
   ```

### Performance Optimization

1. **Database Indexing**
   ```sql
   -- Create composite indexes for common queries
   CREATE INDEX idx_campaigns_status_category ON campaigns(status, category);
   CREATE INDEX idx_campaigns_owner_status ON campaigns(owner_id, status);
   ```

2. **Pagination**
   ```php
   // Use cursor pagination for large datasets
   Campaign::orderBy('created_at', 'desc')
       ->cursorPaginate(20);
   ```

3. **Caching**
   ```php
   // Cache frequently accessed data
   $overview = Cache::remember('admin.campaigns.overview', 300, function () {
       return [
           'active' => Campaign::where('status', 'active')->count(),
           'paused' => Campaign::where('status', 'paused')->count(),
           // ... other counts
       ];
   });
   ```

### Deployment

1. **Environment Configuration**
   ```bash
   # Production environment
   APP_ENV=production
   APP_DEBUG=false
   DB_CONNECTION=mysql
   CACHE_DRIVER=redis
   QUEUE_CONNECTION=redis
   ```

2. **Asset Optimization**
   ```bash
   # Build optimized frontend assets
   npm run build
   
   # Optimize backend
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

3. **Database Migrations**
   ```bash
   # Run migrations in production
   php artisan migrate --force
   
   # Rollback if needed
   php artisan migrate:rollback --step=1
   ```

---

## 📞 Support

For technical support or questions about the campaign management system:

1. Check the API documentation above
2. Review the codebase comments and type definitions
3. Refer to Laravel and Vue.js official documentation
4. Contact the development team

---

**Last Updated**: December 2024  
**Version**: 1.0.0  
**Authors**: Development Team