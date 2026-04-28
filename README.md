# 🍔 Restaurant Food Ordering System

A complete **dynamic web-based Food Ordering System** built using **PHP, MySQL, HTML, CSS**, designed for both **customers and administrators**.

This system allows users to browse food, place orders, and enables admins to manage the entire restaurant workflow through a dedicated admin panel.

---

## 📌 Project Overview

The **Restaurant Food Ordering System** includes:

### 👨‍🍳 Customer Side

* Browse food categories
* View available food items
* Search food dynamically
* Place orders
* Contact page

### 👨‍💼 Admin Panel

* Secure login system
* Dashboard with analytics
* Manage:

  * 👤 Admin users
  <div>
    <img src="Screenshots\adminlogin.png">
    <img src="Screenshots\admindashboard.png">
  </div>

  * 🧩 Categories
  <div>
    <img src="Screenshots\manageorders.png">
    <img src="Screenshots\managecategory.png">
    <img src="Screenshots\managefood.png">
  </div>

  * 🍔 Foods
  <div>
    <img src="Screenshots\addfood.png">
    <img src="Screenshots\addcategory.png">
  <div>

  * 📦 Orders
  <div>  
    <img src="Screenshots\updateorders.png">
  </div>
---

## 🛠️ Tech Stack

* 🧠 PHP (Backend)
* 🗄️ MySQL (Database)
* 🎨 HTML5 / CSS3 (Frontend)
* ⚙️ XAMPP (Local Server)

---

## 🔥 Features

### 🍽️ Frontend Features

* Dynamic food listing from database
* Category-based filtering
* Food search system
* Order placement system
* Responsive UI

<div>
  <img src="Screenshots\Menu.png">
  <img src="Screenshots\foodmenu.png">
  <img src="Screenshots\search.png">
</div>
---

### 🔐 Admin Features

* Login authentication system
* Session-based access control 
* Dashboard analytics (orders, revenue, categories) 

---

### 🧩 CRUD Operations

* Add / Update / Delete Admin
* Add / Update / Delete Category
* Add / Update / Delete Food
* Update Order Status

  <div>
    <img src="Screenshots\manageadmin.png">
    <img src="Screenshots\adminupdate.png">
    <img src="Screenshots\pchange.png">
  </div>

---

### 📦 Order Management

* View all orders
* Update order status:

  * Ordered
  * Preparing
  * Served
  * Cancelled 

  <div>
    <img src="Screenshots\updateorders2.png">
  </div>
---

### 🖼️ Image Upload System

* Upload food & category images
* Auto rename images
* Delete images when removed

---

### 🧠 Database Integration

* MySQL database connection via config 
* Dynamic content rendering
* SQL-based data management

---

## 📁 Project Structure

```bash
Food-Order/
│
├── admin/                 # Admin Panel
│   ├── partials/
│   ├── add-*.php
│   ├── manage-*.php
│   ├── update-*.php
│   └── delete-*.php
│
├── config/
│   └── constants.php
│
├── css/
│   ├── style.css
│   └── admin.css
│
├── images/
│   ├── category/
│   └── food/
│
├── partials-front/
│
├── MySQL DB import/
│   └── food-order.sql.gz
│
├── index.php
├── categories.php
├── foods.php
├── order.php
└── contact.php
```

---

## ⚙️ Installation & Setup

### 1️⃣ Clone Repository

```bash
git clone https://github.com/yourusername/Food-Order.git
cd Food-Order
```

---

### 2️⃣ Setup Database

* Open **phpMyAdmin**
* Create database: `Food-Order`
* Import:

```
MySQL DB import/food-order.sql.gz
```

---

### 3️⃣ Configure Database

Edit:

```
config/constants.php
```

```php
define('LOCALHOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'Food-Order');
```

---

### 4️⃣ Run Project

* Move project to:

```
C:\xampp\htdocs\
```

* Start **Apache & MySQL**
* Open:

```
http://localhost/Food-Order/
```

---

## 🔐 Admin Login

Default credentials:

### 👑 Admin

* Username: admin
* Password: admin

### 👤 User

* Username: user
* Password: user

---

## ⚡ System Workflow

```bash
User → Browse Food → Place Order
                     ↓
                Stored in Database
                     ↓
Admin Panel → Manage Orders → Update Status
```

---

## 📸 Screenshots

> Add screenshots here:

* Home page
* Food menu
* Admin dashboard
* Order panel

---

## 🚧 Future Improvements

* 💳 Online payment integration
* 🔐 Strong password hashing (bcrypt instead of MD5)
* 📱 Mobile-first UI improvements
* 📊 Advanced analytics dashboard
* 🌐 API integration (REST)
* 🔔 Email notifications

---

## ⚠️ Known Issues (Honest Review)

