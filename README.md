# MAGERWA Vehicle Tracking Management System (VTMS)

A full-stack warehouse vehicle tracking application built with **native PHP**, **MySQL**, **HTML**, **CSS**, and **Bootstrap 5**.

Admins can register clients and vehicles, link vehicles to clients with unique plate numbers, and view all records in paginated tables. Data can be added through the web UI, Postman APIs, or direct SQL in a DBMS.

---

## Prerequisites

Install the following on your machine:

| Tool | Version | Check |
|------|---------|-------|
| PHP | 8.0+ (with PDO MySQL extension) | `php -v` |
| MySQL or MariaDB | 5.7+ / 10.3+ | `mysql --version` |
| Web browser | Any modern browser | — |

Optional:

- **Postman** — for testing REST API endpoints
- **Docker** — alternative way to run MySQL without a local install

---

## 1. Clone or open the project

```bash
cd /path/to/y1
```

---

## 2. Configure the database connection

Edit `config/database.php` if your MySQL credentials differ from the defaults:

```php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'magerwa_vtms');
define('DB_USER', 'root');
define('DB_PASS', '');
```

> Use `127.0.0.1` instead of `localhost` when connecting to MySQL via Docker or TCP.

---

## 3. Set up the database

### Option A — Local MySQL / MariaDB

1. Start your database server:

   ```bash
   # Debian/Ubuntu (MariaDB)
   sudo systemctl start mariadb

   # Or MySQL
   sudo systemctl start mysql
   ```

2. Import the schema:

   ```bash
   mysql -u root -p < database/schema.sql
   ```

   This creates the `magerwa_vtms` database and all required tables:
   - `admins`
   - `clients`
   - `vehicles`
   - `vehicle_linkages`

### Option B — MySQL via Docker

```bash
docker run -d \
  --name magerwa-mysql \
  -e MYSQL_ALLOW_EMPTY_PASSWORD=yes \
  -e MYSQL_DATABASE=magerwa_vtms \
  -p 3306:3306 \
  mysql:8.0
```

Wait until MySQL is ready, then import the schema:

```bash
# Wait for the server to start (about 20–30 seconds)
docker exec magerwa-mysql mysqladmin ping -h localhost -u root

# Import tables
mysql -h 127.0.0.1 -u root < database/schema.sql
```

---

## 4. Start the PHP development server

From the project root:

```bash
php -S localhost:8080 -t . router.php
```

You should see:

```
PHP Development Server (http://localhost:8080) started
```

Open the app in your browser:

**http://localhost:8080**

---

## 5. Use the web application

### First-time setup

1. Go to **http://localhost:8080/signup.php**
2. Register an admin account with:
   - First and last name
   - Email
   - Phone number
   - National ID (used as your login credential)
3. Go to **http://localhost:8080** and sign in with your **email** and **national ID**

### Main pages

| Page | URL | Description |
|------|-----|-------------|
| Login | `/index.php` | Admin sign-in |
| Sign up | `/signup.php` | Admin registration |
| Dashboard | `/dashboard.php` | Overview statistics |
| Clients | `/clients.php` | Register and list clients |
| Vehicles | `/vehicles.php` | Register and list vehicles |
| Linkages | `/linkages.php` | Link vehicles to clients with plate numbers |
| Logout | `/logout.php` | End session |

### Typical workflow

1. **Register a client** — Clients → Add Client
2. **Register a vehicle** — Vehicles → Add Vehicle
3. **Create a linkage** — Linkages → Link Vehicle (select client, vehicle, and enter a unique plate number)
4. **View records** — All list pages support pagination (10 records per page)

---

## 6. Test with Postman

All API endpoints return JSON. Protected routes require an active session — log in first, then Postman will store the session cookie automatically.

### Base URL

```
http://localhost:8080
```

### Authentication

**Sign up (no auth required)**

```
POST /api/auth/signup.php
Content-Type: application/json

{
  "first_name": "Jean",
  "last_name": "Uwimana",
  "email": "admin@magerwa.com",
  "phone": "+250788123456",
  "national_id": "1198012345678901"
}
```

