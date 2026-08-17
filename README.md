# Electricity Bill Calculator using PHP

A responsive web application to calculate electricity bills based on unit consumption using a slab-based tariff system.

**Author:** Jasleen Kaur Multani (12410014)

---

## 📋 Project Description

This web application accepts electricity consumption in units and calculates the bill according to the following tariff structure:

| Slab | Units | Rate (₹/unit) |
|------|-------|----------------|
| 1 | First 50 units | ₹3.50 |
| 2 | Next 100 units (51–150) | ₹4.00 |
| 3 | Next 100 units (151–250) | ₹5.20 |
| 4 | Above 250 units | ₹6.50 |

---

## 🛠 Software Requirements

| Software | Version | Purpose |
|----------|---------|---------|
| PHP | 8.0+ | Server-side processing & bill calculation |
| Apache / XAMPP / MAMP | Latest | Web server to serve PHP files |
| Bootstrap | 5.3 | Responsive UI framework |
| jQuery | 3.7+ | Client-side form validation |
| Web Browser | Chrome / Firefox / Edge | To view the application |
| Git | 2.x+ | Version control |

### Optional Tools
- **XAMPP** (Recommended for Windows) – Includes Apache + PHP + MySQL
- **MAMP** (Recommended for macOS) – Includes Apache + PHP + MySQL
- **VS Code / Any IDE** – For editing source code

---

## 📁 Project Structure

```
electricity_bill_php/
├── css/
│   └── style.css               # Custom stylesheet
├── js/
│   └── validation.js           # jQuery validation & calculation logic
├── includes/
│   └── calculate.php           # PHP server-side bill calculation functions
├── index.php                   # Main PHP application (entry point)
├── index.html                  # Standalone HTML preview version
└── README.md                   # Project documentation
```

---

## 🚀 How to Run

### Method 1: Using XAMPP / MAMP
1. Install [XAMPP](https://www.apachefriends.org/) or [MAMP](https://www.mamp.info/).
2. Copy the `electricity_bill_php` folder into the `htdocs` (XAMPP) or `htdocs` (MAMP) directory.
3. Start Apache from the XAMPP/MAMP control panel.
4. Open your browser and navigate to:
   ```
   http://localhost/electricity_bill_php/
   ```

### Method 2: Using PHP Built-in Server
1. Make sure PHP is installed on your system.
2. Open a terminal and navigate to the project folder:
   ```bash
   cd electricity_bill_php
   ```
3. Start the PHP development server:
   ```bash
   php -S localhost:8000
   ```
4. Open your browser and go to:
   ```
   http://localhost:8000
   ```

### Method 3: Open `index.html` Directly
- Simply open `index.html` in any modern browser for a standalone version that uses JavaScript for calculations.

---

## ✅ Features

- **Responsive Design** – Built with Bootstrap 5, works on desktop, tablet, and mobile.
- **Input Validation** – jQuery-based client-side validation with user-friendly error messages.
- **Server-Side Processing** – PHP handles bill calculation on the backend.
- **Slab-wise Breakdown** – Displays detailed breakdown of charges per tariff slab.
- **Clean UI** – Professional card-based layout with tariff reference table.

---

## 📸 Screenshots

> Screenshots of the working application are included in the submission.

---

## 📄 License

This project is developed as part of a Web Technology assignment at VIT.
