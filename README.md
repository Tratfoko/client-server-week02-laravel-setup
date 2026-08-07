# Client Server Week 02 Laravel Setup

## Student Information

**Name:** Ernest James R. De Leon

**Course:** BSIT 3C

---

# 1. Introduction

## Brief Overview of Laravel

Laravel is a modern PHP framework that follows the Model-View-Controller (MVC) architecture. It provides tools and features for routing, database management, authentication, and web application development, making it easier to build scalable and maintainable applications.

## Importance of Client-Server Technologies

Client-server technologies enable communication between users and servers. The client sends requests, while the server processes the requests and returns the necessary data. This architecture is essential for modern web applications because it improves security, organization, and performance.

## Purpose of the Project

The purpose of this project is to install and configure a Laravel development environment, understand the structure of a Laravel application, and learn the fundamentals of client-server development.

---

# 2. Objectives

The following objectives were achieved during this activity:

1. Install and configure PHP, Composer, Laravel, Git, MySQL, and Visual Studio Code.
2. Create and run a Laravel project successfully.
3. Understand the basic structure of Laravel applications.
4. Learn how to use Git and GitHub for version control.
5. Document the Laravel installation and setup process.
6. Understand the importance of client-server technologies.

---

# 3. Development Environment

| Component        | Version                 |
| ---------------- | ----------------------- |
| Operating System | Windows 11              |
| PHP              | 8.5.6 PHP version       |
| Laravel          | 5.31.0 Laravel version  |
| Composer         | 2.9.8 Composer version  |
| Git              | 2.51.0 Git version      |
| MySQL            | 8.0.43 MySQL version    |
| VS Code          | 1.132.0 VS Code version |

---

# 4. Installation Steps

## Step 1: Verify PHP Installation

Command:

```bash
php -v
```

Screenshot:

![PHP](screenshots/PHP_version.png)

---

## Step 2: Verify Composer Installation

Command:

```bash
composer -V
```

Screenshot:

![Composer](screenshots/Composer_version.png)

---

## Step 3: Verify Laravel Installation

Command:

```bash
php artisan --version
```

Screenshot:

![Laravel](screenshots/laravel_version.png)

---

## Step 4: Verify Git Installation

Command:

```bash
git --version
```

Screenshot:

![Git](screenshots/git_version.png)

---

## Step 5: Verify MySQL Installation

Command:

```bash
mysql --version
```

Screenshot:

![MySQL](screenshots/MySql_version.png)

---

## Step 6: Open the Project in Visual Studio Code

Open the Laravel project using:

```bash
code .
```

Screenshot:

![VS Code](screenshots/vscode.png)

---

## Step 7: Run the Laravel Development Server

Command:

```bash
php artisan serve
```

Open the application using:

```text
http://127.0.0.1:8000
```

Screenshot:

![Homepage](screenshots/homepage.png)

---

# 5. Project Structure

## app/

Contains the application's business logic, controllers, models, and other PHP classes.

## routes/

Contains route definitions that determine how requests are handled.

## resources/

Contains views, CSS, JavaScript, and other frontend resources.

## public/

Contains publicly accessible files and serves as the application's entry point.

## config/

Contains all configuration files for the Laravel application.

## database/

Contains migrations, factories, and seeders used for database management.

---

# 6. Problems Encountered

### 1. PHP PATH issue

PHP commands did not work because the PHP installation path was not configured properly.

### 2. Git push rejection error

GitHub rejected the push because the remote repository already contained files that were not present in the local repository.

### 3. Composer was not recognized

Composer was not recognized as a command in the terminal.

---

# 7. Solutions

### 1. PHP solution

The PHP installation directory was added to the Windows environment variables, and the installation was verified using:

### 2. Git solution

The local and remote repositories were synchronized by pulling the remote changes, resolving conflicts, and then pushing the project again.

### 3. Composer solution

Installed Composer correctly and added it to the system PATH.

---

# 8. Screenshots

| Screenshot           | Description                                   |
| -------------------- | --------------------------------------------- |
| PHP_version.png      | ![PHP](screenshots/PHP_version.png)           |
| Composer_version.png | ![Composer](screenshots/Composer_version.png) |
| laravel_version.png  | ![Laravel](screenshots/laravel_version.png)   |
| git_version.png      | ![Git](screenshots/git_version.png)           |
| MySql_version.png    | ![MySQL](screenshots/MySql_version.png)       |
| vscode.png           | ![VS Code](screenshots/vscode.png)            |
| homepage.png         | ![Homepage](screenshots/homepage.png)         |

---

# 9. Reflection

During this activity, I learned how to install and configure a Laravel development environment. I gained knowledge about the relationship between PHP, Composer, Laravel, Git, MySQL, and Visual Studio Code. I also learned how to use Git and GitHub for version control and project management.

One of the challenges I encountered was configuring the development tools properly. Composer and PHP initially had configuration issues, and GitHub rejected some of my push attempts due to conflicts between the local and remote repositories. Resolving these problems helped me improve my troubleshooting and problem-solving skills.

Laravel is important in client-server development because it provides an organized framework for building secure and maintainable web applications. It simplifies tasks such as routing, database management, and application configuration.

The knowledge gained from this activity will help me in future software development projects because I now understand how to prepare a development environment, manage source code using Git, and build applications using a professional framework. These skills are essential for creating larger applications and collaborating with other developers.

---

# 10. References

Laravel. (2026). _Laravel Documentation_. https://laravel.com/docs

PHP Group. (2026). _PHP Documentation_. https://www.php.net/docs.php

Composer. (2026). _Composer Documentation_. https://getcomposer.org/doc/

Git. (2026). _Git Documentation_. https://git-scm.com/doc
