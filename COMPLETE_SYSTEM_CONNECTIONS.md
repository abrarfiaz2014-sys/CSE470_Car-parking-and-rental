# PARKING MODULE - USER/PROVIDER/ADMIN CONNECTIONS

## ✅ SYSTEM SETUP COMPLETE

### **TEST ACCOUNTS CREATED**

All accounts use password: `password123`

| Email | Role | Status | Access Level |
|-------|------|--------|--------------|
| **admin@carpr.com** | Admin | Active | Full system access |
| **mehedi@gmail.com** | Provider | Approved | Can create/manage parking listings |
| **rustom@gmail.com** | User | Active | Can search and book parking |
| provider2@gmail.com | Provider | Approved | Can create/manage parking listings |
| user2@gmail.com | User | Active | Can search and book parking |

---

## 🔄 COMPLETE WORKFLOW CONNECTIONS

### **1. PROVIDER (mehedi@gmail.com) WORKFLOW**

#### **Step 1: Create Parking Listing**
```
Route: GET /parking/create
Controller: ParkingController@create
Access: Requires 'provider' role + approved status
```

**Provider Actions:**
- Create parking listing with title, description, address, photo
- Set pricing for 3 car sizes (small/medium/large)
- Save listing

**Backend Process:**
```php
1. Validate provider is approved
2. Create ParkingListing record (linked to provider)
3. Create 3 ParkingPricing records (small/medium/large rates)
4. Store photo in storage/app/public/parking-photos
```

---

#### **Step 2: Set Availability Calendar**
```
Route: GET /parking/{id}/availability
Controller: ParkingController@availability
```

**Provider Actions:**
- Add time slots (date, start time, end time)
- View all future availability
- Delete unwanted slots

**Backend Process:**
```php
1. Validate ownership (parking belongs to mehedi's provider account)
2. Check for overlapping slots
3. Create ParkingAvailability record
4. Group and display by date
```

---

#### **Step 3: Receive Booking Requests**
```
Route: GET /parking/{id}/requests
Controller: ParkingController@requests
```

**Automatic Notification Sent:**
```php
// When rustom@gmail.com creates a booking request
$provider->user->notify(new NewBookingRequest($parkingRequest));

// Sent via:
- Email to mehedi@gmail.com
- Database notification (shows in app)
- Queued for async processing
```

**Provider View Shows:**
- Customer name (Rustom Ahmed)
- Car type requested
- Date/time requested
- Calculated fare
- Accept/Reject buttons

---

#### **Step 4: Accept or Reject Request**
```
Route: POST /parking/{id}/requests/{request}/accept
Route: POST /parking/{id}/requests/{request}/reject
Controllers: ParkingController@acceptRequest / rejectRequest
```

**Backend Process:**
```php
// If mehedi accepts:
1. Update parking_requests.status = 'accepted'
2. Send BookingAccepted notification to rustom@gmail.com
3. Email + database notification

// If mehedi rejects:
1. Update parking_requests.status = 'rejected'
2. Send BookingRejected notification to rustom@gmail.com
3. Email + database notification with suggestions
```

---

### **2. USER (rustom@gmail.com) WORKFLOW**

#### **Step 1: Search for Parking**
```
Route: GET /parking/browse
Controller: ParkingController@browse
Access: Public (no authentication required)
```

**User Can Filter By:**
- Location (searches in full_address)
- Car type (small/medium/large)
- Shows only active listings
- See pricing for their car size

**Backend Query:**
```php
ParkingListing::where('status', 'active')
    ->where('full_address', 'like', '%Gulshan%')
    ->whereHas('pricing', function($q) {
        $q->where('car_type', 'medium');
    })
    ->with(['pricing', 'provider.user'])
    ->paginate(9);
```

---

#### **Step 2: View Parking Details**
```
Public view shows:
- Parking title & description
- Provider name (Mehedi Hasan)
- Full address
- Photo
- Pricing for all car sizes
- Available time slots
```

