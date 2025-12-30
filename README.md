# Laravel E-commerce Shopping Cart

A full-featured e-commerce shopping cart system built with Laravel 12, Vue.js 3 (Inertia.js), and Tailwind CSS.

## Features

- **User Authentication** - Laravel Breeze with Vue.js/Inertia.js stack
- **Product Catalog** - Browse products with stock availability indicators
- **Shopping Cart** - Add, update, and remove items (stored in database per user)
- **Checkout Process** - Complete order placement with automatic stock management
- **Low Stock Notifications** - Automated email alerts when product stock reaches 1 unit
- **Daily Sales Reports** - Scheduled email reports sent every evening at 6 PM
- **Queue Jobs** - Asynchronous email processing using Laravel queues
- **Responsive Design** - Mobile-friendly interface with Tailwind CSS

## Tech Stack

- **Backend:** Laravel 12
- **Frontend:** Vue.js 3 with Inertia.js
- **Styling:** Tailwind CSS
- **Database:** SQLite (default) / MySQL
- **Email:** Mailtrap (for development)
- **Queue:** Database driver

## Requirements

- PHP 8.2 or higher
- Composer
- Node.js & NPM
- SQLite or MySQL

## Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd laravel-ecommerce-cart
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### 3. Environment Configuration

```bash
# Copy the environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Configure Database

The project uses SQLite by default. No additional configuration needed.

For MySQL, update your `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. Configure Mailtrap