* Uses **MD5 hashing (not secure)**
* No prepared statements (SQL injection risk)
* No user authentication for customers
* No payment gateway

---

## 👨‍💻 Author

**M.M. Sayas Ahamed**
🎓 Undergraduate | BICT
💻 Full Stack Developer
🎥 Tech Content Creator

---

## ⭐ Support

If you like this project:

* ⭐ Star the repository
* 🍴 Fork it
* 🛠️ Improve it

---

## 📄 License

This project is for educational purposes only.
# 🍔 Restaurant Food Ordering System

A complete **dynamic web-based Food Ordering System** built using **PHP, MySQL, HTML, CSS**, designed for both **customers and administrators**.

This system allows users to browse food, place orders, and enables admins to manage the entire restaurant workflow through a dedicated admin panel.

---

## 📌 Project Overview

The **Restaurant Food Ordering System** includes:

### 👨‍🍳 Customer Side

* Browse food categories
* View available food items
* Search food dynamically
* Place orders
* Contact page

### 👨‍💼 Admin Panel

* Secure login system
* Dashboard with analytics
* Manage:

  * 👤 Admin users
  * 🧩 Categories
  * 🍔 Foods
  * 📦 Orders

---

## 🛠️ Tech Stack

* 🧠 PHP (Backend)
* 🗄️ MySQL (Database)
* 🎨 HTML5 / CSS3 (Frontend)
* ⚙️ XAMPP (Local Server)

---

## 🔥 Features

### 🍽️ Frontend Features

* Dynamic food listing from database
* Category-based filtering
* Food search system
* Order placement system
* Responsive UI

---

### 🔐 Admin Features

* Login authentication system
* Session-based access control 
* Dashboard analytics (orders, revenue, categories) 

---

### 🧩 CRUD Operations

* Add / Update / Delete Admin
* Add / Update / Delete Category
* Add / Update / Delete Food
* Update Order Status

---

### 📦 Order Management

* View all orders
* Update order status:

  * Ordered
  * Preparing
  * Served
  * Cancelled 

---

### 🖼️ Image Upload System

* Upload food & category images
* Auto rename images
* Delete images when removed

---

### 🧠 Database Integration

* MySQL database connection via config 
* Dynamic content rendering
* SQL-based data management

---

## 📁 Project Structure

```bash
Food-Order/
│
├── admin/                 # Admin Panel
│   ├── partials/
│   ├── add-*.php
│   ├── manage-*.php
│   ├── update-*.php
│   └── delete-*.php
│
├── config/
│   └── constants.php
│
├── css/
│   ├── style.css
│   └── admin.css
│
├── images/
│   ├── category/
│   └── food/
│
├── partials-front/
│
├── MySQL DB import/
│   └── food-order.sql.gz
│
├── index.php
├── categories.php
├── foods.php
├── order.php
└── contact.php
```

---

## ⚙️ Installation & Setup

### 1️⃣ Clone Repository

```bash
git clone https://github.com/yourusername/Food-Order.git
cd Food-Order
```

---

### 2️⃣ Setup Database

* Open **phpMyAdmin**
* Create database: `Food-Order`
* Import:

```
MySQL DB import/food-order.sql.gz
```

---

### 3️⃣ Configure Database

Edit:

```
config/constants.php
```

```php
define('LOCALHOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'Food-Order');
```

---

### 4️⃣ Run Project

* Move project to:

```
C:\xampp\htdocs\
```

* Start **Apache & MySQL**
* Open:

```
http://localhost/Food-Order/
```

---

## 🔐 Admin Login

Default credentials:

### 👑 Admin

* Username: admin
* Password: admin

### 👤 User

* Username: user
* Password: user

---

## ⚡ System Workflow

```bash
User → Browse Food → Place Order
                     ↓
                Stored in Database
                     ↓
Admin Panel → Manage Orders → Update Status
```

---

## 📸 Screenshots

> Add screenshots here:

* Home page
* Food menu
* Admin dashboard
* Order panel

---

## 🚧 Future Improvements

* 💳 Online payment integration
* 🔐 Strong password hashing (bcrypt instead of MD5)
* 📱 Mobile-first UI improvements
* 📊 Advanced analytics dashboard
* 🌐 API integration (REST)
* 🔔 Email notifications

---

## ⚠️ Known Issues (Honest Review)

* Uses **MD5 hashing (not secure)**
* No prepared statements (SQL injection risk)
* No user authentication for customers
* No payment gateway

---

## 👨‍💻 Author

**M.M. Sayas Ahamed**
🎓 Undergraduate | BICT
💻 Full Stack Developer
🎥 Tech Content Creator

---

## ⭐ Support

If you like this project:

* ⭐ Star the repository
* 🍴 Fork it
* 🛠️ Improve it

---

## 📄 License

This project is for educational purposes only.