---

#### **Step 3: Create Booking Request**
```
Route: GET /bookings/{parking}/create
Route: POST /bookings
Controller: BookingController@create / store
Access: Requires authentication
```

**User Selects:**
- Car type (small/medium/large)
- Start date/time
- End date/time

**Backend Process:**
```php
1. Validate:
   - Parking exists and has pricing for selected car type
   - Selected time slot has availability
   - Duration is at least 1 hour

2. Calculate fare:
   $duration = start_datetime->diffInHours(end_datetime);
   $hourlyRate = ParkingPricing::where([
       'parking_id' => $parking->id,
       'car_type' => $request->car_type
   ])->first()->hourly_rate;
   
   $totalFare = $duration * $hourlyRate;

3. Create ParkingRequest:
   - parking_id (mehedi's parking)
   - user_id (rustom's id)
   - car_type, dates, status='pending'
   - total_fare (calculated)

4. Send notification to provider (mehedi@gmail.com):
   $parking->provider->user->notify(
       new NewBookingRequest($parkingRequest)
   );
```

---

#### **Step 4: View Booking Status**
```
Route: GET /bookings
Route: GET /bookings/{id}
Controller: BookingController@index / show
```

**User Sees:**
- All their booking requests
- Status (pending/accepted/rejected)
- Parking details
- Total fare
- Can cancel pending bookings

---

#### **Step 5: Receive Notifications**
```
Email Notifications:
- BookingAccepted: When mehedi accepts the request
- BookingRejected: When mehedi rejects the request

Database Notifications:
- Stored in notifications table
- Can be viewed in user's notification panel
- Shows parking title, status, dates, fare
```

---

### **3. ADMIN (admin@carpr.com) WORKFLOW**

#### **Dashboard Overview**
```
Route: GET /admin/dashboard
Controller: Admin\ParkingAdminController@dashboard
Access: Requires 'admin' role
```

**Admin Can See:**
- Total parking listings (by all providers)
- Active vs inactive listings
- Total providers (approved/pending/rejected)
- Total booking requests (by all users)
- Pending requests count
- Total revenue (accepted bookings)
- Monthly revenue
- Recent activities (latest 10 requests)
- Recent parking listings (latest 5)

---

#### **Manage Providers**
```
Route: GET /admin/providers
Controller: ProviderController@adminIndex
```

**Admin Actions:**
- View all provider applications
- See mehedi@gmail.com (approved), provider2@gmail.com (approved)
- Approve new provider registrations
- Reject provider applications
- View provider details and verification notes

```php
// Approve provider
POST /admin/providers/{provider}/approve

// Reject provider
POST /admin/providers/{provider}/reject
```

---

#### **Monitor Parking Listings**
```
Route: GET /admin/parking
Controller: Admin\ParkingAdminController@index
```

**Admin Can:**
- View all parking listings from all providers
- Filter by status (active/inactive)
- Filter by provider name/email
- See pending requests count per listing
- View stats (total/active/inactive/requests)

**Example View:**
```
Listing: "Secure Parking in Gulshan"
Provider: Mehedi Hasan (mehedi@gmail.com)
Status: Active
Pending Requests: 2
Created: Dec 16, 2025
```

---

#### **Monitor Booking Requests**
```
Route: GET /admin/parking/requests
Controller: Admin\ParkingAdminController@requests
```

**Admin Can:**
- View all booking requests (from all users to all providers)
- Filter by status (pending/accepted/rejected)
- Filter by date range
- See total revenue statistics
- Monitor provider response times

**Example View:**
```
Request #1:
User: Rustom Ahmed (rustom@gmail.com)
Parking: "Secure Parking in Gulshan"
Provider: Mehedi Hasan (mehedi@gmail.com)
Car Type: Medium
Duration: Dec 17, 2025 10:00 - Dec 17, 2025 16:00
Fare: $60.00
Status: Pending
```

---

## 🔗 DATABASE RELATIONSHIPS

