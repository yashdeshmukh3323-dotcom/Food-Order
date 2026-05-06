# Food Order Web App

This is a modern food ordering web application built with HTML, CSS, JavaScript, and PHP.

## Features

- User registration and login with redirects
- Responsive design with modern UI
- Food menu with quantity selection
- Persistent cart using localStorage
- Order placement with detailed order items
- Logout functionality

## Setup Instructions

1. **Install XAMPP** (for Windows):
   - Download and install XAMPP from https://www.apachefriends.org/
   - Start Apache and MySQL from the XAMPP control panel.

2. **Database Setup**:
   - Open phpMyAdmin (usually at http://localhost/phpmyadmin)
   - Import the `setup.sql` file to create the database and tables.

3. **Run the Application**:
   - Place the project folder in `C:\xampp\htdocs\food_order`
   - Open your browser and go to `http://localhost/food_order/index.html`

## Notes

- Cart persists across sessions using localStorage.
- Orders are saved with individual items and quantities.
- For production, add server-side validation and security measures.