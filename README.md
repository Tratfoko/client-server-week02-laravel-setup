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
| PHP              | Insert PHP version      |
| Laravel          | Insert Laravel version  |
| Composer         | Insert Composer version |
| Git              | Insert Git version      |
| MySQL            | Insert MySQL version    |
| VS Code          | Insert VS Code version  |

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

### 1. Composer was not recognized

The terminal displayed an error stating that Composer was not recognized as a command.

### 2. PHP PATH issue

PHP commands did not work because the PHP installation path was not configured properly.

### 3. Git push rejection error

The project could not be pushed to GitHub because the remote repository already contained files.

---

# 7. Solutions

### 1. Composer solution

Composer was reinstalled and added to the system PATH.

### 2. PHP solution

The PHP directory was added to the Windows environment variables.

### 3. Git solution

The repository history was synchronized and conflicts were resolved using Git commands.

---

# 8. Screenshots

| Screenshot           | Description                                |
| -------------------- | ------------------------------------------ |
| PHP_version.png      | Displays the installed PHP version         |
| Composer_version.png | Displays the Composer version              |
| laravel_version.png  | Displays the Laravel version               |
| git_version.png      | Displays the Git version                   |
| MySql_version.png    | Displays the MySQL version                 |
| vscode.png           | Displays the project in Visual Studio Code |
| homepage.png         | Displays the Laravel homepage              |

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