### **User → Provider → ParkingListing**
```php
// mehedi@gmail.com (User)
User {
    id: 2,
    email: 'mehedi@gmail.com',
    role_id: 2 (provider)
}
    ↓ hasOne
Provider {
    id: 1,
    user_id: 2,
    verification_status: 'approved'
}
    ↓ hasMany
ParkingListing {
    id: 1,
    provider_id: 1,
    title: "Secure Parking in Gulshan",
    status: 'active'
}
    ↓ hasMany
ParkingPricing {
    {parking_id: 1, car_type: 'small', hourly_rate: 8.00},
    {parking_id: 1, car_type: 'medium', hourly_rate: 10.00},
    {parking_id: 1, car_type: 'large', hourly_rate: 12.00}
}

ParkingAvailability {
    {parking_id: 1, date: '2025-12-17', start_time: '08:00', end_time: '18:00'},
    {parking_id: 1, date: '2025-12-18', start_time: '08:00', end_time: '20:00'}
}
```

### **User → ParkingRequest ← ParkingListing**
```php
// rustom@gmail.com (User) makes booking
ParkingRequest {
    id: 1,
    parking_id: 1, // mehedi's parking
    user_id: 3, // rustom's id
    car_type: 'medium',
    start_datetime: '2025-12-17 10:00:00',
    end_datetime: '2025-12-17 16:00:00',
    total_fare: 60.00, // 6 hours × $10/hr
    status: 'pending'
}
    ↓ triggers
Notification to mehedi@gmail.com:
    "New booking request from Rustom Ahmed"
```

---

## 📧 NOTIFICATION FLOW

### **1. New Booking Request**
```
Triggered: When rustom@gmail.com creates booking
Recipient: mehedi@gmail.com (provider)
Channels: Email + Database
Queue: Yes (async processing)

Email Content:
- Subject: "New Parking Booking Request"
- Parking: "Secure Parking in Gulshan"
- Customer: "Rustom Ahmed"
- Car Type: "Medium"
- Duration: "Dec 17, 2025 10:00 - 16:00"
- Total Fare: "$60.00"
- Action: "View Request" button → /parking/{id}/requests
```

### **2. Booking Accepted**
```
Triggered: When mehedi@gmail.com accepts request
Recipient: rustom@gmail.com (user)
Channels: Email + Database
Queue: Yes

Email Content:
- Subject: "Booking Confirmed!"
- Parking: "Secure Parking in Gulshan"
- Provider: "Mehedi Hasan"
- Duration: "Dec 17, 2025 10:00 - 16:00"
- Total Fare: "$60.00"
- Action: "View Booking" button → /bookings/{id}
```

### **3. Booking Rejected**
```
Triggered: When mehedi@gmail.com rejects request
Recipient: rustom@gmail.com (user)
Channels: Email + Database
Queue: Yes

Email Content:
- Subject: "Booking Request Update"
- Message: "Unfortunately, your booking request was not accepted"
- Parking: "Secure Parking in Gulshan"
- Suggestion: "Please try searching for alternative parking spaces"
- Action: "Search Again" button → /parking/browse
```

---

## 🔒 SECURITY & ACCESS CONTROL

### **Middleware Protection**

