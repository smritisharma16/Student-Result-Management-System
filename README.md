# Student Result Management System (SRMS)

\<p align="center">   A web-based platform for managing student academic records, examination results, and administrative activities. \</p>

\<p align="center">   \<img src="[https://img.shields.io/badge/PHP-Backend-777BB4?style=for-the-badge&logo=php&logoColor=white](https://img.shields.io/badge/PHP-Backend-777BB4?style=for-the-badge\&logo=php\&logoColor=white)" />   \<img src="[https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge\&logo=mysql\&logoColor=white)" />   \<img src="[https://img.shields.io/badge/HTML5-Frontend-E34F26?style=for-the-badge&logo=html5&logoColor=white](https://img.shields.io/badge/HTML5-Frontend-E34F26?style=for-the-badge\&logo=html5\&logoColor=white)" />   \<img src="[https://img.shields.io/badge/CSS3-Styling-1572B6?style=for-the-badge&logo=css3&logoColor=white](https://img.shields.io/badge/CSS3-Styling-1572B6?style=for-the-badge\&logo=css3\&logoColor=white)" />   \<img src="[https://img.shields.io/badge/JavaScript-Frontend-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black](https://img.shields.io/badge/JavaScript-Frontend-F7DF1E?style=for-the-badge\&logo=javascript\&logoColor=black)" /> \</p>

---

## Overview

The **Student Result Management System (SRMS)** is a web-based application developed to simplify the management of student academic information and examination results.

It provides a centralized platform for maintaining student records, managing examination results, organizing class information, and handling administrative activities.

The application uses PHP for server-side development and MySQL for database management, with HTML, CSS, JavaScript, and SASS for the frontend.

## Key Features

- **Student Management** – Maintain student information and academic records.
- **Result Management** – Manage examination results and student performance records.
- **Class Management** – Organize class-related information.
- **Notice Management** – Manage and publish important notices.
- **Student Queries** – Handle student queries through the application.
- **Admin Panel** – Centralized interface for administrative activities.

## Technology Stack

| Category        | Technology              |
| --------------- | ----------------------- |
| Frontend        | HTML5, CSS3, JavaScript |
| Backend         | PHP                     |
| Database        | MySQL                   |
| Styling         | CSS, SASS               |
| Local Server    | Apache (XAMPP)          |
| Version Control | Git and GitHub          |

## Project Structure

```text
Student-Result-Management-System/
│
├── css/                 # Stylesheets
├── fonts/               # Font resources
├── images/              # Images and visual assets
├── includes/            # Shared PHP files and configuration
├── js/                  # JavaScript files
├── sass/                # SASS source files
├── index.php            # Application entry point
└── README.md            # Project documentation
```

## Getting Started

Follow these steps to run the project on your local machine.

### Prerequisites

Make sure you have installed:

- [XAMPP](https://www.apachefriends.org/)
- [Git](https://git-scm.com/)
- A modern web browser

### Installation and Setup

**1. Clone the repository**

```bash
git clone https://github.com/smritisharma16/Student-Result-Management-System.git
```

**2. Navigate to the project directory**

```bash
cd Student-Result-Management-System
```

**3. Configure XAMPP**

- Open the XAMPP Control Panel.
- Start Apache and MySQL.
- Place the project folder inside the XAMPP `htdocs` directory.

**4. Configure the database**

- Open phpMyAdmin at `http://localhost/phpmyadmin`.
- Create the database required by the application.
- Import the database SQL file provided separately by the project maintainer.
- Configure the database connection in `includes/config.php`.

**5. Run the application**

Open your browser and visit:

```text
http://localhost/srms/
```

## Database Configuration

The database connection is configured in:

```text
includes/config.php
```

Update the database name, username, password, and host according to your local MySQL setup.

> **Security Note:** Database credentials, private configuration files, and sensitive student information should never be committed to the public repository.

## Collaboration and Contribution

Contributions and improvements are welcome.

To get the latest project updates:

```bash
git pull origin main
```

To submit your changes:

```bash
git add .
git commit -m "Describe your changes"
git push origin main
```

For larger changes, create a separate branch and submit a Pull Request for review.

## Future Enhancements

- Improved dashboard and reporting features.
- Enhanced user interface and responsive design.
- Additional validation and security improvements.
- Academic performance analytics.

## Repository

\<p align="center">   \<a href="[https://github.com/smritisharma16/Student-Result-Management-System](https://github.com/smritisharma16/Student-Result-Management-System)">     \<strong>Student Result Management System – GitHub Repository\</strong>   \</a> \</p>

## License

No license has currently been specified for this repository. All rights are reserved by the repository owner unless a license is added.

---

\<p align="center">   \<strong>Student Result Management System\</strong>\<br/>   Developed as an academic web development project. \</p>
