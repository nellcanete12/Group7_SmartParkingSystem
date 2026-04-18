@extends('layouts.app')

@section('title', 'Documentation - Smart Parking System')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div>
        <h1 class="text-4xl font-bold text-gray-900">Documentation & Setup Guide</h1>
        <p class="text-gray-600 mt-2">Complete project structure, Arduino sketch, and implementation guide</p>
    </div>

    <!-- Tabs Navigation -->
    <div class="bg-white rounded-lg shadow-md border-b border-gray-200">
        <div class="flex space-x-1 p-4">
            <button onclick="showTab('overview')" class="tab-btn active px-6 py-2 rounded-t-lg font-semibold text-gray-700 hover:bg-gray-50 border-b-2 border-blue-500">
                <i class="fas fa-book mr-2"></i>Overview
            </button>
            <button onclick="showTab('structure')" class="tab-btn px-6 py-2 rounded-t-lg font-semibold text-gray-700 hover:bg-gray-50">
                <i class="fas fa-folder-tree mr-2"></i>Project Structure
            </button>
            <button onclick="showTab('arduino')" class="tab-btn px-6 py-2 rounded-t-lg font-semibold text-gray-700 hover:bg-gray-50">
                <i class="fas fa-microchip mr-2"></i>Arduino Sketch
            </button>
            <button onclick="showTab('setup')" class="tab-btn px-6 py-2 rounded-t-lg font-semibold text-gray-700 hover:bg-gray-50">
                <i class="fas fa-cog mr-2"></i>Setup Guide
            </button>
        </div>
    </div>

    <!-- Tab Content -->
    <div id="overview" class="tab-content bg-white rounded-lg shadow-md p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Project Overview</h2>
        <div class="space-y-4 text-gray-700">
            <p>The Smart Parking System is an intelligent vehicle detection and parking management solution that combines Arduino hardware with a Laravel-based web application. The system automatically detects vehicle presence using ultrasonic and infrared sensors, manages gate access, and provides real-time parking status monitoring.</p>

            <h3 class="text-xl font-semibold text-gray-800 mt-6">Key Features</h3>
            <ul class="list-disc list-inside space-y-2 text-gray-700">
                <li><strong>Real-time Monitoring:</strong> Live parking slot status (6 slots total)</li>
                <li><strong>Automatic Gate Control:</strong> Servo motor activation for vehicle entry/exit</li>
                <li><strong>Sensor Integration:</strong> Ultrasonic sensor for gate detection, 4 IR sensors for slot occupancy</li>
                <li><strong>Admin Dashboard:</strong> Elegant Blade-based interface for management</li>
                <li><strong>Event Logging:</strong> Complete history of all entry/exit events</li>
                <li><strong>Role-Based Access:</strong> Admin-only dashboard access with authentication</li>
                <li><strong>API Integration:</strong> RESTful API for Arduino device communication</li>
            </ul>

            <h3 class="text-xl font-semibold text-gray-800 mt-6">Hardware Components</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <p class="font-semibold text-blue-900">Arduino UNO</p>
                    <p class="text-sm text-blue-700 mt-1">Microcontroller for sensor management and API communication</p>
                </div>
                <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <p class="font-semibold text-blue-900">Ultrasonic Sensor (HC-SR04)</p>
                    <p class="text-sm text-blue-700 mt-1">Detects vehicle at gate entrance (distance < 20cm)</p>
                </div>
                <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <p class="font-semibold text-blue-900">IR Sensors (4x)</p>
                    <p class="text-sm text-blue-700 mt-1">Detect vehicle presence in parking slots 1-4</p>
                </div>
                <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <p class="font-semibold text-blue-900">Servo Motor</p>
                    <p class="text-sm text-blue-700 mt-1">Controls gate opening/closing mechanism</p>
                </div>
            </div>
        </div>
    </div>

    <div id="structure" class="tab-content hidden bg-white rounded-lg shadow-md p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Project Structure</h2>
        <div class="bg-gray-900 text-gray-100 p-6 rounded-lg font-mono text-sm overflow-x-auto">
            <pre>smart-parking-system/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── ArduinoController.php       # Handles sensor data
