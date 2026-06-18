# EffiWorkManager

A full-stack web application for managing craftsman/handyman service businesses — built as a university group project. The system handles customer management, work order tracking, employee administration, time tracking, vacation requests and cost reporting through three role-based dashboards (Administrator, Project Manager, Craftsman).

## 🎯 Overview

EffiWorkManager digitizes the day-to-day operations of a small craftsman business ("Handwerksbetrieb"):

- **Office/Management side:** manage customers, create and assign work orders, track employee data, approve vacation requests, view cost reports and dashboards.
- **Field worker side:** craftsmen log in from their work phone to view assigned jobs, log working hours per project, create ad-hoc jobs on-site, and review completed work history.

## ✨ Key Features

- 🔐 **Secure authentication** — password hashing with `password_verify()`, session-based access control
- 👥 **Role-based permissions** — Administrator, Projektmanager and Handwerker each see a tailored view
- 🧑‍💼 **Customer management (CRM)** — searchable customer list, contact details, linked work orders (active & completed)
- 🛠️ **Work order management** — create, assign, edit and track jobs; link multiple craftsmen to a single order
- ⏱️ **Time tracking** — craftsmen log daily working hours per assigned project
- 🌴 **Vacation management** — request, approve/reject and track employee vacation
- 💰 **Cost & reporting dashboard** — aggregated views of hours worked, costs and completed orders
- 🗄️ **Relational database design** — 8 normalized MySQL tables modeling the full domain

## 🏗️ Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP (procedural, prepared statements via `mysqli`) |
| Database | MySQL / phpMyAdmin |
| Frontend | HTML5, CSS3, JavaScript, Bootstrap (SB Admin template), DataTables.js |
| Auth | PHP Sessions, `password_hash()` / `password_verify()` |

## 🗄️ Database Schema

The MySQL database (`benutzer`) consists of 8 core tables:

| Table | Purpose |
|---|---|
| `customer` | Customer master data (name, address, phone) |
| `auftrag` | Work orders (status, estimated duration, linked customer) |
| `auftrag_mitarbeiter` | Many-to-many link between orders and assigned craftsmen |
| `mitarbeiter` | Employee login & core data |
| `mitarbeiterdaten` | Extended employee data (health insurance, chamber of crafts, contact) |
| `arbeitszeiterfassung` | Daily logged working hours per order/employee |
| `kosten` | Cost entries linked to orders |
| `urlaub` | Vacation requests and approval status |

## 📂 Project Structure

```
customerworkmanagement-master/
├── index.php              # Main dashboard / entry point
├── login.html / login.php # Authentication
├── connection.php         # Database connection
├── customer.php / addkunde.php / editc.php   # Customer CRUD
├── auftrag.php / addauftrag.php / editauftrag.php  # Work order CRUD
├── Mitarbeiterverwaltung.php / addMitarbeiterverwaltung.php  # Employee management
├── zeiterfassung.php / editzeiterfassung.php # Time tracking
├── urlaubs.php / urlaubsgehnemigung.php       # Vacation requests
├── kosten.php / editkosten.php                # Cost management
├── report.php                                 # Reporting dashboard
├── css/                    # Stylesheets
└── js/                     # Client-side scripts (DataTables, charts)
```

## 🚀 Setup

**Requirements:** Apache (or any PHP-capable webserver), PHP, MySQL, phpMyAdmin

1. Create a new empty database in phpMyAdmin named `benutzer`
2. Import the database schema (8 tables: `arbeitszeiterfassung`, `auftrag_mitarbeiter`, `auftrag`, `customer`, `kosten`, `mitarbeiter`, `mitarbeiterdaten`, `urlaub`)
3. Upload the project files to your webserver's document root
4. Navigate to `localhost/<project-path>/login.html`

## 👤 My Contribution

This was a group project developed during my studies in Applied Informatics at Hochschule Mainz. As the team's main developer, I contributed across most of the application's modules and designed the **automatic database schema setup**: on first run, the application checks whether each required table exists (`SHOW TABLES LIKE ...`) and creates it automatically if missing — removing the need to manually import a SQL dump before deployment.

## 📌 Notes

This project was built for educational purposes to practice full-stack web development with a classic PHP/MySQL stack, relational database design, and role-based access control in a realistic business domain.
