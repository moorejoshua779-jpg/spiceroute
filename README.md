# spiceroute
SpiceRoute Transit

SpiceRoute Transit is a full-stack commuter route and fare management web application designed for Grenada's public bus network. It provides commuters and transit staff with a centralized portal to browse active bus corridors, estimate passenger fares in Eastern Caribbean Dollars (EC$), manage route schedules and statuses, and submit route delay or stop inquiries.

Features

User Authentication & Session Protection: Secure login and registration system using PHP password_hash() / password_verify() and session-based access control.

Commuter Dashboard (index.php): Displays live summary metrics (total routes, active services, and delayed/diverted routes) alongside an interactive Quick Fare Estimator.

Bus Route Management (routes.php): Full Create, Read, Update, and Delete (CRUD) functionality for bus routes, complete with live client-side and server-side search and status filtering (Active, Delayed, Diverted).

Bus Zone Overview (about.php): Outlines Grenada's bus zone corridors across St. George, western coastal routes, and eastern/northern parishes.

Commuter Contact Portal (contact.php): Allows commuters to report route delays, suggest stop updates, or ask fare questions, storing submissions directly in MySQL with a live character counter.

Responsive UI & Client-Side Interactivity (js/main.js): Includes active navigation highlighting, dismissible alert banners, live route count badges, automatic uppercase formatting for route codes, and real-time character counting.

Technology Stack

Front-End: HTML5, CSS3, Vanilla JavaScript (ES6)

Back-End: PHP 8+ (PDO with prepared statements)

Database: MySQL / MariaDB (spiceroute_db)

Local Server Environment: XAMPP (Apache + MySQL)

Version Control: Git & GitHub (feature-branch and Pull Request workflow)

Project Structure

spiceroute/
├── css/                # Stylesheets for responsive layout, forms, tables, and alerts
├── images/             # Visual assets and icons
├── includes/           # Reusable layout partials (header.php, footer.php)
├── js/
│   └── main.js         # Client-side interactivity and UI enhancements
├── sql/
│   └── schema.sql      # Database schema and initial seed data
├── about.php           # Grenada bus zone overview page
├── contact.php         # Commuter feedback and inquiry form
├── db.php              # PDO database connection configuration
├── index.php           # Authenticated dashboard and Quick Fare Estimator
├── login.php           # User sign-in and account registration
├── logout.php          # Session termination handler
├── routes.php          # Route search, filtering, and CRUD management
└── README.md           # Project documentation


Local Setup & Installation

Clone or Download the Repository:
Place the spiceroute/ folder inside your local web server's document root (for example, C:\xampp\htdocs\spiceroute).

Start Apache & MySQL:
Open the XAMPP Control Panel and start both Apache and MySQL.

Import the Database:

Open http://localhost/phpmyadmin in your browser.

Create a database named spiceroute_db (or import sql/schema.sql directly to create the database and tables: users, routes, and contact_messages).

Configure Database Connection:
Verify the credentials in db.php match your local MySQL settings (host: localhost, dbname: spiceroute_db, username: root, password: "").

Launch the Application:
Navigate to http://localhost/spiceroute/login.php, register an account or sign in, and explore the portal.

Database Schema Overview

users: Stores registered user IDs, full names, unique email addresses, hashed passwords, and timestamps.

routes: Stores unique route codes (e.g., SG-GA-01), bus zones, origin terminals, destinations, fares (DECIMAL(6,2)), and service statuses.

contact_messages: Logs commuter names, email addresses, subjects, message bodies, and submission timestamps.

License

Developed for academic coursework (Web Design Final Project).
