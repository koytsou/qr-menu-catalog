# QR Menu Catalog

![PHP](https://img.shields.io/badge/PHP-8-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-MySQL-003545?style=for-the-badge&logo=mariadb&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5%20%2F%20CSS3-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![Status](https://img.shields.io/badge/Status-In%20Production-4c1?style=for-the-badge)

A bilingual (Greek / English) digital menu for a seaside taverna. Customers scan a QR code at their table and the menu opens on their phone; the owner updates dishes, wines and prices from a password-protected admin panel, without touching code.

**Freelance project, delivered to a real client and used in production since summer 2025.**

---

## ✨ Features

**Public menu**
- 📱 Mobile-first layout, built to be opened from a QR code
- 🌍 Greek / English switch on every page
- 🍽 Food menu grouped by category, plus a separate wine list
- 🌱 Vegetarian dishes marked with an icon

**Admin panel**
- 🔐 Secure login: passwords stored with `password_hash` / `password_verify`, PHP sessions
- ✏️ Add, edit and delete dishes and wines, in both languages
- 🔎 Search across dishes, wines and categories

---

## 🛠 Tech Stack

| Technology | Role |
|---|---|
| PHP 8 | Server-side rendering and admin logic |
| MySQLi (prepared statements) | Database access, protected against SQL injection |
| MariaDB / MySQL | Menu, wine list and admin data |
| HTML5, CSS3, JavaScript | Responsive UI, language switch |
| Shared PHP hosting | Production deployment |

---

## 🏛 How It Works

```
Customer scans QR ──▶ index.php ──▶ categories, dishes, wines ──▶ MariaDB
                      (Greek or English)

Owner ──▶ login.php ──▶ admin.php ──▶ add / edit / delete ──▶ MariaDB
          (session)      (search)
```

---

## 🗄 Database

Five tables, defined in [`database/schema.sql`](database/schema.sql):

| Table | Purpose |
|---|---|
| `categories` | Menu categories (Greek and English names) |
| `menu_items` | Dishes: names, descriptions, price, vegetarian flag |
| `winelist` | Wine categories |
| `wines` | Wines: names, descriptions, price |
| `admins` | Admin accounts (hashed passwords) |

---

## 📁 Project Structure

```
├── index.php                                        # Public bilingual menu
├── login.php / logout.php                           # Admin authentication
├── admin.php                                        # Admin dashboard with search
├── add_item.php / edit_item.php / delete_item.php   # Dish management
├── add_wine.php / edit_wine.php / delete_wine.php   # Wine management
├── db.example.php                                   # Database config template
├── database/schema.sql                              # Database schema
└── Images/                                          # Logo, icons, background
```

---

## 🚀 Run Locally

1. Install [XAMPP](https://www.apachefriends.org/) (Apache + MariaDB) and clone this repo into `htdocs/`.
2. Create a database and run `database/schema.sql`.
3. Copy `db.example.php` to `db.php` and fill in your database credentials (`db.php` is git-ignored).
4. Create an admin user. The password must be hashed:
   ```php
   <?php echo password_hash('your-password', PASSWORD_DEFAULT);
   ```
   ```sql
   INSERT INTO admins (username, password) VALUES ('admin', '<hash from above>');
   ```
5. Open `http://localhost/qr-menu-catalog/` for the menu and `/login.php` for the admin panel.

---

## 🔭 Future Improvements

- Upload dish photos from the admin panel
- Mark dishes as temporarily unavailable
- Allergen information per dish

## 👤 Author

**Giorgos Koutsogiannopoulos** · [GitHub](https://github.com/koytsou) · [LinkedIn](https://www.linkedin.com/in/giorgoskoytso)
