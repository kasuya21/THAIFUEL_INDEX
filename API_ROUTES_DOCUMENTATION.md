# API Routes and Middleware Documentation

## Overview

This document describes the API routes structure and middleware configuration for the Thai Oil Price Tracker application.

## API Routes Structure

### File Location
- **API Routes**: `routes/api.php`
- **Web Routes**: `routes/web.php`
- **Middleware**: `app/Http/Middleware/`

### Route Registration

The API routes are registered in `bootstrap/app.php` with the following configuration:

```php
->withRouting(
    web: __DIR__.'/../routes/web.php',
    api: __DIR__.'/../routes/api.php',
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
)
```

## Middleware Configuration

### 1. Rate Limiting Middleware

**File**: `app/Http/Middleware/RateLimitMiddleware.php`

**Purpose**: Implements rate limiting for public API endpoints

**Configuration**:
- Public API endpoints: 100 requests per minute per IP
- Login endpoint: 5 attempts per 15 minutes

**Usage**:
```php
Route::middleware('throttle:100,1')->group(function () {
    // Public endpoints
});

Route::post('/login', [LoginController::class, 'login'])
    ->middleware('throttle:5,15');
```

### 2. Admin Role Checking Middleware

**File**: `app/Http/Middleware/CheckAdminRole.php`

**Purpose**: Ensures only authenticated admin users can access admin endpoints

**Behavior**:
- Checks if user is authenticated
- Verifies user has 'admin' role
- Returns 403 Forbidden if user is not admin
- Returns 401 Unauthorized if user is not authenticated

**Usage**:
```php
Route::middleware(['auth', 'admin'])->group(function () {
    // Admin endpoints
});
```

**Alias Registration** (in `bootstrap/app.php`):
```php
$middleware->alias([
    'admin' => \App\Http\Middleware\CheckAdminRole::class,
]);
```

### 3. CSRF Protection Middleware

**File**: `app/Http/Middleware/VerifyCsrfToken.php`

**Purpose**: Protects against Cross-Site Request Forgery attacks

**Behavior**:
- Verifies CSRF token on all POST, PUT, PATCH, DELETE requests
- Returns 419 status if token is invalid or missing
- Automatically included in Laravel's middleware stack

**Usage**:
- Automatically applied to all web routes
- API routes can exclude CSRF verification if needed by adding to `$except` array

## Public API Endpoints

All public endpoints are rate-limited to **100 requests per minute per IP**.

### Price Endpoints

#### GET /api/prices
- **Description**: Retrieve current prices for all providers and types
- **Rate Limit**: 100 req/min
- **Response**: JSON array of price objects
- **Status**: Placeholder (to be implemented in task 1.12)

#### GET /api/prices/{provider}/{type}
- **Description**: Retrieve specific price for provider and type combination
- **Rate Limit**: 100 req/min
- **Parameters**:
  - `provider`: Provider slug (e.g., 'ptt', 'bangchak')
  - `type`: Oil type slug (e.g., 'gasohol-95', 'diesel-b7')
- **Response**: JSON object with price details
- **Status**: Placeholder (to be implemented in task 1.14)

### Chart Endpoints

#### GET /api/charts/{period}
- **Description**: Retrieve historical price data for specified period
- **Rate Limit**: 100 req/min
- **Parameters**:
  - `period`: Time period ('7d', '30d', or '365d')
- **Response**: JSON array of historical price data
- **Status**: Placeholder (to be implemented in task 3.8)

### Calculator Endpoints

#### POST /api/calculator
- **Description**: Calculate fuel amount or cost
- **Rate Limit**: 100 req/min
- **Request Body**:
  ```json
  {
    "amount": 100,
    "type": "baht|liters",
    "provider_id": 1,
    "type_id": 1
  }
  ```
- **Response**: JSON object with calculated values
- **Status**: Placeholder (to be implemented in task 3.12)

### Share Image Endpoints

#### POST /api/share-image
- **Description**: Generate shareable image with current prices
- **Rate Limit**: 100 req/min
- **Response**: PNG image (1200x630px)
- **Status**: Placeholder (to be implemented in task 4.1)

### Notification Endpoints

#### GET /api/notifications/subscribe
- **Description**: Subscribe to price notifications
- **Rate Limit**: 100 req/min
- **Query Parameters**:
  - `channel`: 'line' or 'email'
  - `value`: Line ID or email address
- **Response**: Subscription confirmation
- **Status**: Placeholder (to be implemented in task 4.5)

## Admin API Endpoints

All admin endpoints require authentication and admin role. They are protected by the `auth` and `admin` middleware.

### Price Management

#### GET /api/admin/prices
- **Description**: List all price records with filters
- **Authentication**: Required (admin role)
- **Query Parameters**:
  - `provider_id`: Filter by provider
  - `type_id`: Filter by oil type
  - `date_range`: Filter by date range
  - `page`: Pagination (50 per page)
- **Response**: JSON array of price records
- **Status**: Placeholder (to be implemented in task 4.10)

#### POST /api/admin/prices
- **Description**: Create new price record
- **Authentication**: Required (admin role)
- **Request Body**:
  ```json
  {
    "provider_id": 1,
    "type_id": 1,
    "price": 35.50,
    "effective_date": "2024-01-01"
  }
  ```
- **Validation**: Price must be positive with max 2 decimal places
- **Response**: Created price object
- **Status**: Placeholder (to be implemented in task 4.10)

#### PUT /api/admin/prices/{id}
- **Description**: Update existing price record
- **Authentication**: Required (admin role)
- **Parameters**:
  - `id`: Price record ID
