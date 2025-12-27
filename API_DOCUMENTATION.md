# Parking Module API Documentation

## Base URL
```
http://your-domain.com/api
```

## Authentication
Some endpoints require authentication using Laravel Sanctum. Include the bearer token in the Authorization header:
```
Authorization: Bearer {your_token}
```

---

## Public Endpoints

### 1. Search Parking Spaces

**Endpoint:** `GET /parking/search`

**Description:** Search and filter available parking spaces.

**Query Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| location | string | No | Search in title, address, or description |
| car_type | enum | No | Filter by car type: `small`, `medium`, `large` |
| date | date | No | Check availability on specific date (Y-m-d) |
| start_time | time | No | Check availability start time (H:i) |
| end_time | time | No | Check availability end time (H:i) |
| min_price | float | No | Minimum hourly rate |
| max_price | float | No | Maximum hourly rate |
| sort_by | string | No | Sort field: `created_at`, `price` (default: `created_at`) |
| sort_order | string | No | Sort direction: `asc`, `desc` (default: `desc`) |
| per_page | integer | No | Results per page (1-100, default: 15) |

**Example Request:**
```bash
curl "http://localhost:8000/api/parking/search?location=downtown&car_type=medium&min_price=5&max_price=20&per_page=10"
```

**Success Response (200):**
```json
{
  "current_page": 1,
  "data": [
    {
      "id": 1,
      "provider_id": 1,
      "title": "Downtown Parking Space",
      "description": "Secure parking near shopping center",
      "full_address": "123 Main St, Downtown",
      "photo_path": "parking/photo.jpg",
      "status": "active",
      "created_at": "2024-12-07T10:00:00.000000Z",
      "updated_at": "2024-12-07T10:00:00.000000Z",
      "pricing": [
        {
          "id": 1,
          "parking_id": 1,
          "car_type": "small",
          "hourly_rate": "5.00",
          "created_at": "2024-12-07T10:00:00.000000Z",
          "updated_at": "2024-12-07T10:00:00.000000Z"
        }
      ],
      "provider": {
        "id": 1,
        "user": {
          "id": 2,
          "name": "John Provider",
          "email": "provider@example.com"
        }
      }
    }
  ],
  "first_page_url": "http://localhost:8000/api/parking/search?page=1",
  "from": 1,
  "last_page": 1,
  "per_page": 15,
  "to": 1,
  "total": 1
}
```

---

### 2. Get Parking Details

**Endpoint:** `GET /parking/{parking_id}`

**Description:** Get detailed information about a specific parking space.

**Example Request:**
```bash
curl "http://localhost:8000/api/parking/1"
```

**Success Response (200):**
```json
{
  "id": 1,
  "title": "Downtown Parking Space",
  "description": "Secure parking near shopping center",
  "address": "123 Main St, Downtown",
  "photo_url": "http://localhost:8000/storage/parking/photo.jpg",
  "status": "active",
  "provider": {
    "name": "John Provider",
    "email": "provider@example.com",
    "phone": "1234567890"
  },
  "pricing": [
    {
      "car_type": "small",
      "hourly_rate": 5.00
    },
    {
      "car_type": "medium",
      "hourly_rate": 7.50
    },
    {
      "car_type": "large",
      "hourly_rate": 10.00
    }
  ],
  "availability": [
    {
      "date": "2024-12-08",
      "start_time": "08:00",
      "end_time": "18:00"
    }
  ],
  "created_at": "2024-12-07T10:00:00.000000Z"
}
```

---

### 3. Get Parking Availability

**Endpoint:** `GET /parking/{parking_id}/availability`

**Description:** Get only the availability slots for a parking space.

**Example Request:**
```bash
curl "http://localhost:8000/api/parking/1/availability"
```

**Success Response (200):**
```json
{
  "2024-12-08": [
    {
      "id": 1,
      "parking_id": 1,
      "date": "2024-12-08",
      "start_time": "08:00:00",
      "end_time": "18:00:00"
    }
  ],
  "2024-12-09": [
    {
      "id": 2,
      "parking_id": 1,
      "date": "2024-12-09",
      "start_time": "09:00:00",
      "end_time": "17:00:00"
    }
  ]
}
```

---

### 4. Get Parking Pricing

**Endpoint:** `GET /parking/{parking_id}/pricing`

**Description:** Get pricing information for all car types.

**Example Request:**
```bash
curl "http://localhost:8000/api/parking/1/pricing"
```

**Success Response (200):**
```json
[
  {
    "car_type": "small",
    "hourly_rate": 5.00
  },
  {
    "car_type": "medium",
    "hourly_rate": 7.50
  },
  {
    "car_type": "large",
    "hourly_rate": 10.00
  }
]
```

