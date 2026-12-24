# Student Result Management System

\<p align="center">   A web-based platform for managing student academic records, examination results, and administrative activities. \</p>

\<p align="center">   \<img src="[https://img.shields.io/badge/PHP-Backend-777BB4?style=for-the-badge&logo=php&logoColor=white](https://img.shields.io/badge/PHP-Backend-777BB4?style=for-the-badge\&logo=php\&logoColor=white)" />   \<img src="[https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge\&logo=mysql\&logoColor=white)" />   \<img src="[https://img.shields.io/badge/HTML-Frontend-E34F26?style=for-the-badge&logo=html5&logoColor=white](https://img.shields.io/badge/HTML-Frontend-E34F26?style=for-the-badge\&logo=html5\&logoColor=white)" />   \<img src="[https://img.shields.io/badge/JavaScript-Frontend-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black](https://img.shields.io/badge/JavaScript-Frontend-F7DF1E?style=for-the-badge\&logo=javascript\&logoColor=black)" /> \</p>

## Overview

The **Student Result Management System (SRMS)** is a web application developed to simplify the management of student academic information and examination results.

It provides a centralized platform for maintaining student records, managing results, organizing class information, and handling administrative activities.

The project is built using PHP and MySQL, with a frontend developed using HTML, CSS, and JavaScript.

## Key Features

- **Student Management** – Maintain student-related information and records.
- **Result Management** – Manage academic examination results.
- **Class Management** – Organize class-related information.
- **Notice Management** – Manage and publish notices.
- **Student Queries** – Handle student queries through the application.
- **Admin Panel** – Centralized administrative management.

## Technology Stack

| Layer           | Technologies            |
| --------------- | ----------------------- |
| Frontend        | HTML5, CSS3, JavaScript |
| Backend         | PHP                     |
| Database        | MySQL                   |
| Styling         | CSS, SASS               |
| Local Server    | Apache (XAMPP)          |
| Version Control | Git, GitHub             |

## Project Structure

```text
Student-Result-Management-System/
│
├── css/                 # Stylesheets
├── fonts/               # Font resources
├── images/              # Image assets
├── includes/            # Shared PHP files and configuration
├── js/                  # JavaScript files
├── sass/                # SASS source files
├── index.php            # Application entry point
└── README.md            # Project documentation
```

## Getting Started

Follow these instructions to set up the project locally.

### Prerequisites

Make sure you have installed:

- [XAMPP](https://www.apachefriends.org/)
- [Git](https://git-scm.com/)
- A modern web browser

### Installation

**1. Clone the repository**

```bash
git clone https://github.com/smritisharma16/Student-Result-Management-System.git
```

**2. Move into the project directory**

```bash
cd Student-Result-Management-System
```

**3. Configure XAMPP**

- Open XAMPP Control Panel.
- Start Apache and MySQL.
- Place the project inside the `htdocs` directory.

**4. Set up the database**

- Open `http://localhost/phpmyadmin`.
- Create the database required by the application.
- Import the database SQL file provided separately by the project maintainer.
- Configure the database connection in `includes/config.php`.

**5. Run the application**

Open your browser and visit:

```text
http://localhost/srms/
```

## Database Configuration

Update the database connection settings in:

```text
includes/config.php
```

Use your local MySQL credentials and the database name configured during setup.

**Security:** Database configuration files, passwords, and sensitive student information should never be committed to the public repository.

## Version Control & Collaboration

This project is maintained using Git and GitHub.

To get the latest updates:

```bash
git pull origin main
```

To contribute changes:

```bash
git add .
git commit -m "Describe your changes"
git push origin main
```

For major changes, create a separate branch and submit a Pull Request for review.

## Future Improvements

- Enhanced dashboard and reporting.
- Improved user experience and responsive design.
- Additional validation and security enhancements.
- Better academic performance analytics.

## Repository

**GitHub:** [Student-Result-Management-System](https://github.com/smritisharma16/Student-Result-Management-System)

## License

No license has currently been specified for this repository. All rights are reserved by the repository owner unless a license is added.

---

\<p align="center">   \<b>Student Result Management System\</b>\<br/>   Developed as an academic web development project. \</p>
