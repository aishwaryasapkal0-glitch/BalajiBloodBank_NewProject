# Balaji Blood Bank Management System

## Overview
Balaji Blood Bank Management System is a web application built with PHP and MySQL. It brings blood donors and people who need blood on to one platform, and gives the administrator a panel to manage the data.

## Problem Statement
In an emergency, finding a suitable donor by phone calls or paper records takes time. This system keeps donor information in a database so that it can be searched quickly.

## Objectives
- Maintain donor records in one place
- Make it easy to search for donors
- Allow users to send blood requests
- Help the administrator manage donors, requests and website content

## Modules

### 1. User Module
| Page | Purpose |
|------|---------|
| Sign up / Login | Create an account and sign in |
| Profile | View and update donor details |
| Change Password | Update the account password |
| Donor List | Browse donors |
| Search Donor | Find donors |
| Contact Donor | Send a blood request |
| Requests Received | View requests from others |
| Payment | Payment page with a thank-you screen |
| Contact Us | Send a query to the administrator |

### 2. Admin Module
| Page | Purpose |
|------|---------|
| Dashboard | Overview of the system |
| Blood Groups | Add and manage blood groups |
| Donors | Add and view donors |
| Requests | View blood requests |
| Queries | Manage contact form messages |
| Pages | Edit website content and contact details |
| Records | Download records |

## How It Works
1. A donor registers with personal and blood group details.
2. A user searches for a suitable donor.
3. The user sends a blood request to the donor.
4. The donor views the request after logging in.
5. The administrator monitors donors, requests and queries.

## Tech Stack
- **Frontend:** HTML, CSS, JavaScript, Bootstrap, jQuery
- **Backend:** PHP
- **Database:** MySQL
- **Server:** Apache (XAMPP)

## Installation
1. Install XAMPP and start Apache and MySQL.
2. Clone this repository.
3. Copy the `bbdms` folder (inside `New folder (2)`) into `xampp/htdocs`.
4. Create a database named `bbdms` in phpMyAdmin.
5. Import `New folder/SQL File/bbdms.sql`.
6. Check the database details in both `includes/config.php` files.
7. Open `http://localhost/bbdms/` (admin panel: `http://localhost/bbdms/admin/`).

## Future Scope
- SMS or email alerts for blood requests
- Location-based donor search
- Blood stock management
- Mobile application

## Author
**Aishwarya Sapkal**
EOF

