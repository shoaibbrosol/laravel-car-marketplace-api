# Post API Implementation for Client

## Overview
This document outlines the implementation of a unified Post Create/Update API for the client side with authentication.

## Database Changes

### Migration 1: `424_2025_12_03_add_contact_fields_to_posts_table.php`
Added contact and location columns to the `posts` table:
- `phone_number` (string, nullable) - Primary contact number
- `email` (string, nullable) - User's email for this post
- `show_my_number` (boolean, default: true) - Toggle to show/hide number on ad
- `registered_city_id` (foreign key to cities) - City where the car is registered

### Migration 2: `425_2025_12_03_add_model_and_battery_to_posts_table.php`
Added electric vehicle support and model flexibility:
- `model_id` (foreign key to models, nullable) - Direct link to car model
- `battery_capacity` (string, nullable) - Battery capacity for electric vehicles
- `variant_id` - Changed to nullable (was required)
- `mileage` - Changed to nullable (not required for electric vehicles)

### Post Model Updates (`app/Models/Post.php`)
- Added new fillable fields: `phone_number`, `email`, `show_my_number`, `registered_city_id`, `model_id`, `battery_capacity`
- Added cast for `show_my_number` as boolean
- Added `registeredCity()` relationship method to City model
- Added `vehicleModel()` relationship method to VehicleModel

## API Endpoint

### Store or Update Post (Single Endpoint)
**Endpoint:** `POST /api/client/v1/used-cars/posts`
**Authentication:** Required (Sanctum)
**Description:** Single endpoint that handles both create and update operations based on the presence of `post_id`

#### Create New Post
Omit `post_id` from the request body to create a new post.

**Request Body (Petrol Car):**
```json
{
  "year": 2020,
  "description": "Well maintained car",
  "price": 4500000,
  "mileage": 35000,
  "variant_id": 1,
  "model_id": 5,
  "area_id": 5,
  "registered_city_id": 3,
  "engine_type": "petrol",
  "engine_capacity": "1800cc",
  "transmission": "automatic",
  "assembly": "local",
  "fuel_type": "petrol",
  "color": "White",
  "seat_capacity": 5,
  "no_of_doors": 4,
  "phone_number": "03001234567",
  "whatsapp_no": "03001234567",
  "secondary_number": "03007654321",
  "email": "user@example.com",
  "show_my_number": true,
  "feature_media_id": 10
}
```

**Note:** The `name` field is **auto-generated** based on year, make, model, variant, and "for Sale" suffix.
Example: "2020 Honda Civic VTi for Sale"

**Request Body (Electric Car):**
```json
{
  "year": 2022,
  "description": "Excellent condition electric vehicle",
  "price": 8500000,
  "battery_capacity": "75 kWh",
  "model_id": 10,
  "area_id": 5,
  "registered_city_id": 3,
  "engine_type": "electric",
  "engine_capacity": "N/A",
  "transmission": "automatic",
  "assembly": "imported",
  "fuel_type": "electric",
  "color": "Blue",
  "seat_capacity": 5,
  "no_of_doors": 4,
  "phone_number": "03001234567",
  "email": "user@example.com",
  "show_my_number": true
}
```

**Note:** For electric vehicles:
- Use `battery_capacity` instead of `mileage`
- `mileage` is optional for electric vehicles
- `battery_capacity` is required when `engine_type` is "electric"

**Response:** `201 Created`
```json
{
  "data": {
    "id": 1,
    "reference_id": "AD-01HQXYZ...",
    "name": "Honda Civic 2020",
    "price": 4500000,
    "price_formatted": "PKR 4,500,000",
    "status": "pending",
    "phone_number": "03001234567",
    "email": "user@example.com",
    "show_my_number": true,
    "registered_city": {
      "id": 3,
      "name": "Lahore",
      "slug": "lahore"
    },
    ...
  },
  "message": "Post created successfully. It will be reviewed and activated soon."
}
```

#### Update Existing Post
Include `post_id` in the request body to update an existing post.

**Request Body:** (All fields except `post_id` are optional)
```json
{
  "post_id": 1,
  "price": 4400000,
  "mileage": 36000,
  "description": "Updated description",
  "show_my_number": false
}
```

**Response:** `200 OK`
```json
{
  "data": {
    "id": 1,
    "reference_id": "AD-01HQXYZ...",
    "price": 4400000,
    "mileage": 36000,
    "show_my_number": false,
    ...
  },
  "message": "Post updated successfully."
}
```

## Validation Rules

### Required Fields (Create)
- `name` - string, max 255
- `price` - numeric, min 0
- `area_id` - must exist in areas table
- `registered_city_id` - must exist in cities table
- `engine_type` - enum: petrol, hybrid, diesel, cng, electric
- `engine_capacity` - string
- `transmission` - enum: automatic, manual, semi-automatic
- `assembly` - enum: local, imported
- `fuel_type` - enum: petrol, diesel, cng, electric
- `color` - string
- `phone_number` - string, max 20

### Conditionally Required Fields
- `mileage` - integer, min 0 (required for non-electric vehicles, nullable for electric)
- `battery_capacity` - string (required for electric vehicles, nullable for others)

### Optional/Nullable Fields
- `variant_id` - must exist in variants table (nullable)
- `model_id` - must exist in models table (nullable)
- `description` - string
- `seat_capacity` - enum: 2, 4, 5, 7, 8
- `no_of_doors` - enum: 2, 3, 4, 5
- `whatsapp_no` - string (defaults to phone_number if not provided)
- `secondary_number` - string
- `email` - valid email
- `show_my_number` - boolean (defaults to true)
- `feature_media_id` - must exist in media table

### Electric Vehicle Rules
When `engine_type` is "electric":
- `battery_capacity` is **required**
- `mileage` becomes **optional**

When `engine_type` is NOT "electric":
- `mileage` is **required**
- `battery_capacity` is **optional**

## Features

1. **Auto-populated Fields:**
   - `user_id` - Set from authenticated user
   - `whatsapp_no` - Defaults to `phone_number` if not provided
   - `reference_id` - Auto-generated (AD-ULID format)
   - `slug` - Auto-generated from name
   - `status` - Set to 'pending' for new posts
   - `ad_type` - Set to 'normal' for new posts
   - `post_expiry_date` - Set to 30 days from creation
   - `feature_expiry_date` - Set to 30 days from creation

2. **Authorization:**
   - Update requests verify that the authenticated user owns the post
   - Unauthorized update attempts return 403 Forbidden

3. **Data Relationships:**
   - Post returns related data: variant > model > make, area > city > province, registered city, user, feature media

## Files Created/Modified

### Created:
1. **Migrations:**
   - `database/migrations/V1/424_2025_12_03_add_contact_fields_to_posts_table.php`
   - `database/migrations/V1/425_2025_12_03_add_model_and_battery_to_posts_table.php`
2. **Request:** `app/Http/Requests/Client/v1/UsedCars/StoreOrUpdatePostRequest.php`
3. **Controller:** `app/Http/Controllers/Client/v1/UsedCars/StoreOrUpdateController.php`
4. **Resource:** `app/Http/Resources/Client/v1/UsedCars/PostResource.php`

### Modified:
1. **Model:** `app/Models/Post.php` - Added new fillable fields and relationships
2. **Routes:** `routes/api/Client/v1/used-cars.php` - Added single POST endpoint

## Next Steps

1. Run migration: `php artisan migrate`
2. Test the endpoints with Postman/API client
3. Ensure Sanctum authentication is configured
4. Add media upload functionality if needed
5. Implement post listing endpoint for user's own posts
