# SkyWings Airlines - Airline Management Booking System

## Project Overview
A complete airline management booking system built with HTML, CSS, and PHP. The system allows users to search for flights, select seats interactively, book tickets, and manage their bookings.

## Features Implemented
- **Homepage**: Hero section with airline imagery, features showcase, and popular destinations
- **Flight Search**: Search flights by origin, destination, and date with dynamic filtering
- **Interactive Seat Selection**: Visual seat map with real-time selection and availability
- **Booking Form**: Multi-passenger form with validation for contact details and passport information
- **Booking Confirmation**: Display booking reference and complete ticket details
- **Manage Bookings**: Search and view booking details by reference number
- **User Authentication**: Registration, login, logout with secure password hashing
- **My Bookings**: View all bookings associated with logged-in user account
- **Guest Bookings**: Support for both authenticated and guest bookings
- **Responsive Design**: Mobile-friendly interface with airline-themed blue/white color scheme

## Technology Stack
- **Backend**: PHP 8.2
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Data Storage**: JSON files (flights.json, bookings.json, users.json)
- **Authentication**: Secure password hashing with password_hash/password_verify
- **Session Management**: PHP sessions with session_regenerate_id for security
- **Server**: PHP built-in development server on port 5000

## Project Structure
```
/
├── assets/
│   ├── css/
│   │   └── style.css           # Main stylesheet with responsive design
│   ├── js/
│   │   └── script.js           # Interactive seat selection logic
│   └── images/                 # Stock images (airplane, destinations, airport)
├── data/
│   ├── flights.json            # Flight data storage
│   ├── bookings.json           # Booking records storage
│   └── users.json              # User account data
├── includes/
│   ├── config.php              # Core functions (auth, bookings, flights)
│   ├── header.php              # Common header with navigation
│   └── footer.php              # Common footer
├── index.php                   # Homepage
├── search.php                  # Flight search page
├── seat-selection.php          # Interactive seat map
├── booking.php                 # Passenger details form
├── confirmation.php            # Booking confirmation
├── manage.php                  # Manage bookings by reference
├── register.php                # User registration
├── login.php                   # User login
├── logout.php                  # User logout
└── my-bookings.php             # View user's bookings
```

## How It Works
1. Users browse flights on the homepage or search page
2. Select a flight and choose seats from an interactive seat map
3. Fill in passenger details for each selected seat
4. Receive a booking reference number upon confirmation
5. Use the reference to manage or view bookings later

## Recent Changes
- **Nov 20, 2025 (Session 2)**: Added user authentication system
  - Implemented user registration with password hashing
  - Created login/logout functionality with session management
  - Added "My Bookings" page for logged-in users
  - Linked bookings to user accounts while maintaining guest booking support
  - Fixed security vulnerabilities (open redirect, session fixation)
  - Updated navigation to show login status
  - Added comprehensive CSS for authentication pages
  
- **Nov 20, 2025 (Session 1)**: Initial project setup with complete booking system
  - Created all core pages with PHP backend
  - Implemented interactive seat selection with JavaScript
  - Added responsive CSS with airline theme
  - Integrated stock images for professional appearance
  - Set up JSON-based data storage for flights and bookings
  - Fixed double-booking bugs with seat validation

## Data Format
### Flights
Each flight includes: ID, airline, route, times, duration, price, date, seat availability

### Bookings
Each booking includes: reference number, flight details, passenger information, seat assignments, total price, booking status, and optional user_id (for authenticated users)

### Users
Each user includes: unique ID, full name, email, hashed password, and creation timestamp

## User Preferences
None specified yet.

## Security Features
- Password hashing using PHP's `password_hash()` with PASSWORD_DEFAULT
- Session regeneration on login/registration to prevent session fixation
- Whitelisted redirect validation to prevent open redirect attacks
- XSS protection with `htmlspecialchars()` on all user output
- Email validation and duplicate checking

## Notes
- Uses PHP built-in server for development (not for production)
- JSON files store all data (flights, bookings, and users)
- Session-based booking flow ensures data persistence during checkout
- Supports both guest bookings and authenticated user bookings
- Responsive design works on desktop, tablet, and mobile devices
