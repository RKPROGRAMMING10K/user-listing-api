# User Listing API

A simple, professional RESTful API built with PHP and MySQL for user management operations. Designed to be consumed by Flutter mobile applications with full CRUD functionality.

## 🎯 Features

- ✅ **GET** - List all users with optional status filtering
- ✅ **POST** - Create new users with validation
- ✅ **DELETE** - Remove users permanently
- ✅ RESTful design with proper HTTP methods and status codes
- ✅ JSON responses with standardized format
- ✅ CORS enabled for cross-origin requests
- ✅ Input validation and error handling
- ✅ Prepared statements for SQL injection prevention

## 📋 Table of Contents

- [System Requirements](#system-requirements)
- [Installation](#installation)
  - [Linux (Ubuntu/Debian)](#linux-ubuntudebian)
  - [macOS](#macos)
  - [Windows](#windows)
- [Database Setup](#database-setup)
- [Running the Server](#running-the-server)
- [API Endpoints](#api-endpoints)
- [Testing the API](#testing-the-api)
- [Flutter Integration](#flutter-integration)
- [Project Structure](#project-structure)
- [Troubleshooting](#troubleshooting)

## 🔧 System Requirements

- **PHP**: 7.4 or higher (PHP 8.x recommended)
- **MySQL**: 5.7 or higher (or MariaDB 10.2+)
- **Required PHP Extensions**: PDO, PDO_MySQL, JSON, mbstring

## 📦 Installation

### Linux (Ubuntu/Debian)

#### 1. Install PHP and MySQL

```bash
# Update package list
sudo apt update

# Install PHP and required extensions
sudo apt install -y php php-mysql php-mbstring php-json php-cli

# Install MySQL server
sudo apt install -y mysql-server

# Verify installations
php -v
mysql --version
```

#### 2. Clone/Download the Project

```bash
# Clone from GitHub
git clone https://github.com/yourusername/user-listing-api.git
cd user-listing-api

# Or if you downloaded as ZIP
unzip user-listing-api.zip
cd user-listing-api
```

#### 3. Configure MySQL

```bash
# Start MySQL service
sudo systemctl start mysql
sudo systemctl enable mysql

# Allow root access without password for local development
sudo mysql -e "ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY ''; FLUSH PRIVILEGES;"
```

#### 4. Import Database

```bash
# Import the schema
sudo mysql < database/schema.sql

# Verify the database
sudo mysql -e "USE user_api_db; SELECT COUNT(*) FROM users;"
```

---

### macOS

#### 1. Install Homebrew (if not installed)

```bash
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
```

#### 2. Install PHP and MySQL

```bash
# Install PHP
brew install php

# Install MySQL
brew install mysql

# Start MySQL service
brew services start mysql

# Verify installations
php -v
mysql --version
```

#### 3. Clone/Download the Project

```bash
# Clone from GitHub
git clone https://github.com/yourusername/user-listing-api.git
cd user-listing-api

# Or if you downloaded as ZIP
unzip user-listing-api.zip
cd user-listing-api
```

#### 4. Configure MySQL

```bash
# Secure MySQL installation (optional for development)
mysql_secure_installation

# Set root password to empty for local development
mysql -u root -e "ALTER USER 'root'@'localhost' IDENTIFIED BY ''; FLUSH PRIVILEGES;"
```

#### 5. Import Database

```bash
# Import the schema
mysql -u root < database/schema.sql

# Verify the database
mysql -u root -e "USE user_api_db; SELECT COUNT(*) FROM users;"
```

---

### Windows

#### 1. Install PHP

**Option A: Using Chocolatey (Recommended)**

```cmd
# Install Chocolatey (run as Administrator)
@"%SystemRoot%\System32\WindowsPowerShell\v1.0\powershell.exe" -NoProfile -InputFormat None -ExecutionPolicy Bypass -Command "iex ((New-Object System.Net.WebClient).DownloadString('https://chocolatey.org/install.ps1'))" && SET "PATH=%PATH%;%ALLUSERSPROFILE%\chocolatey\bin"

# Install PHP
choco install php -y

# Verify installation
php -v
```

**Option B: Manual Installation**

1. Download PHP from [https://windows.php.net/download/](https://windows.php.net/download/)
2. Extract to `C:\php`
3. Add `C:\php` to your system PATH
4. Copy `php.ini-development` to `php.ini`
5. Enable extensions in `php.ini`:
   ```ini
   extension=pdo_mysql
   extension=mbstring
   extension=json
   ```

#### 2. Install MySQL

**Option A: Using Chocolatey**

```cmd
choco install mysql -y
```

**Option B: Manual Installation**

1. Download MySQL Installer from [https://dev.mysql.com/downloads/installer/](https://dev.mysql.com/downloads/installer/)
2. Run installer and select "Developer Default"
3. Follow the installation wizard
4. Set root password (or leave empty for development)

#### 3. Download the Project

```cmd
# Clone from GitHub
git clone https://github.com/yourusername/user-listing-api.git
cd user-listing-api

# Or download ZIP and extract
cd user-listing-api
```

#### 4. Configure MySQL

```cmd
# Start MySQL service
net start MySQL80

# Configure root user (if needed)
mysql -u root -e "ALTER USER 'root'@'localhost' IDENTIFIED BY ''; FLUSH PRIVILEGES;"
```

#### 5. Import Database

```cmd
# Import the schema
mysql -u root < database\schema.sql

# Verify the database
mysql -u root -e "USE user_api_db; SELECT COUNT(*) FROM users;"
```

---

## 🗄️ Database Setup

The database schema includes a `users` table with the following structure:

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Primary key, auto-increment |
| name | VARCHAR(100) | User's full name |
| email | VARCHAR(100) | User's email (unique) |
| role | VARCHAR(50) | User role (admin, user, moderator) |
| status | ENUM | User status (active, inactive, pending) |
| created_at | TIMESTAMP | Creation timestamp |
| updated_at | TIMESTAMP | Last update timestamp |

The schema includes 10 sample users for testing.

### Manual Database Configuration

If you need to customize database credentials, edit `config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'user_api_db');
define('DB_USER', 'root');
define('DB_PASS', ''); // Your MySQL password
```

---

## 🚀 Running the Server

### Start the PHP Development Server

#### Linux/macOS

```bash
cd /path/to/user-listing-api
php -S localhost:8000
```

#### Windows

```cmd
cd C:\path\to\user-listing-api
php -S localhost:8000
```

You should see:
```
PHP 8.x Development Server (http://localhost:8000) started
```

### Access the API

Open your browser and navigate to:
- **API Info**: [http://localhost:8000/](http://localhost:8000/)
- **Get Users**: [http://localhost:8000/api/users.php](http://localhost:8000/api/users.php)

---

## 📡 API Endpoints

### 1. Get API Information

```http
GET /
```

Returns API documentation and available endpoints.

### 2. List All Users

```http
GET /api/users.php
```

**Response:**
```json
{
    "success": true,
    "message": "Users retrieved successfully",
    "timestamp": "2025-12-23 10:30:45",
    "data": [
        {
            "id": 1,
            "name": "John Doe",
            "email": "john.doe@example.com",
            "role": "admin",
            "status": "active"
        }
    ],
    "count": 10
}
```

### 3. Filter Users by Status

```http
GET /api/users.php?status=active
```

**Query Parameters:**
- `status`: `active`, `inactive`, or `pending`

### 4. Create New User

```http
POST /api/create_user.php
Content-Type: application/json
```

**Request Body:**
```json
{
    "name": "Jane Doe",
    "email": "jane@example.com",
    "role": "user",
    "status": "active"
}
```

**Fields:**
- `name` (required): User's full name
- `email` (required): Valid email address
- `role` (optional): `admin`, `user`, or `moderator` (default: `user`)
- `status` (optional): `active`, `inactive`, or `pending` (default: `active`)

**Success Response (201):**
```json
{
    "success": true,
    "message": "User created successfully",
    "timestamp": "2025-12-23 10:30:45",
    "data": {
        "id": "11",
        "name": "Jane Doe",
        "email": "jane@example.com",
        "role": "user",
        "status": "active"
    }
}
```

**Error Response (409 - Duplicate Email):**
```json
{
    "success": false,
    "message": "Email already exists",
    "timestamp": "2025-12-23 10:30:45"
}
```

### 5. Delete User

```http
DELETE /api/delete_user.php?id=11
```

**Query Parameters:**
- `id` (required): User ID to delete

**Success Response (200):**
```json
{
    "success": true,
    "message": "User deleted successfully",
    "timestamp": "2025-12-23 10:30:45",
    "data": {
        "id": 11
    }
}
```

**Error Response (404):**
```json
{
    "success": false,
    "message": "User not found",
    "timestamp": "2025-12-23 10:30:45"
}
```

---

## 🧪 Testing the API

### Using cURL

#### Linux/macOS

```bash
# Get all users
curl http://localhost:8000/api/users.php

# Get active users
curl "http://localhost:8000/api/users.php?status=active"

# Create user
curl -X POST http://localhost:8000/api/create_user.php \
  -H "Content-Type: application/json" \
  -d '{"name":"Test User","email":"test@example.com","role":"user","status":"active"}'

# Delete user
curl -X DELETE "http://localhost:8000/api/delete_user.php?id=11"
```

#### Windows (PowerShell)

```powershell
# Get all users
Invoke-RestMethod -Uri "http://localhost:8000/api/users.php"

# Create user
$body = @{
    name = "Test User"
    email = "test@example.com"
    role = "user"
    status = "active"
} | ConvertTo-Json

Invoke-RestMethod -Uri "http://localhost:8000/api/create_user.php" -Method POST -Body $body -ContentType "application/json"

# Delete user
Invoke-RestMethod -Uri "http://localhost:8000/api/delete_user.php?id=11" -Method DELETE
```

### Using Postman

1. **GET Request**: `http://localhost:8000/api/users.php`
2. **POST Request**:
   - URL: `http://localhost:8000/api/create_user.php`
   - Method: POST
   - Headers: `Content-Type: application/json`
   - Body (raw JSON):
     ```json
     {
       "name": "Test User",
       "email": "test@example.com",
       "role": "user",
       "status": "active"
     }
     ```
3. **DELETE Request**: `http://localhost:8000/api/delete_user.php?id=11`

---

## 📱 Flutter Integration

### Configuration for Different Platforms

#### Android Emulator

```dart
class ApiService {
  static const String baseUrl = 'http://10.0.2.2:8000';
}
```

#### iOS Simulator

```dart
class ApiService {
  static const String baseUrl = 'http://localhost:8000';
}
```

#### Physical Device

**Step 1: Find Your Computer's IP Address**

**Linux/macOS:**
```bash
ifconfig | grep "inet "
# or
ip addr show | grep "inet "
```

**Windows:**
```cmd
ipconfig
```

Look for your local IP (e.g., `192.168.1.100`)

**Step 2: Start Server on All Interfaces**

```bash
# Instead of localhost:8000
php -S 0.0.0.0:8000
```

**Step 3: Update Flutter App**

```dart
class ApiService {
  static const String baseUrl = 'http://192.168.1.100:8000'; // Your IP
}
```

### Sample Flutter Implementation

```dart
import 'dart:convert';
import 'package:http/http.dart' as http;

class ApiService {
  static const String baseUrl = 'http://10.0.2.2:8000'; // Android Emulator
  
  // Get all users
  Future<List<User>> getUsers() async {
    final response = await http.get(
      Uri.parse('$baseUrl/api/users.php'),
    );
    
    if (response.statusCode == 200) {
      final data = json.decode(response.body);
      if (data['success']) {
        return (data['data'] as List)
            .map((json) => User.fromJson(json))
            .toList();
      }
    }
    throw Exception('Failed to load users');
  }
  
  // Create user
  Future<User> createUser({
    required String name,
    required String email,
    String role = 'user',
    String status = 'active',
  }) async {
    final response = await http.post(
      Uri.parse('$baseUrl/api/create_user.php'),
      headers: {'Content-Type': 'application/json'},
      body: json.encode({
        'name': name,
        'email': email,
        'role': role,
        'status': status,
      }),
    );
    
    if (response.statusCode == 200 || response.statusCode == 201) {
      final data = json.decode(response.body);
      if (data['success']) {
        return User.fromJson(data['data']);
      }
    }
    throw Exception('Failed to create user');
  }
  
  // Delete user
  Future<void> deleteUser(int userId) async {
    final response = await http.delete(
      Uri.parse('$baseUrl/api/delete_user.php?id=$userId'),
    );
    
    if (response.statusCode == 200) {
      final data = json.decode(response.body);
      if (data['success']) {
        return;
      }
    }
    throw Exception('Failed to delete user');
  }
}
```

---

## 📂 Project Structure

```
user-listing-api/
├── api/
│   ├── users.php           # GET endpoint for listing users
│   ├── create_user.php     # POST endpoint for creating users
│   └── delete_user.php     # DELETE endpoint for deleting users
├── config/
│   ├── database.php        # Database configuration
│   └── response.php        # JSON response helper functions
├── database/
│   └── schema.sql          # Database schema and sample data
├── models/
│   └── User.php            # User model with CRUD operations
├── index.php               # API information endpoint
└── README.md               # This file
```

---

## 🔍 Troubleshooting

### PHP Not Found

**Linux/macOS:**
```bash
which php
# If not found, install PHP
sudo apt install php  # Ubuntu/Debian
brew install php      # macOS
```

**Windows:**
```cmd
where php
# If not found, add PHP to PATH or reinstall
```

### MySQL Connection Error

**Check if MySQL is running:**

**Linux:**
```bash
sudo systemctl status mysql
sudo systemctl start mysql
```

**macOS:**
```bash
brew services list
brew services start mysql
```

**Windows:**
```cmd
net start MySQL80
```

**Verify database exists:**
```bash
mysql -u root -e "SHOW DATABASES LIKE 'user_api_db';"
```

### Port Already in Use

If port 8000 is already in use, use a different port:

```bash
php -S localhost:8080
```

Then update your API calls to use port 8080.

### Access Denied for Root User

```bash
# Linux/macOS
sudo mysql -e "ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY ''; FLUSH PRIVILEGES;"

# Windows
mysql -u root -e "ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY ''; FLUSH PRIVILEGES;"
```

### CORS Issues

The API includes CORS headers by default. If you still face issues, check:

1. Server is running: `curl http://localhost:8000/`
2. API returns JSON: Check `Content-Type: application/json` in response headers
3. Browser console for specific CORS errors

### Connection Refused from Flutter

**Android Emulator:**
- Use `10.0.2.2` instead of `localhost`
- Add `<uses-permission android:name="android.permission.INTERNET"/>` in `AndroidManifest.xml`

**Physical Device:**
- Use computer's IP address
- Start server with `php -S 0.0.0.0:8000`
- Ensure device and computer are on the same network

---

## 📄 License

This project is open-source and available for educational purposes.

## 🤝 Contributing

Contributions, issues, and feature requests are welcome!

## 📧 Support

For issues or questions, please open an issue on GitHub.

---

## 🎓 Additional Resources

- [PHP Documentation](https://www.php.net/docs.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Flutter HTTP Package](https://pub.dev/packages/http)
- [RESTful API Best Practices](https://restfulapi.net/)

---

**Made with ❤️ for Flutter developers**
