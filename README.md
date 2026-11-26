# LeadFlow – Mini CRM & Lead Management System

LeadFlow is a web-based Customer Relationship Management (CRM) application developed for BizLeap INC. It helps businesses manage potential customers, track lead progress, and monitor important sales statistics through a centralized dashboard.

## Features

- Secure admin login and logout
- Dashboard with lead statistics
- Add new leads
- View all leads
- Search leads by name, email, or company
- Filter leads by status
- Edit lead details and update status
- Delete leads
- Responsive dashboard design
- REST-style PHP APIs
- MySQL database integration

## Technology Stack

**Frontend**
- HTML5
- CSS3
- JavaScript

**Backend**
- PHP
- PDO

**Database**
- MySQL

**Development Tools**
- Visual Studio Code
- XAMPP
- phpMyAdmin

## Lead Statuses

- New
- Contacted
- Interested
- Converted
- Lost

## Project Structure

```text
LeadFlow/
├── api/
│   ├── add_lead.php
│   ├── get_leads.php
│   ├── update_lead.php
│   └── delete_lead.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
├── config/
│   └── database.php
├── includes/
│   └── auth.php
├── dashboard.php
├── index.php
├── login.php
├── logout.php
└── README.md

```

## Installation and Setup

1. Install XAMPP.
2. Start Apache and MySQL.
3. Copy the LeadFlow project folder into `C:\xampp\htdocs\`.
4. Open phpMyAdmin.
5. Create a database named `leadflow_db`.
6. Create the required `users` and `leads` tables.
7. Configure your database credentials in `config/database.php`.
8. Create an admin account using a secure password.
9. Open the application in your browser:

   http://localhost/LeadFlow/login.php

## Database

The application uses MySQL to store:
- Admin account information
- Lead contact details
- Company information
- Lead source and status
- Creation and update timestamps

## Security

- Password hashing and verification
- Session-based authentication
- Prepared SQL statements
- Server-side input validation
- Protected API endpoints

## Author

Developed as a Mini CRM / Lead Management System project for BizLeap INC.