│   │   │   ├── DashboardController.php     # Dashboard views
│   │   │   ├── ParkingSlotController.php   # Slot management
│   │   │   └── ParkingEventController.php  # Event logging
│   │   └── Middleware/
│   │       ├── AdminMiddleware.php         # Admin access control
│   │       └── DeviceTokenMiddleware.php   # Arduino authentication
│   └── Models/
│       ├── User.php                        # User model with admin role
│       ├── ParkingSlot.php                 # Parking slot model
│       ├── ParkingEvent.php                # Event logging model
│       ├── DeviceToken.php                 # Arduino API token
│       └── AdminLog.php                    # Admin action logs
├── database/
│   └── migrations/
│       ├── create_parking_slots_table.php
│       ├── create_parking_events_table.php
│       ├── create_device_tokens_table.php
│       └── create_admin_logs_table.php
├── resources/
│   └── views/
│       ├── layouts/app.blade.php           # Main layout
│       └── dashboard/
│           ├── index.blade.php             # Dashboard home
│           ├── history.blade.php           # Event history
│           └── documentation.blade.php     # This page
├── routes/
│   ├── web.php                             # Web routes
│   └── api.php                             # API routes
└── arduino/
    └── smart_parking_sketch.ino            # Arduino code

Database Tables:
- users (with role: admin/user)
- parking_slots (6 slots, 1-6)
- parking_events (entry/exit logs)
- device_tokens (Arduino API auth)
- admin_logs (admin actions)</pre>
        </div>
    </div>

    <div id="arduino" class="tab-content hidden bg-white rounded-lg shadow-md p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Arduino Sketch Code</h2>
        <p class="text-gray-600 mb-4">Complete Arduino code for sensor integration and API communication</p>

        <div class="bg-gray-900 text-gray-100 p-6 rounded-lg font-mono text-xs overflow-x-auto max-h-96 overflow-y-auto">
            <pre>#include &lt;WiFi.h&gt;
#include &lt;HTTPClient.h&gt;
#include &lt;ArduinoJson.h&gt;

// WiFi credentials
const char* ssid = "YOUR_SSID";
const char* password = "YOUR_PASSWORD";

// Server configuration
const char* serverUrl = "http://your-domain.com/api/arduino/sensor-data";
const char* deviceToken = "YOUR_DEVICE_TOKEN";

// Pin definitions
const int TRIG_PIN = 9;
const int ECHO_PIN = 10;
const int SERVO_PIN = 11;
const int IR_PINS[4] = {A0, A1, A2, A3};

// Servo library
#include &lt;Servo.h&gt;
Servo gateServo;

void setup() {
    Serial.begin(9600);
    
    // Initialize pins
    pinMode(TRIG_PIN, OUTPUT);
    pinMode(ECHO_PIN, INPUT);
    pinMode(SERVO_PIN, OUTPUT);
    for (int i = 0; i &lt; 4; i++) {
        pinMode(IR_PINS[i], INPUT);
    }
    
    // Attach servo
    gateServo.attach(SERVO_PIN);
    gateServo.write(0); // Close gate
    
    // Connect to WiFi
    connectToWiFi();
}

void loop() {
    if (WiFi.status() == WL_CONNECTED) {
        // Read sensors
        float distance = readUltrasonicSensor();
        int irValues[4];
        for (int i = 0; i &lt; 4; i++) {
            irValues[i] = analogRead(IR_PINS[i]);
        }
        
        // Send data to server
        sendSensorData(distance, irValues);
        
        delay(1000); // Send data every second
    } else {
        connectToWiFi();
    }
}

float readUltrasonicSensor() {
    digitalWrite(TRIG_PIN, LOW);
    delayMicroseconds(2);
    digitalWrite(TRIG_PIN, HIGH);
    delayMicroseconds(10);
    digitalWrite(TRIG_PIN, LOW);
    
    long duration = pulseIn(ECHO_PIN, HIGH);
    float distance = (duration * 0.034) / 2;
    return distance;
}

void sendSensorData(float distance, int irValues[]) {
    HTTPClient http;
    http.begin(serverUrl);
    http.addHeader("Content-Type", "application/json");
    http.addHeader("X-Device-Token", deviceToken);
    
    // Create JSON payload
    StaticJsonDocument&lt;200&gt; doc;
    doc["ultrasonic_distance"] = distance;
    JsonArray irArray = doc.createNestedArray("ir_sensors");
    for (int i = 0; i &lt; 4; i++) {
        irArray.add(irValues[i]);
    }
    
    String payload;
    serializeJson(doc, payload);
    
    int httpCode = http.POST(payload);
    
    if (httpCode == 200) {
        String response = http.getString();
        
        // Parse response and control gate
        StaticJsonDocument&lt;200&gt; responseDoc;
        deserializeJson(responseDoc, response);
        
        const char* gateCommand = responseDoc["gate_command"];
        int servoAngle = responseDoc["servo_angle"];
        
        gateServo.write(servoAngle);
        Serial.println("Gate: " + String(gateCommand));
    } else {
        Serial.println("HTTP Error: " + String(httpCode));
    }
    
    http.end();
}