**Login (no auth required)**

```
POST /api/auth/login.php
Content-Type: application/json

{
  "email": "admin@magerwa.com",
  "national_id": "1198012345678901"
}
```

### Clients (auth required)

```
POST /api/clients/index.php
Content-Type: application/json

{
  "first_name": "Alice",
  "last_name": "Mukamana",
  "national_id": "1199012345678901",
  "phone": "+250788654321",
  "address": "Kigali, Gasabo"
}
```

```
GET /api/clients/index.php?page=1
```

### Vehicles (auth required)

```
POST /api/vehicles/index.php
Content-Type: application/json

{
  "chassis_number": "JTDBT9235030123456",
  "manufacture_company": "Toyota",
  "manufacture_year": 2022,
  "price": 25000000,
  "model_name": "Land Cruiser"
}
```

```
GET /api/vehicles/index.php?page=1
```

### Linkages (auth required)

```
POST /api/linkages/index.php
Content-Type: application/json

{
  "vehicle_id": 1,
  "client_id": 1,
  "plate_number": "RAB 123 A"
}
```

```
GET /api/linkages/index.php?page=1
```

### Quick test with curl

```bash
# Sign up
curl -X POST http://localhost:8080/api/auth/signup.php \
  -H "Content-Type: application/json" \
  -d '{"first_name":"Jean","last_name":"Uwimana","email":"admin@magerwa.com","phone":"+250788123456","national_id":"1198012345678901"}'

# Login and save session cookie
curl -c cookies.txt -X POST http://localhost:8080/api/auth/login.php \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@magerwa.com","national_id":"1198012345678901"}'

# Create a client (uses saved cookie)
curl -b cookies.txt -X POST http://localhost:8080/api/clients/index.php \
  -H "Content-Type: application/json" \
  -d '{"first_name":"Alice","last_name":"Mukamana","national_id":"1199012345678901","phone":"+250788654321","address":"Kigali, Gasabo"}'
```

---

## 7. Add data directly in the DBMS

You can also insert records directly in MySQL (e.g. via phpMyAdmin, DBeaver, or the CLI):

```bash
mysql -u root -p magerwa_vtms
```

Example:

```sql
INSERT INTO clients (first_name, last_name, national_id, phone, address)
VALUES ('Bob', 'Nshimiyimana', '1198812345678901', '+250788111222', 'Kigali, Nyarugenge');
```

Refer to `database/schema.sql` for the full table structure and constraints.

---

## Project structure

```
y1/
├── api/                    # REST API endpoints
│   ├── auth/               # Signup & login
│   ├── clients/
│   ├── vehicles/
│   └── linkages/
├── assets/css/             # Custom styles
├── config/                 # Database configuration
├── database/               # SQL schema
├── includes/               # Shared PHP logic
├── index.php               # Login page
├── signup.php
├── dashboard.php
├── clients.php
├── vehicles.php
├── linkages.php
├── logout.php
└── router.php              # PHP built-in server router
```

---

## Troubleshooting

| Problem | Solution |
|---------|----------|
| `Can't connect to MySQL` | Ensure MySQL/MariaDB is running. If using Docker, confirm the container is up with `docker ps`. |
| `Access denied for user 'root'` | Update `DB_USER` and `DB_PASS` in `config/database.php`. |
| `No such file or directory` (PDO) | Change `DB_HOST` from `localhost` to `127.0.0.1`. |
| `401 Unauthorized` on API calls | Log in via `/api/auth/login.php` first so the session cookie is sent with requests. |
| Page not found on PHP server | Always start the server with `router.php`: `php -S localhost:8080 -t . router.php` |
| Port 8080 already in use | Use a different port: `php -S localhost:9000 -t . router.php` |

---

## Production note

The included `php -S` server is for **local development only**. For production, deploy behind **Apache** or **Nginx** with the project root as the document root, and ensure `mod_rewrite` (Apache) or equivalent is configured if needed.
