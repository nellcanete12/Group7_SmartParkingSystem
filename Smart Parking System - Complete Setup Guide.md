# Smart Parking System - Complete Setup Guide

## Project Overview

The **Smart Parking System** is a comprehensive IoT-based parking management solution that combines Arduino hardware with a Laravel PHP backend. It provides real-time parking slot monitoring, automatic gate control, and an elegant admin dashboard for management.

### Key Features

- **Real-time Monitoring**: Live status of 6 parking slots (numbered 1-6)
- **Automatic Gate Control**: Servo motor activation via ultrasonic sensor detection
- **Sensor Integration**: 1 ultrasonic sensor for gate + 4 IR sensors for slot occupancy
- **Admin Dashboard**: Beautiful Blade-based interface with Tailwind CSS styling
- **Event Logging**: Complete history of entry/exit events with timestamps
- **Role-Based Access**: Admin-only dashboard with authentication
- **RESTful API**: Secure API endpoints for Arduino device communication
- **Device Token Authentication**: Secure Arduino API token-based authentication

---

## Hardware Requirements

| Component | Quantity | Purpose |
|-----------|----------|---------|
| Arduino UNO | 1 | Main microcontroller |
| Ultrasonic Sensor (HC-SR04) | 1 | Gate vehicle detection |
| IR Sensors | 4 | Parking slot occupancy detection |
| Servo Motor | 1 | Gate control mechanism |
| Breadboard | 1 | Circuit assembly |
| Jumper Wires | Multiple | Connections |
| Power Supply | 5V | Sensors and servo power |

### Pin Configuration

```
Arduino UNO Pin Mapping:
- Pin 9:  Ultrasonic TRIG
- Pin 10: Ultrasonic ECHO
- Pin 11: Servo Motor Signal
- A0-A3:  IR Sensors (Slots 1-4)
- GND:    Ground (all components)
- 5V:     Power (all components)
```

---

## Software Requirements

- **PHP**: 8.1 or higher
- **Composer**: Latest version
- **MySQL**: 5.7 or higher
- **Node.js**: 16 or higher (for frontend assets)
- **Arduino IDE**: Latest version

---

## Installation Steps

### 1. Clone and Setup Laravel Project

```bash
# Clone the repository
git clone <repository-url>
cd smart-parking-system

# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env
# Update: DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD
```

### 2. Database Setup

```bash
# Run migrations to create tables
php artisan migrate

# Seed initial data (6 parking slots + device token)
php artisan db:seed
```

This will create:
- 6 parking slots (numbered 1-6, all initially available)
- 1 device token for Arduino authentication
- Required database tables

### 3. Create Admin User

```bash
# Create admin user (interactive)
php artisan tinker

# In the Tinker shell, run:
$user = new App\Models\User();
$user->name = 'Admin User';
$user->email = 'learnwithja00@gmail.com';
$user->password = Hash::make('learnwithja');
$user->role = 'admin';
$user->save();

# Type: exit
```

### 4. Arduino Setup

#### 4.1 Install Arduino IDE
- Download from: https://www.arduino.cc/en/software
- Install and launch Arduino IDE

#### 4.2 Install Required Libraries

In Arduino IDE, go to **Sketch → Include Library → Manage Libraries** and install:
- `WiFi` (built-in)
- `HTTPClient` (built-in)
- `ArduinoJson` by Benoit Blanchon
- `Servo` (built-in)

#### 4.3 Configure Arduino Sketch

Open the Arduino sketch file and update these values:

```cpp
// WiFi credentials
const char* ssid = "YOUR_WIFI_SSID";
const char* password = "YOUR_WIFI_PASSWORD";

// Server configuration
const char* serverUrl = "http://your-domain.com/api/arduino/sensor-data";
const char* deviceToken = "YOUR_DEVICE_TOKEN";  // Get from database
```

#### 4.4 Get Device Token

```bash
# In Laravel project, get the device token:
php artisan tinker

# Run:
App\Models\DeviceToken::first()->token

# Copy this token and paste into Arduino sketch
```

#### 4.5 Upload Sketch to Arduino