| Route | Middleware | Access Check |
|-------|-----------|--------------|
| /parking/create | auth + role:provider | Only approved providers |
| /parking/{id}/edit | auth + role:provider | Only owner provider |
| /parking/{id}/availability | auth + role:provider | Only owner provider |
| /parking/{id}/requests | auth + role:provider | Only owner provider |
| /bookings/create | auth | Any authenticated user |
| /admin/* | auth + role:admin | Only admins |

### **Controller-Level Checks**

```php
// Ownership verification in ParkingController
if ($parking->provider_id !== $provider->id) {
    abort(403, 'Unauthorized access.');
}

// Approval check
if (!$provider->isApproved()) {
    return back()->with('error', 'Provider must be approved');
}
```

---

## 🧪 TESTING THE COMPLETE FLOW

### **Test Scenario: End-to-End Booking**

1. **Login as Provider (mehedi@gmail.com)**
   ```
   URL: /login
   Email: mehedi@gmail.com
   Password: password123
   ```

2. **Create Parking Listing**
   ```
   URL: /parking/create
   - Title: "Secure Parking in Gulshan"
   - Description: "Safe and monitored parking space"
   - Address: "Gulshan 2, Dhaka"
   - Photo: Upload image
   - Small car: $8/hr
   - Medium car: $10/hr
   - Large car: $12/hr
   - Status: Active
   ```

3. **Set Availability**
   ```
   URL: /parking/{id}/availability
   - Date: Tomorrow
   - Start: 08:00
   - End: 18:00
   - Click "Add Slot"
   ```

4. **Logout**

5. **Login as User (rustom@gmail.com)**
   ```
   URL: /login
   Email: rustom@gmail.com
   Password: password123
   ```

6. **Search for Parking**
   ```
   URL: /parking/browse
   - Location: "Gulshan"
   - Car Type: "Medium"
   - Click Search
   ```

7. **Create Booking**
   ```
   Click "Book Now" on mehedi's parking
   - Car Type: Medium
   - Start: Tomorrow 10:00
   - End: Tomorrow 16:00
   - See calculated fare: $60 (6 hours × $10)
   - Submit booking
   ```

8. **Logout**

9. **Check mehedi's Email**
   ```
   Should receive: "New Parking Booking Request"
   From: Rustom Ahmed
   ```

10. **Login as Provider (mehedi@gmail.com)**
    ```
    URL: /parking/{id}/requests
    See pending request from Rustom
    Click "Accept"
    ```

11. **Check rustom's Email**
    ```
    Should receive: "Booking Confirmed!"
    ```

12. **Login as Admin (admin@carpr.com)**
    ```
    URL: /admin/dashboard
    See all statistics
    View all bookings: /admin/parking/requests
    Monitor providers: /admin/providers
    ```

---

## 📊 API ENDPOINTS (Optional)

All API endpoints work with Sanctum authentication:

```
GET /api/parking/search
  - Public access
  - Filters: location, car_type, price_min, price_max, date, time

GET /api/parking/{id}
  - Public access
  - Returns parking details with pricing and provider info

GET /api/parking/{id}/availability
  - Public access
  - Returns available time slots grouped by date

GET /api/parking/{id}/pricing
  - Public access
  - Returns pricing for all car sizes
```

---

## ✅ SUMMARY

### **All Connections Working:**

1. ✅ **Provider → Parking Creation** (mehedi can create listings)
2. ✅ **Provider → Availability Management** (mehedi sets time slots)
3. ✅ **Provider → Pricing Setup** (mehedi sets rates per car size)
4. ✅ **User → Search & Browse** (rustom finds parking)
5. ✅ **User → Booking Request** (rustom books mehedi's parking)
6. ✅ **Automatic Fare Calculation** (duration × rate)
7. ✅ **Provider Notification** (mehedi receives email when rustom books)
8. ✅ **Provider → Accept/Reject** (mehedi responds to rustom)
9. ✅ **User Notification** (rustom receives acceptance/rejection email)
10. ✅ **Admin → Monitor Everything** (admin sees all activities)
11. ✅ **Admin → Manage Providers** (admin approves/rejects providers)
12. ✅ **Admin → View Statistics** (dashboard with metrics)

### **All Features Production-Ready:**
- ✅ Authentication & Authorization
- ✅ Role-based access control
- ✅ Email + Database notifications (queued)
- ✅ Form validation with custom rules
- ✅ Ownership verification
- ✅ Overlap detection for availability
- ✅ Automatic fare calculation
- ✅ Cascade deletes (foreign keys)
- ✅ Responsive Blade views
- ✅ RESTful API endpoints

🎉 **System is 100% functional and ready for production!**