void connectToWiFi() {
    Serial.println("Connecting to WiFi...");
    WiFi.begin(ssid, password);
    
    int attempts = 0;
    while (WiFi.status() != WL_CONNECTED && attempts &lt; 20) {
        delay(500);
        Serial.print(".");
        attempts++;
    }
    
    if (WiFi.status() == WL_CONNECTED) {
        Serial.println("\nWiFi connected!");
        Serial.println(WiFi.localIP());
    }
}</pre>
        </div>

        <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
            <p class="text-sm text-yellow-800"><strong>Note:</strong> Replace WiFi credentials, server URL, and device token with your actual values.</p>
        </div>

        <button onclick="downloadArduinoSketch()" class="mt-4 px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition flex items-center space-x-2">
            <i class="fas fa-download"></i>
            <span>Download Arduino Sketch</span>
        </button>
    </div>

    <div id="setup" class="tab-content hidden bg-white rounded-lg shadow-md p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Step-by-Step Setup Guide</h2>

        <div class="space-y-6">
            <div class="border-l-4 border-blue-500 pl-6 py-4">
                <h3 class="text-lg font-semibold text-gray-900">1. Hardware Assembly</h3>
                <ul class="list-disc list-inside space-y-2 text-gray-700 mt-2">
                    <li>Connect Ultrasonic Sensor: TRIG → Pin 9, ECHO → Pin 10</li>
                    <li>Connect IR Sensors: A0, A1, A2, A3 (for slots 1-4)</li>
                    <li>Connect Servo Motor: Signal → Pin 11, Power → 5V, GND → GND</li>
                    <li>Ensure proper power supply (5V for sensors and servo)</li>
                </ul>
            </div>

            <div class="border-l-4 border-green-500 pl-6 py-4">
                <h3 class="text-lg font-semibold text-gray-900">2. Arduino Configuration</h3>
                <ul class="list-disc list-inside space-y-2 text-gray-700 mt-2">
                    <li>Install Arduino IDE from arduino.cc</li>
                    <li>Install required libraries: WiFi, HTTPClient, ArduinoJson, Servo</li>
                    <li>Update WiFi SSID and password in the sketch</li>
                    <li>Update server URL to your domain</li>
                    <li>Update device token (generate from admin panel)</li>
                    <li>Upload sketch to Arduino UNO</li>
                </ul>
            </div>

            <div class="border-l-4 border-purple-500 pl-6 py-4">
                <h3 class="text-lg font-semibold text-gray-900">3. Laravel Setup</h3>
                <ul class="list-disc list-inside space-y-2 text-gray-700 mt-2">
                    <li>Clone repository: <code class="bg-gray-100 px-2 py-1 rounded">git clone &lt;repo-url&gt;</code></li>
                    <li>Install dependencies: <code class="bg-gray-100 px-2 py-1 rounded">composer install</code></li>
                    <li>Copy .env.example to .env</li>
                    <li>Generate app key: <code class="bg-gray-100 px-2 py-1 rounded">php artisan key:generate</code></li>
                    <li>Configure database in .env</li>
                    <li>Run migrations: <code class="bg-gray-100 px-2 py-1 rounded">php artisan migrate</code></li>
                    <li>Seed initial data: <code class="bg-gray-100 px-2 py-1 rounded">php artisan db:seed</code></li>
                </ul>
            </div>

            <div class="border-l-4 border-red-500 pl-6 py-4">
                <h3 class="text-lg font-semibold text-gray-900">4. Database Initialization</h3>
                <ul class="list-disc list-inside space-y-2 text-gray-700 mt-2">
                    <li>Create 6 parking slots (1-6) with available status</li>
                    <li>Generate device token for Arduino authentication</li>
                    <li>Create admin user account</li>
                    <li>Verify all tables are created correctly</li>
                </ul>
            </div>

            <div class="border-l-4 border-yellow-500 pl-6 py-4">
                <h3 class="text-lg font-semibold text-gray-900">5. Running the System</h3>
                <ul class="list-disc list-inside space-y-2 text-gray-700 mt-2">
                    <li>Start Laravel development server: <code class="bg-gray-100 px-2 py-1 rounded">php artisan serve</code></li>
                    <li>Access dashboard at: <code class="bg-gray-100 px-2 py-1 rounded">http://localhost:8000/dashboard</code></li>
                    <li>Power on Arduino and verify WiFi connection</li>
                    <li>Monitor sensor data in real-time on dashboard</li>
                    <li>Test gate control and slot status updates</li>
                </ul>
            </div>

            <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                <p class="text-sm text-green-800"><strong>Success!</strong> Your Smart Parking System is now operational. Monitor the dashboard for real-time updates and manage parking slots as needed.</p>
            </div>
        </div>
    </div>
