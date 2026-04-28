# DrivePro - Car Rental Agency Web Application

A complete, modern car rental platform built with Core PHP, MySQL, Bootstrap 5, and FontAwesome.

---

## Live Demo

🔗 [http://drivepro.infinityfreeapp.com](http://drivepro.infinityfreeapp.com)

---

## Tech Stack

- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5, FontAwesome 6
- **Backend:** Core PHP (structured & modular)
- **Database:** MySQL

---

## Screenshots

### Home Page
![Home](screenshots/HOME.png)

### Features
![Features](screenshots/features.png)

### Available Cars
![Cars](screenshots/cars.png)

### Car List
![Car List](screenshots/car_list.png)

### List Cars (Agency)
![List Cars](screenshots/List_cars.png)

### Login Page
![Login](screenshots/login.png)

### Agency Dashboard
![Dashboard](screenshots/dashboard.png)

### All Bookings
![All Bookings](screenshots/All_Bookings.png)

### Footer
![Footer](screenshots/footer.png)

---

## Folder Structure

```
car-rental-project/
│
├── index.php               # Home / landing page
├── login.php               # Login page
├── logout.php              # Session destroy + redirect
├── register_customer.php   # Customer registration
├── register_agency.php     # Agency registration
├── available_cars.php      # Public car listing with booking
├── rent_car.php            # Booking processing (POST handler)
├── add_car.php             # Agency: add new car
├── edit_car.php            # Agency: edit existing car
├── agency_dashboard.php    # Agency dashboard with stats
├── agency_bookings.php     # Agency: view all bookings
│
├── config/
│   ├── database.php        # DB connection + helpers
│   ├── navbar.php          # Shared navbar partial
│   └── footer.php          # Shared footer partial
│
├── css/
│   └── style.css           # Custom stylesheet
│
├── js/
│   └── script.js           # Client-side scripts
│
├── assets/
│   └── images/             # Place car/brand images here
│
└── database/
    └── database.sql        # Full database schema + sample data
```

---

## Installation & Setup

### Requirements
- PHP 7.4+ (PHP 8.x recommended)
- MySQL 5.7+ or MariaDB 10.3+
- A local server: XAMPP, WAMP, MAMP, or Laragon

### Steps

1. **Extract** the project zip into your server's web root:
   - XAMPP: `C:/xampp/htdocs/car-rental-project/`
   - WAMP:  `C:/wamp64/www/car-rental-project/`
   - MAMP:  `/Applications/MAMP/htdocs/car-rental-project/`

2. **Create the database:**
   - Open phpMyAdmin → `http://localhost/phpmyadmin`
   - Click **Import** → Choose `database/database.sql` → Click **Go**
   - This creates `car_rental_db` with all tables and sample data

3. **Configure database connection** (if needed):
   - Open `config/database.php`
   - Update `DB_HOST`, `DB_USER`, `DB_PASS` to match your environment
   - Default values work for standard XAMPP/WAMP installs

4. **Open the application:**
   - Visit `http://localhost/car-rental-project/`

---

## Demo Login Credentials

| Role     | Email                    | Password      |
|----------|--------------------------|---------------|
| Agency   | agency@driveeasy.com     | Agency@123    |
| Customer | rahul@email.com          | Customer@123  |

> Passwords are hashed with PHP's `password_hash()` (bcrypt).

---

## Features

### Customer
- Register & login
- Browse all available cars (public)
- Select rental days & start date
- Instant booking with total price calculation
- Flash messages for booking confirmation

### Agency
- Register & login
- Dashboard with stats (cars, bookings, revenue)
- Add cars with unique vehicle numbers
- Edit car details
- View all bookings for their fleet (with customer info)

---

## Security Features

- Prepared statements (MySQLi) — SQL injection prevention
- `password_hash()` / `password_verify()` — Secure password storage
- `htmlspecialchars()` + `strip_tags()` — XSS prevention
- Session-based role authentication on all protected pages
- Email uniqueness enforced at DB and application level

---

## Customization

- **Colors / theme:** Edit CSS variables in `css/style.css` (`:root` block)
- **Currency:** Replace `₹` symbols in PHP files for other currencies
- **Rental day limit:** Update the dropdown range in `available_cars.php`
- **Add car images:** Place images in `assets/images/` and reference in car cards

---

## License

Free to use for educational and personal projects.