1. Connect Arduino UNO to computer via USB
2. In Arduino IDE: **Tools → Board → Arduino UNO**
3. **Tools → Port → Select COM port**
4. Click **Upload** button
5. Wait for "Done uploading" message

### 5. Hardware Assembly

#### 5.1 Ultrasonic Sensor Connection
```
HC-SR04 → Arduino UNO
VCC     → 5V
GND     → GND
TRIG    → Pin 9
ECHO    → Pin 10
```

#### 5.2 IR Sensors Connection
```
IR Sensor 1 → A0
IR Sensor 2 → A1
IR Sensor 3 → A2
IR Sensor 4 → A3
All GND     → GND
All VCC     → 5V
```

#### 5.3 Servo Motor Connection
```
Servo Motor → Arduino UNO
Signal      → Pin 11
Power (Red) → 5V
Ground (Blk)→ GND
```

### 6. Run Laravel Development Server

```bash
# Start the development server
php artisan serve

# Server will run at: http://localhost:8000
```

### 7. Access Dashboard

1. Open browser and go to: `http://localhost:8000/dashboard`
2. Login with admin credentials created in Step 3
3. You should see the parking dashboard with 6 slots

---

## System Architecture

### Database Schema

```
users
├── id (primary key)
├── name
├── email
├── password
├── role (admin/user)
└── timestamps

parking_slots
├── id (primary key)
├── slot_number (1-6, unique)
├── status (available/occupied)
├── last_updated
└── timestamps

parking_events
├── id (primary key)
├── slot_number
├── event_type (entry/exit)
├── timestamp
├── sensor_value
└── timestamps

device_tokens
├── id (primary key)
├── token (unique)
├── device_name
├── is_active
├── last_used
└── timestamps

admin_logs
├── id (primary key)
├── admin_id (foreign key → users)
├── action
├── details
├── timestamp
└── timestamps
```

### API Endpoints

#### Arduino Sensor Data Endpoint
```
POST /api/arduino/sensor-data
Headers:
  - Content-Type: application/json
  - X-Device-Token: <device_token>

Request Body:
{
  "ultrasonic_distance": 15.5,
  "ir_sensors": [450, 520, 480, 510]
}

Response:
{
  "success": true,
  "message": "Sensor data processed",
  "gate_command": "OPEN",
  "servo_angle": 90,
  "parking_status": {
    "total_slots": 6,
    "occupied_slots": 2,
    "available_slots": 4,
    "occupancy_rate": 33.33,
    "slots": [...]
  }
}
```

#### Get Parking Status
```
GET /api/arduino/status
Headers:
  - X-Device-Token: <device_token>

Response:
{
  "total_slots": 6,
  "occupied_slots": 2,
  "available_slots": 4,
  "occupancy_rate": 33.33,
  "slots": [...]
}
```

### Web Routes

```
GET  /dashboard                    - Dashboard home
GET  /dashboard/history            - Parking events history
GET  /dashboard/documentation      - Setup guide & Arduino sketch
GET  /dashboard/statistics         - Real-time statistics (AJAX)

PUT  /api/parking-slots/{slot}     - Update slot status
POST /api/parking-slots/reset-all  - Reset all slots
POST /api/parking-slots/{slot}/reset - Reset single slot
GET  /api/parking-events           - Get parking events
GET  /api/parking-events/slot/{slot} - Get slot history
```

---

## Sensor Configuration

### Ultrasonic Sensor (HC-SR04)

**Purpose**: Detect vehicle at gate entrance

**Threshold**: Distance < 20cm indicates vehicle detected

**Operation**:
1. Sends ultrasonic pulse from TRIG pin
2. Measures echo time on ECHO pin
3. Calculates distance: distance = (time × 0.034) / 2
4. If distance < 20cm, gate opens (servo to 90°)
5. If distance ≥ 20cm, gate closes (servo to 0°)

### IR Sensors (4x)

**Purpose**: Detect vehicle presence in parking slots 1-4

**Threshold**: Analog value > 500 indicates occupied