---

## Authenticated Endpoints

### 5. Get User Bookings

**Endpoint:** `GET /bookings`

**Authentication:** Required

**Description:** Get all booking requests for the authenticated user.

**Example Request:**
```bash
curl -H "Authorization: Bearer {token}" \
     "http://localhost:8000/api/bookings"
```

**Success Response (200):**
```json
[
  {
    "id": 1,
    "parking_id": 1,
    "user_id": 1,
    "car_type": "medium",
    "start_datetime": "2024-12-08 08:00:00",
    "end_datetime": "2024-12-08 18:00:00",
    "status": "pending",
    "total_fare": "75.00",
    "created_at": "2024-12-07T10:00:00.000000Z",
    "updated_at": "2024-12-07T10:00:00.000000Z",
    "parking": {
      "id": 1,
      "title": "Downtown Parking Space",
      "full_address": "123 Main St, Downtown"
    }
  }
]
```

---

### 6. Create Booking Request

**Endpoint:** `POST /bookings`

**Authentication:** Required

**Description:** Create a new parking booking request.

**Request Body:**
```json
{
  "parking_id": 1,
  "car_type": "medium",
  "start_datetime": "2024-12-08 08:00:00",
  "end_datetime": "2024-12-08 18:00:00"
}
```

**Validation Rules:**
- `parking_id`: required, must exist in parking_listings
- `car_type`: required, must be one of: small, medium, large
- `start_datetime`: required, date format, must be in the future
- `end_datetime`: required, date format, must be after start_datetime
- Minimum duration: 1 hour
- Parking must have pricing for selected car type

**Example Request:**
```bash
curl -X POST \
     -H "Authorization: Bearer {token}" \
     -H "Content-Type: application/json" \
     -d '{
       "parking_id": 1,
       "car_type": "medium",
       "start_datetime": "2024-12-08 08:00:00",
       "end_datetime": "2024-12-08 18:00:00"
     }' \
     "http://localhost:8000/api/bookings"
```

**Success Response (201):**
```json
{
  "message": "Booking request created successfully",
  "booking": {
    "id": 1,
    "parking_id": 1,
    "user_id": 1,
    "car_type": "medium",
    "start_datetime": "2024-12-08 08:00:00",
    "end_datetime": "2024-12-08 18:00:00",
    "status": "pending",
    "total_fare": "75.00",
    "created_at": "2024-12-07T10:00:00.000000Z",
    "updated_at": "2024-12-07T10:00:00.000000Z",
    "parking": {
      "id": 1,
      "title": "Downtown Parking Space"
    },
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com"
    }
  }
}
```

**Error Response (400):**
```json
{
  "message": "Pricing not available"
}
```

**Error Response (422):**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "car_type": [
      "The selected car type is invalid."
    ],
    "end_datetime": [
      "Minimum booking duration is 1 hour."
    ]
  }
}
```

---

## Fare Calculation

The fare is automatically calculated when creating a booking:

```
Total Fare = Hourly Rate × Duration (in hours)
```

**Example:**
- Hourly Rate (medium car): $7.50
- Duration: 08:00 - 18:00 (10 hours)
- **Total Fare: $75.00**

Duration calculation supports fractional hours:
- 1.5 hours = $11.25 (at $7.50/hour)
- 2.25 hours = $16.88 (at $7.50/hour)

---

## Error Responses

### 401 Unauthorized
```json
{
  "message": "Unauthenticated."
}
```

### 404 Not Found
```json
{
  "message": "No query results for model [App\\Models\\ParkingListing] {id}"
}
```

### 422 Validation Error
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "field_name": [
      "Error message"
    ]
  }
}
```

---

## Rate Limiting

API requests are rate-limited to prevent abuse:
- **Public endpoints:** 60 requests per minute
- **Authenticated endpoints:** 60 requests per minute

Rate limit headers:
```
X-RateLimit-Limit: 60
X-RateLimit-Remaining: 59
```

---

## Example Search Queries

### Find cheap parking downtown
```bash
GET /api/parking/search?location=downtown&max_price=10&sort_by=price&sort_order=asc
```

### Find parking for large car with availability
```bash
GET /api/parking/search?car_type=large&date=2024-12-08&start_time=08:00&end_time=18:00
```

### Browse all active parking
```bash
GET /api/parking/search?per_page=20
```

---

## Notifications

When booking requests are created, accepted, or rejected, email and database notifications are automatically sent:

- **New Booking Request:** Provider receives notification
- **Booking Accepted:** Customer receives notification
- **Booking Rejected:** Customer receives notification

All notifications are queued for async processing.
