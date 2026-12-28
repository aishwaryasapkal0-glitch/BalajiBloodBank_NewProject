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
| Change Password | Update the account password |<img width="1280" height="719" alt="RegisterPage png" src="https://github.com/user-attachments/assets/5790ae32-6b9c-46b6-9577-b55796fdcb9f" />
<img width="1280" height="675" alt="ProductPage" src="https://github.com/user-attachments/assets/30f33352-de2c-47e8-85a8-e10fefdf95f7" />
<img width="800" height="449" alt="ProductList" src="https://github.com/user-attachments/assets/adc00d82-a88f-4efc-aac1-f5558347d8f9" />
<img width="1280" height="665" alt="ProductInfoPage" src="https://github.com/user-attachments/assets/5c86e0ee-8d9e-4ca6-8307-c2c8c6a66777" />
<img width="1280" height="683" alt="Order Page" src="https://github.com/user-attachments/assets/15e378de-5567-4872-838c-abf7a503ea8a" />
<img width="1280" height="719" alt="LoginPage" src="https://github.com/user-attachments/assets/54199b95-6cb5-4f43-8e62-2dd3c70193f0" />
<img width="1280" height="648" alt="HomePage" src="https://github.com/user-attachments/assets/8a7013d3-1d30-4896-8bf9-13476305eb19" />
<img width="1280" height="683" alt="ContactForm" src="https://github.com/user-attachments/assets/3286dfcb-b58e-47e1-93c6-4c63e634bfb7" />
<img width="1280" height="682" alt="Checkout Page" src="https://github.com/user-attachments/assets/51fe2ab9-95ca-4eee-b4d8-103402b2096e" />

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