**Operation**:
1. Reads analog values from A0-A3
2. If value > 500, slot is marked as occupied
3. If value ≤ 500, slot is marked as available
4. Status changes are logged as entry/exit events

---

## Testing the System

### 1. Test Arduino Connection

```bash
# In Laravel project
php artisan tinker

# Check device token
App\Models\DeviceToken::all();

# Check if Arduino is sending data
App\Models\ParkingEvent::latest()->first();
```

### 2. Test Dashboard

1. Go to http://localhost:8000/dashboard
2. Verify 6 parking slots are displayed
3. Check real-time statistics update
4. Test slot status updates

### 3. Test Arduino API

```bash
# Test sensor data submission
curl -X POST http://localhost:8000/api/arduino/sensor-data \
  -H "Content-Type: application/json" \
  -H "X-Device-Token: YOUR_DEVICE_TOKEN" \
  -d '{
    "ultrasonic_distance": 15,
    "ir_sensors": [450, 520, 480, 510]
  }'
```

### 4. Test Gate Control

1. Place object < 20cm from ultrasonic sensor
2. Verify servo motor rotates to 90° (open)
3. Remove object
4. Verify servo motor rotates to 0° (close)

---

## Troubleshooting

### Arduino Not Connecting to WiFi

**Solution**:
- Verify SSID and password are correct
- Check WiFi network is 2.4GHz (not 5GHz)
- Restart Arduino and WiFi router
- Check serial monitor for connection status

### Sensor Data Not Received

**Solution**:
- Verify device token is correct
- Check server URL is accessible
- Verify API endpoint is responding
- Check Arduino serial monitor for HTTP errors

### Dashboard Not Loading

**Solution**:
- Verify Laravel server is running
- Check database connection in .env
- Run migrations: `php artisan migrate`
- Clear cache: `php artisan cache:clear`

### Slots Not Updating

**Solution**:
- Verify IR sensor connections
- Check sensor threshold values
- Test sensors with multimeter
- Verify Arduino is sending data

---

## Security Notes

1. **Device Token**: Keep the Arduino device token secure, change it regularly
2. **Admin Credentials**: Use strong passwords for admin accounts
3. **API Authentication**: All Arduino endpoints require valid device token
4. **HTTPS**: Use HTTPS in production environment
5. **Database**: Regularly backup database
6. **Logs**: Monitor admin logs for suspicious activity

---

## Maintenance

### Regular Tasks

- **Daily**: Monitor dashboard for anomalies
- **Weekly**: Review parking events and admin logs
- **Monthly**: Check sensor calibration
- **Quarterly**: Update Arduino firmware and libraries
- **Annually**: Replace batteries/power supplies if needed

### Sensor Calibration

**Ultrasonic Sensor**:
- Test with known distances
- Adjust threshold if needed (currently 20cm)

**IR Sensors**:
- Calibrate threshold for different lighting conditions
- Adjust threshold value (currently 500) as needed

---

## Support & Documentation

- **Arduino IDE**: https://www.arduino.cc/
- **Laravel Documentation**: https://laravel.com/docs
- **HC-SR04 Datasheet**: Available online
- **Servo Motor Guide**: Standard PWM servo documentation

---

## Project Structure

```
smart-parking-system/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── ArduinoController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── ParkingSlotController.php
│   │   │   └── ParkingEventController.php
│   │   └── Middleware/
│   │       ├── AdminMiddleware.php
│   │       └── DeviceTokenMiddleware.php
│   └── Models/
│       ├── User.php
│       ├── ParkingSlot.php
│       ├── ParkingEvent.php
│       ├── DeviceToken.php
│       └── AdminLog.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── layouts/app.blade.php
│       └── dashboard/
│           ├── index.blade.php
│           ├── history.blade.php
│           └── documentation.blade.php
├── routes/
│   ├── web.php
│   └── api.php
├── SETUP_GUIDE.md (this file)
└── README.md
```

---

## License

This project is provided as-is for educational and commercial use.

---

## Version History

- **v1.0.0** (2026-04-17): Initial release with full feature set

---

**Last Updated**: April 17, 2026

For questions or issues, refer to the documentation page in the admin dashboard.
