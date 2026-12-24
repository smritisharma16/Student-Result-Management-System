\# Student Result Management System (SRMS)



A web-based Student Result Management System developed using PHP and MySQL. The project is designed to manage student-related academic information and results through a centralized web application.



\## Tech Stack



\- \*\*Frontend:\*\* HTML, CSS, JavaScript

\- \*\*Backend:\*\* PHP

\- \*\*Database:\*\* MySQL

\- \*\*Local Development Environment:\*\* XAMPP

\- \*\*Version Control:\*\* Git and GitHub



\## Features



\- Student information management

\- Student result management

\- Admin-side management

\- Class-related records

\- Notice management

\- Student queries



\*Note: Features depend on the modules currently implemented in the project.\*



\## Project Structure



```text

srms/

│

├── css/                  # Stylesheets

├── fonts/                # Font files

├── images/               # Images and assets

├── includes/              # Configuration and shared PHP files

├── js/                   # JavaScript files

├── sass/                 # SASS source files

├── index.php              # Application entry point (if configured)

├── README.md              # Project documentation

└── ...

```



\## Requirements



\- XAMPP

\- PHP

\- MySQL

\- Web browser

\- Git



\## Installation and Setup



\### 1. Clone the repository



```bash

git clone https://github.com/smritisharma16/Student-Result-Management-System.git

```



\### 2. Move the project into XAMPP



Place the project folder inside:



```text

C:\\xampp\\htdocs\\

```



\### 3. Start XAMPP



Start the following services from the XAMPP Control Panel:



\- Apache

\- MySQL



\### 4. Configure the database



1\. Open phpMyAdmin at `http://localhost/phpmyadmin`.

2\. Create the database required by the application.

3\. Import the project's database SQL file, obtained securely from the project maintainer.

4\. Configure the database connection in `includes/config.php`.



\*\*Important:\*\* Database credentials and SQL files containing private or real student information are not included in this public repository.



\### 5. Run the application



Open the project in your browser:



```text

http://localhost/srms/

```



\## Git Collaboration



To get the latest changes:



```bash

git pull origin main

```



To submit your changes:



```bash

git add .

git commit -m "Describe your changes"

git push origin main

```



For larger changes, create a separate branch and submit a pull request.



\## Repository



\[Student Result Management System – GitHub](https://github.com/smritisharma16/Student-Result-Management-System)



\## Security Notes



\- Do not upload database passwords or credentials.

\- Do not commit `includes/config.php`.

\- Do not upload real student records or sensitive database exports.

\- Keep local configuration files private.



\---



\*\*Student Result Management System (SRMS)\*\*

