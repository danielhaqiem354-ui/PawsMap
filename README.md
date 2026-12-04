
# PawsMap 🐾

### Every Paw Matters

PawsMap is a community-based Android application designed
to help users report stray cats and dogs, identify feeding
locations, and support animal rescue and adoption efforts.

## Project Objectives

- Help the community report stray animals.
- Identify animals that require urgent assistance.
- Locate regular feeding spots.
- Promote animal adoption.
- Display submitted reports through Google Maps and
  a web dashboard.

## Report Categories

| Category | Description |
|---|---|
| Needs Help | Injured, sick, trapped, or very young animals that require assistance. |
| Feeding Spot | Locations where stray animals are regularly fed. |
| Up for Adoption | Friendly and healthy animals looking for a home. |

## System Components

### 1. Android Application

- Home page
- Report Animal form
- Form validation
- About page
- Custom application theme and icon
- Google Maps and GPS integration (in progress)
- Server integration (in progress)

### 2. Backend and Database

- PHP REST API
- MySQL database
- GET API to retrieve animal reports
- POST API to submit animal reports
- Server-side input validation

### 3. Web Dashboard

- Display all submitted animal reports
- Total report statistics
- Category-based statistics
- Search functionality
- Category filtering
- Category-based colours
- Refresh reports
- Responsive website design
- Consistent theme with the Android application

## Technologies Used

- Android Studio
- Kotlin
- Jetpack Compose
- Google Maps API
- PHP
- MySQL
- XAMPP
- HTML
- CSS
- JavaScript
- GitHub

## Project Structure

    PawsMap/
    ├── app/
    ├── gradle/
    ├── server/
    │   ├── config.example.php
    │   ├── database.sql
    │   ├── index.php
    │   └── reports.php
    ├── .gitignore
    └── README.md

## Installation and Setup

### Step 1: Download the Project

Clone or download the PawsMap repository from GitHub.

### Step 2: Set Up XAMPP

1. Install XAMPP.
2. Place the project folder inside the XAMPP htdocs folder.
3. Name the project folder PawsMap.
4. Open XAMPP Control Panel.
5. Start Apache and MySQL.

### Step 3: Set Up the Database

1. Open http://localhost/phpmyadmin/
2. Select the Import tab.
3. Choose server/database.sql.
4. Click Import.
5. Verify that the pawsmap database and reports table exist.

Only import the SQL file for a fresh database setup.

### Step 4: Configure the Database Connection

1. Open the server folder.
2. Copy config.example.php.
3. Rename the copied file to config.php.
4. Update the database connection settings if required.

Do not upload config.php or database credentials to GitHub.

### Step 5: Open the Web Dashboard

Open the following URL in a web browser:

    http://localhost/PawsMap/server/index.php

### Step 6: Test the API

API endpoint:

    http://localhost/PawsMap/server/reports.php

| Method | Function |
|---|---|
| GET | Retrieve all animal reports |
| POST | Submit a new animal report |

Example POST request body:

    {
        "username": "Test User",
        "category": "Needs Help",
        "description": "An injured kitten near Block A",
        "latitude": 4.5975,
        "longitude": 101.0901,
        "device_info": "Postman Test"
    }

Use Content-Type: application/json.

A successful POST request returns HTTP 201 Created.

### Step 7: Run the Android Application

1. Open the project in Android Studio.
2. Complete Gradle Sync.
3. Select an Android emulator or physical device.
4. Run the application.

For local server integration, the Android emulator
can use the following base URL:

    http://10.0.2.2/PawsMap/server/

For a physical device, use the server computer's
local IP address on the same network.

Adjust the URL according to the actual project folder
and server configuration.

## System Workflow

    Android Application
            |
            v
        PHP REST API
            |
            v
       MySQL Database
         /       \
        v         v
    Dashboard   Google Maps

## Testing Status

- [x] Database connection
- [x] GET API testing
- [x] POST API testing
- [x] Report storage in MySQL
- [x] Dashboard display
- [x] New report displayed after dashboard refresh
- [ ] Search and category filter testing
- [ ] Android application and server integration
- [ ] Google Maps marker integration
- [ ] Complete end-to-end system testing

## Development Team

| Member | Responsibility |
|---|---|
| Daniel | Android UI, Report Animal Form and Application Theme |
| Ammar | Google Maps, GPS and Map Markers |
| Amy | Backend API and Database |
| Aina | Web Dashboard and Documentation |

## Security

- Do not commit database passwords.
- Do not commit Google Maps API keys.
- Keep config.php excluded using .gitignore.
- Use config.example.php as a configuration template.
- Use separate GitHub branches for development.
- The current dashboard is intended for local testing.
  Authentication and HTTPS are required before public deployment.

## Project Information

Course: ICT602

Project: PawsMap

Year: 2026

---

### Every Paw Matters 🐾

Helping Paws, Connecting Communities.

© 2026 PawsMap Team.
