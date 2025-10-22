# VIN Quote Generator – Dashboard (Backend)

This repository contains the **admin dashboard and backend system** for the VIN Quote Generator project.  
It allows authorized users to manage VIN reports, user data, and generated quotes through a secure, PHP-based interface.

## 📁 Project Structure
```
dist/           → Assets for dashboard UI (CSS, JS, etc.)  
.htaccess       → Apache configuration for routing and security  
cpic.php        → Handles customer or quote image processing  
dashboard.php   → Main admin dashboard interface  
dbcon.php       → Database connection configuration  
footer.php      → Common footer include  
header.php      → Common header include  
index.php       → Admin login page  
logout.php      → Session termination script  
logprocess.php  → Handles authentication and log entries  
logs.php        → Displays user activity and system logs  
Page Template.php → Template file for new pages  
process.php     → Handles VIN report processing  
queries.php     → Database queries for reports and quotes  
queriesvw.php   → Query view script for displaying data  
```

## ⚙️ Technologies Used
- **PHP** – Backend logic and server-side processing  
- **MySQL** – Database for VIN data, users, and reports  
- **HTML5 / CSS3 / JavaScript** – Dashboard interface  
- **Apache** – Server configuration and routing  

## 🔐 Features
- Secure admin login and session management  
- Manage VIN reports and user data  
- View and generate quotes based on VIN results  
- Access logs and activity tracking  
- Modular and reusable PHP structure  
- Responsive dashboard interface  

## 🛠️ Setup Instructions
1. **Clone the repository:**
   ```bash
   git clone https://github.com/your-username/Vin-Quote-Generator-Dashboard.git
   ```
2. **Import the database**:
   - Open `phpMyAdmin`
   - Create a new database (e.g., `vin_quote_dashboard`)
   - Import the SQL file located in `/config` or `/dist` if provided

3. **Update configuration:**
   - Open `dbcon.php`
   - Set your database credentials:
     ```php
     $host = "localhost";
     $username = "root";
     $password = "";
     $database = "vin_quote_dashboard";
     ```

4. **Run the project locally** using XAMPP, WAMP, or any PHP-supported environment.

5. **Access the dashboard**:
   ```
   http://localhost/Vin-Quote-Generator-Dashboard/
   ```

## 📜 License
This project is licensed under the **All Rights Reserved** license.  
No part of this code may be copied, used, or distributed without prior permission.
