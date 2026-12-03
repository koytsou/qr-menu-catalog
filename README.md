# QR Menu Catalog

A bilingual (Greek / English) digital menu for a seaside taverna, opened by scanning a QR code at the table, with a password-protected admin panel that lets the owner manage the menu without touching code.

**Freelance project, delivered to a real client and used in production (summer 2025).**

## Features

**Public menu**
- Food menu grouped by category, plus a separate wine list
- Greek / English switch on every page
- Vegetarian dishes marked with an icon
- Mobile-first layout, built to be opened from a QR code

**Admin panel**
- Secure login (passwords stored with `password_hash` / `password_verify`, PHP sessions)
- Add, edit and delete dishes and wines, in both languages
- Search across dishes, wines and categories

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP 8, MySQLi with prepared statements |
| Database | MariaDB / MySQL |
| Frontend | HTML5, CSS3, JavaScript |
| Hosting | Shared PHP hosting |

## Project structure

```
├── index.php                  # Public bilingual menu
├── login.php / logout.php     # Admin authentication
├── admin.php                  # Admin dashboard with search
├── add_item.php / edit_item.php / delete_item.php   # Dish CRUD
├── add_wine.php / edit_wine.php / delete_wine.php   # Wine CRUD
├── db.example.php             # Database config template
├── database/schema.sql        # Database schema
└── Images/                    # Logo, icons, background
```

## Run locally

1. Install [XAMPP](https://www.apachefriends.org/) (Apache + MariaDB) and clone this repo into `htdocs/`.
2. Create a database and run `database/schema.sql`.
3. Copy `db.example.php` to `db.php` and fill in your database credentials.
4. Create an admin user (the password must be hashed):
   ```php
   <?php echo password_hash('your-password', PASSWORD_DEFAULT);
   ```
   ```sql
   INSERT INTO admins (username, password) VALUES ('admin', '<hash from above>');
   ```
5. Open `http://localhost/qr-menu-catalog/` for the menu and `/login.php` for the admin panel.

## Author

**Giorgos Koutsogiannopoulos** · [GitHub](https://github.com/koytsou)