Sign up for a free account at [Mailtrap.io](https://mailtrap.io) and update your `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="admin@ecommerce.local"
MAIL_FROM_NAME="Laravel E-commerce Cart"
```

### 6. Run Migrations and Seeders

```bash
# Run migrations
php artisan migrate

# Seed the database with sample data
php artisan db:seed
```

This will create:
- An admin user: `admin@ecommerce.local` (password: `password`)
- A test user: `test@example.com` (password: `password`)
- 18 sample products (some with low stock for testing)

### 7. Build Frontend Assets

```bash
# For development
npm run dev

# For production
npm run build
```

## Running the Application

### Development Server

```bash
# Start Laravel development server
php artisan serve
```

Visit `http://localhost:8000` in your browser.

### Queue Worker (Optional)

**Option 1: Synchronous Queue (Recommended for Testing)**

By default, the `.env.example` uses `QUEUE_CONNECTION=sync`, which processes jobs immediately without needing a queue worker. This is the easiest setup for development and testing.

**Option 2: Database Queue (Requires SQLite PDO Extension)**

If you want to use the database queue driver:

1. Update `.env`:
   ```env
   QUEUE_CONNECTION=database
   CACHE_STORE=database
   ```

2. Ensure SQLite PDO extension is enabled in your `php.ini`

3. Run the queue worker in a separate terminal:
   ```bash
   php artisan queue:work
   ```

### Scheduler (Cron Jobs)

For the daily sales report, you need to run the Laravel scheduler.

**For development/testing:**
```bash
# This will keep the scheduler running
php artisan schedule:work
```

**For production:**

Add this to your crontab:
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## Usage

### User Accounts

**Admin User:**
- Email: `admin@ecommerce.local`
- Password: `password`
- Receives low stock alerts and daily sales reports

**Test User:**
- Email: `test@example.com`
- Password: `password`

### Testing Features

1. **Shopping Flow:**
   - Register/Login
   - Browse Products page
   - Add items to cart
   - Update quantities
   - Proceed to checkout

2. **Low Stock Alert:**
   - Products with stock quantity of 1 will trigger email alerts after checkout
   - Check your Mailtrap inbox for the notification

3. **Daily Sales Report:**
   - Manually trigger: `php artisan schedule:run`
   - Or wait until 6 PM for automatic execution
   - Report includes all orders created today

## Project Structure

```
app/
├── Http/Controllers/
│   ├── CartController.php        # Cart CRUD operations
│   ├── CheckoutController.php    # Order processing
│   └── ProductController.php     # Product listing
├── Jobs/
│   ├── SendLowStockNotification.php    # Low stock email job
│   └── SendDailySalesReport.php        # Daily report job
├── Mail/
│   ├── LowStockAlert.php          # Low stock email
│   └── DailySalesReport.php       # Daily report email
└── Models/
    ├── User.php
    ├── Product.php
    ├── CartItem.php
    ├── Order.php
    └── OrderItem.php

database/
├── migrations/                # All database migrations
└── seeders/
    ├── DatabaseSeeder.php
    └── ProductSeeder.php      # Sample products

resources/
├── js/
│   └── Pages/
│       ├── Products/Index.vue  # Product listing
│       ├── Cart/Index.vue      # Shopping cart
│       └── Checkout/Success.vue # Order confirmation
└── views/emails/               # Email templates
```

## Key Functionality

### Shopping Cart

- **Database-Persisted:** Cart items are stored in the database and tied to authenticated users
- **Stock Validation:** Prevents adding more items than available stock
- **Real-time Updates:** Quantities update immediately with stock checking

### Order Processing

- **Atomic Transactions:** Uses database transactions to ensure data integrity
- **Stock Management:** Automatically reduces product stock after order placement
- **Price Snapshots:** Stores price at time of purchase in order items

### Email Notifications

**Low Stock Alert:**
- Triggered when product stock ≤ 1 after order
- Sent asynchronously via queue
- Includes product details and current stock

**Daily Sales Report:**
- Scheduled for 6 PM daily
- Includes all orders from current day
- Shows order details, customer info, and totals

## Testing Email Functionality

### Method 1: Using Admin Dashboard Buttons (Easiest!)

1. Login as admin: `admin@ecommerce.local` (password: `password`)
2. Go to the Dashboard
3. In the "Admin Actions" section, click:
   - **"Send Daily Sales Report"** - Sends a report of today's orders
   - **"Send Low Stock Notification"** - Sends alerts for products with stock ≤ 1
4. Check your Mailtrap inbox for the emails

**Note:** With `QUEUE_CONNECTION=sync` (default), emails send immediately. No queue worker needed!

### Method 2: Testing Through Shopping Flow

1. **Low Stock Alert:**
   - Complete a checkout with a product that has stock quantity of 1
   - After checkout, check Mailtrap inbox for low stock alert
   - Email sent to: `admin@ecommerce.local`

2. **Daily Sales Report:**
   - Create some orders during the day
   - Manually trigger: `php artisan schedule:run`
   - Or wait until 6 PM for automatic execution
   - Check Mailtrap for sales report

### Troubleshooting Queue Issues

If you see "could not find driver" error:

1. **Solution 1 (Recommended):** Use sync driver
   ```env
   QUEUE_CONNECTION=sync
   CACHE_STORE=file
   ```

2. **Solution 2:** Enable SQLite PDO in `php.ini`:
   ```ini
   extension=pdo_sqlite
   extension=sqlite3
   ```
   Then restart your web server.

## Laravel Best Practices Followed

- ✅ Thin controllers with business logic in models
- ✅ Database transactions for critical operations
- ✅ Queue jobs for asynchronous tasks
- ✅ Form validation and request classes
- ✅ Eloquent relationships and eager loading
- ✅ Route protection with middleware
- ✅ Environment-based configuration
- ✅ Migration-based schema management
- ✅ Factory and seeder patterns

## Git Commit History

This project was developed with step-by-step commits showcasing the development process:

1. Initial Laravel setup with Breeze Vue stack
2. Database migrations (products, cart, orders)
3. Models and relationships
4. Product seeders
5. Product listing page
6. Shopping cart functionality
7. Checkout process
8. Low stock notification system
9. Daily sales report scheduler
10. Mailtrap configuration and documentation

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For issues or questions, please create an issue in the repository.