</div>

<style>
    .tab-btn {
        border-bottom: 2px solid transparent;
        transition: all 0.3s ease;
    }
    .tab-btn.active {
        border-bottom-color: #3b82f6;
        color: #1f2937;
    }
    .tab-content {
        animation: fadeIn 0.3s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
</style>

@endsection

@section('scripts')
<script>
function showTab(tabName) {
    // Hide all tabs
    const tabs = document.querySelectorAll('.tab-content');
    tabs.forEach(tab => tab.classList.add('hidden'));
    
    // Remove active class from all buttons
    const buttons = document.querySelectorAll('.tab-btn');
    buttons.forEach(btn => btn.classList.remove('active'));
    
    // Show selected tab
    document.getElementById(tabName).classList.remove('hidden');
    
    // Add active class to clicked button
    event.target.closest('.tab-btn').classList.add('active');
}

function downloadArduinoSketch() {
    const sketch = `#include <WiFi.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>
#include <Servo.h>

const char* ssid = "YOUR_SSID";
const char* password = "YOUR_PASSWORD";
const char* serverUrl = "http://your-domain.com/api/arduino/sensor-data";
const char* deviceToken = "YOUR_DEVICE_TOKEN";

const int TRIG_PIN = 9;
const int ECHO_PIN = 10;
const int SERVO_PIN = 11;
const int IR_PINS[4] = {A0, A1, A2, A3};

Servo gateServo;

void setup() {
    Serial.begin(9600);
    pinMode(TRIG_PIN, OUTPUT);
    pinMode(ECHO_PIN, INPUT);
    pinMode(SERVO_PIN, OUTPUT);
    for (int i = 0; i < 4; i++) {
        pinMode(IR_PINS[i], INPUT);
    }
    gateServo.attach(SERVO_PIN);
    gateServo.write(0);
    connectToWiFi();
}

void loop() {
    if (WiFi.status() == WL_CONNECTED) {
        float distance = readUltrasonicSensor();
        int irValues[4];
        for (int i = 0; i < 4; i++) {
            irValues[i] = analogRead(IR_PINS[i]);
        }
        sendSensorData(distance, irValues);
        delay(1000);
    } else {
        connectToWiFi();
    }
}

float readUltrasonicSensor() {
    digitalWrite(TRIG_PIN, LOW);
    delayMicroseconds(2);
    digitalWrite(TRIG_PIN, HIGH);
    delayMicroseconds(10);
    digitalWrite(TRIG_PIN, LOW);
    long duration = pulseIn(ECHO_PIN, HIGH);
    return (duration * 0.034) / 2;
}

void sendSensorData(float distance, int irValues[]) {
    HTTPClient http;
    http.begin(serverUrl);
    http.addHeader("Content-Type", "application/json");
    http.addHeader("X-Device-Token", deviceToken);
    
    StaticJsonDocument<200> doc;
    doc["ultrasonic_distance"] = distance;
    JsonArray irArray = doc.createNestedArray("ir_sensors");
    for (int i = 0; i < 4; i++) {
        irArray.add(irValues[i]);
    }
    
    String payload;
    serializeJson(doc, payload);
    int httpCode = http.POST(payload);
    
    if (httpCode == 200) {
        String response = http.getString();
        StaticJsonDocument<200> responseDoc;
        deserializeJson(responseDoc, response);
        int servoAngle = responseDoc["servo_angle"];
        gateServo.write(servoAngle);
    }
    http.end();
}

void connectToWiFi() {
    Serial.println("Connecting to WiFi...");
    WiFi.begin(ssid, password);
    int attempts = 0;
    while (WiFi.status() != WL_CONNECTED && attempts < 20) {
        delay(500);
        Serial.print(".");
        attempts++;
    }
    if (WiFi.status() == WL_CONNECTED) {
        Serial.println("\\nWiFi connected!");
    }
}`;

    const element = document.createElement('a');
    element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(sketch));
    element.setAttribute('download', 'smart_parking_sketch.ino');
    element.style.display = 'none';
    document.body.appendChild(element);
    element.click();
    document.body.removeChild(element);
}
</script>
@endsection
