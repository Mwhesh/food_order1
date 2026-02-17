# Food Order Project Documentation

## Project Overview

The Food Order project is a web-based application that allows users to browse food items, place orders, and manage categories and food items through an admin panel. The project is built using PHP, MySQL, HTML, CSS, and JavaScript.

---

## Features

### User-Facing Features

- Browse food categories and items.
- Search for food items.
- Place orders with delivery details.
- View a thank-you page after successful order placement.

### Admin Panel Features

- Add, update, and delete admins.
- Manage food categories (add, update, delete).
- Manage food items (add, update, delete).
- View and manage customer orders.
- Update admin passwords.

---

## Project Structure

### Key Directories and Files

- **Root Files**:
  - `index.php`: Homepage displaying categories and food items.
  - `categories.php`: Displays all food categories.
  - `category-foods.php`: Displays food items in a specific category.
  - `food-search.php`: Displays search results for food items.
  - `foods.php`: Displays all food items.
  - `order.php`: Allows users to place orders.
  - `thank-you.php`: Displays a thank-you message after order placement.

- **Admin Panel**:
  - `admin/add-admin.php`: Add new admins.
  - `admin/manage-admin.php`: Manage existing admins.
  - `admin/add-category.php`: Add new categories.
  - `admin/manage-category.php`: Manage existing categories.
  - `admin/add-food.php`: Add new food items.
  - `admin/manage-food.php`: Manage existing food items.
  - `admin/manage-order.php`: Manage customer orders.
  - `admin/update-password.php`: Update admin passwords.

- **Configuration**:
  - `config/constants.php`: Contains database connection settings.

- **CSS**:
  - `css/style.css`: Styles for user-facing pages.
  - `css/admin.css`: Styles for admin panel.
  - `css/contact.css`: Styles for the contact page.
  - `css/login.css`: Styles for the login page.

- **Images**:
  - `images/category/`: Stores category images.
  - `images/food/`: Stores food item images.

- **Partials**:
  - `partials-front/menu.php`: Common menu for user-facing pages.
  - `partials-front/footer.php`: Common footer for user-facing pages.
  - `admin/partials/menu.php`: Common menu for admin panel.
  - `admin/partials/footer.php`: Common footer for admin panel.

---

## Database Setup

### Database Name: `food_order`

### Tables

1. **tbl_admin**:
   - `sid` (INT, Primary Key, Auto Increment)
   - `full_name` (VARCHAR)
   - `username` (VARCHAR)
   - `password` (VARCHAR)

2. **tbl_category**:
   - `sid` (INT, Primary Key, Auto Increment)
   - `title` (VARCHAR)
   - `image_name` (VARCHAR)
   - `featured` (ENUM: 'Yes', 'No')
   - `active` (ENUM: 'Yes', 'No')

3. **tbl_food**:
   - `sid` (INT, Primary Key, Auto Increment)
   - `title` (VARCHAR)
   - `description` (TEXT)
   - `price` (DECIMAL)
   - `image_name` (VARCHAR)
   - `category_id` (INT, Foreign Key)
   - `featured` (ENUM: 'Yes', 'No')
   - `active` (ENUM: 'Yes', 'No')

4. **tbl_order**:
   - `sid` (INT, Primary Key, Auto Increment)
   - `food` (VARCHAR)
   - `price` (DECIMAL)
   - `quantity` (INT)
   - `total` (DECIMAL)
   - `order_date` (DATETIME)
   - `status` (ENUM: 'Ordered', 'On Delivery', 'Delivered', 'Cancelled')
   - `customer_name` (VARCHAR)
   - `customer_contact` (VARCHAR)
   - `customer_email` (VARCHAR)
   - `customer_address` (TEXT)

---

## Installation and Setup

### Prerequisites

- A local server environment (e.g., WAMP, XAMPP).
- A web browser.
- MySQL database.

### Steps

1. Clone or download the project files.
2. Place the project folder in the `www` directory of your server.
3. Import the `food_order` database using the provided SQL script.
4. Update database credentials in `config/constants.php` if necessary.
5. Start the server and access the project at `http://localhost/food_order/`.

---

## Usage

### User-Facing Pages

1. Open the homepage to browse categories and food items.
2. Use the search bar to find specific food items.
3. Click "Order Now" to place an order.
4. View the thank-you page after placing an order.

### Admin Panel

1. Log in to the admin panel at `http://localhost/food_order/admin/`.
2. Manage admins, categories, food items, and orders.
3. Update admin passwords as needed.

---

## Notes

- Ensure the `images/category/` and `images/food/` directories are writable for image uploads.
- Use strong passwords for admin accounts.
- Test all features thoroughly before deployment.

---

## Credits

- Developed by [Maheshwar budha].
- Frameworks and libraries: None.

---

## License

This project is licensed under the [MIT License](LICENSE).
