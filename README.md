# 🎬 Spark - Movie Ticket Reservation System

**Find the Spark. The easiest way to ignite your night out.**

A modern, colorful Laravel 12 application for movie ticket reservations with user and admin functionality.

## Features

### User Features
- ✅ User registration and login
- ✅ Browse upcoming and current movies
- ✅ View movie details with pricing
- ✅ Select showtimes
- ✅ Interactive seat selection
- ✅ Book tickets with seat reservations
- ✅ View booking history
- ✅ Booking confirmation with reference number

### Admin Features
- ✅ Admin dashboard with statistics
- ✅ Manage movies (Create, Read, Update, Delete)
- ✅ Upload movie posters
- ✅ Manage showtimes for movies
- ✅ View and manage all bookings
- ✅ Update booking status
- ✅ Revenue tracking

## Installation

1. **Navigate to the project directory:**
   ```bash
   cd spark-app
   ```

2. **Install dependencies:**
   ```bash
   composer install
   npm install
   ```

3. **Set up environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database in `.env`:**
   ```env
   DB_CONNECTION=sqlite
   # Or use MySQL/PostgreSQL
   ```

5. **Run migrations and seeders:**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Create storage link:**
   ```bash
   php artisan storage:link
   ```

7. **Build assets:**
   ```bash
   npm run build
   ```

8. **Start the development server:**
   ```bash
   php artisan serve
   ```

## Default Login Credentials

### Admin Account
- **Email:** admin@spark.com
- **Password:** password
- **Role:** Admin

### User Account
- **Email:** user@spark.com
- **Password:** password
- **Role:** User

## Usage

### For Users

1. **Register/Login:** Create an account or login with the user credentials
2. **Browse Movies:** View all available movies on the home page or movies page
3. **Select Movie:** Click on a movie to see details and available showtimes
4. **Choose Showtime:** Select a date and time for the movie
5. **Select Seats:** Choose your preferred seats from the interactive seat map
6. **Confirm Booking:** Review and confirm your booking
7. **View Bookings:** Check your booking history in "My Bookings"

### For Admins

1. **Login:** Use the admin credentials to login
2. **Dashboard:** View statistics and recent bookings
3. **Manage Movies:**
   - Add new movies with details, pricing, and posters
   - Edit existing movies
   - Manage showtimes for each movie
   - Activate/deactivate movies
4. **Manage Bookings:**
   - View all bookings
   - Update booking status
   - View booking details

## Colorful Theme

The application features a vibrant, modern UI with:
- 🎨 Gradient buttons (Primary, Secondary, Success, Danger, Warning, Info)
- 🌈 Colorful cards and sections
- ✨ Smooth transitions and hover effects
- 📱 Responsive design for all devices

## Project Structure

```
spark-app/
├── app/
│   ├── Http/Controllers/
│   │   ├── HomeController.php
│   │   ├── MovieController.php
│   │   ├── BookingController.php
│   │   └── Admin/
│   │       ├── AdminController.php
│   │       ├── AdminMovieController.php
│   │       └── AdminBookingController.php
│   └── Models/
│       ├── User.php
│       ├── Movie.php
│       ├── Showtime.php
│       ├── Seat.php
│       └── Booking.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── layouts/
│       ├── home.blade.php
│       ├── movies/
│       ├── bookings/
│       └── admin/
└── routes/
    └── web.php
```

## Technologies Used

- **Laravel 12** - PHP Framework
- **Laravel Fortify** - Authentication
- **Tailwind CSS** - Styling
- **SQLite/MySQL** - Database
- **Blade Templates** - View Engine

## License

This project is open-sourced software licensed under the MIT license.

---

**Enjoy your movie night with Spark! 🎬✨**