- **Request Body**: Same as POST
- **Response**: Updated price object
- **Status**: Placeholder (to be implemented in task 4.10)

#### DELETE /api/admin/prices/{id}
- **Description**: Delete price record
- **Authentication**: Required (admin role)
- **Parameters**:
  - `id`: Price record ID
- **Response**: Deletion confirmation
- **Status**: Placeholder (to be implemented in task 4.10)

### Ad Placement Management

#### GET /api/admin/ad-placements
- **Description**: List all ad placements
- **Authentication**: Required (admin role)
- **Response**: JSON array of ad placements
- **Status**: Placeholder (to be implemented in task 4.16)

#### POST /api/admin/ad-placements
- **Description**: Create new ad placement
- **Authentication**: Required (admin role)
- **Request Body**:
  ```json
  {
    "location": "header|sidebar|chart-area",
    "ad_code": "<ad-code>",
    "is_active": true
  }
  ```
- **Response**: Created ad placement
- **Status**: Placeholder (to be implemented in task 4.16)

#### PUT /api/admin/ad-placements/{id}
- **Description**: Update ad placement
- **Authentication**: Required (admin role)
- **Parameters**:
  - `id`: Ad placement ID
- **Request Body**: Same as POST
- **Response**: Updated ad placement
- **Status**: Placeholder (to be implemented in task 4.16)

### Error Logs

#### GET /api/admin/errors
- **Description**: Retrieve error logs with frequency and severity
- **Authentication**: Required (admin role)
- **Response**: JSON array of error logs
- **Status**: Placeholder (to be implemented in task 4.17)

### Audit Logs

#### GET /api/admin/audit-logs
- **Description**: Retrieve audit logs of all admin modifications
- **Authentication**: Required (admin role)
- **Response**: JSON array of audit logs
- **Status**: Placeholder (to be implemented in task 4.18)

### Affiliate Links Management

#### GET /api/admin/affiliate-links
- **Description**: List all affiliate links
- **Authentication**: Required (admin role)
- **Response**: JSON array of affiliate links
- **Status**: Placeholder (to be implemented in task 4.19)

#### POST /api/admin/affiliate-links
- **Description**: Create new affiliate link
- **Authentication**: Required (admin role)
- **Request Body**:
  ```json
  {
    "program_name": "Amazon",
    "category": "automotive",
    "title": "Engine Oil",
    "url": "https://amazon.com/...",
    "tracking_id": "tracking-123"
  }
  ```
- **Response**: Created affiliate link
- **Status**: Placeholder (to be implemented in task 4.19)

#### PUT /api/admin/affiliate-links/{id}
- **Description**: Update affiliate link
- **Authentication**: Required (admin role)
- **Parameters**:
  - `id`: Affiliate link ID
- **Request Body**: Same as POST
- **Response**: Updated affiliate link
- **Status**: Placeholder (to be implemented in task 4.19)

#### DELETE /api/admin/affiliate-links/{id}
- **Description**: Delete affiliate link
- **Authentication**: Required (admin role)
- **Parameters**:
  - `id`: Affiliate link ID
- **Response**: Deletion confirmation
- **Status**: Placeholder (to be implemented in task 4.19)

## Public Tracking Endpoints

### Affiliate Tracking

#### GET /api/affiliate/{id}
- **Description**: Track affiliate link click and redirect
- **Authentication**: Not required
- **Rate Limit**: No rate limiting
- **Parameters**:
  - `id`: Affiliate link ID
- **Behavior**:
  - Logs click with timestamp, source page, user agent, IP address
  - Redirects to affiliate URL with tracking parameters
- **Response**: Redirect to affiliate URL
- **Status**: Placeholder (to be implemented in task 4.20)

## Error Responses

All endpoints return appropriate HTTP status codes:

- **200 OK**: Successful request
- **201 Created**: Resource created successfully
- **204 No Content**: Successful deletion
- **400 Bad Request**: Invalid request parameters
- **401 Unauthorized**: Authentication required
- **403 Forbidden**: User lacks required permissions
- **404 Not Found**: Resource not found
- **419 Token Mismatch**: CSRF token invalid
- **422 Unprocessable Entity**: Validation failed
- **429 Too Many Requests**: Rate limit exceeded
- **500 Internal Server Error**: Server error

## Testing

Run the API routes tests:

```bash
php artisan test tests/Feature/ApiRoutesTest.php
```

## Implementation Checklist

- [x] Create API routes file (`routes/api.php`)
- [x] Create rate limiting middleware
- [x] Create admin role checking middleware
- [x] Create CSRF protection middleware
- [x] Register middleware in `bootstrap/app.php`
- [x] Register API routes in `bootstrap/app.php`
- [x] Create comprehensive tests
- [ ] Implement individual endpoint controllers (tasks 1.12+)

## Next Steps

The following tasks will implement the actual endpoint logic:

1. **Task 1.12**: Implement GET /api/prices endpoint with caching
2. **Task 1.14**: Implement GET /api/prices/{provider}/{type} endpoint
3. **Task 3.8**: Implement GET /api/charts/{period} endpoint
4. **Task 3.12**: Implement POST /api/calculator endpoint
5. **Task 4.1**: Implement POST /api/share-image endpoint
6. **Task 4.5**: Implement notification subscription endpoint
7. **Task 4.10**: Implement price management CRUD endpoints
8. **Task 4.16**: Implement ad placement management endpoints
9. **Task 4.17**: Implement error dashboard endpoint
10. **Task 4.18**: Implement audit log viewing endpoint
11. **Task 4.19**: Implement affiliate link management endpoints
12. **Task 4.20**: Implement affiliate tracking endpoint
