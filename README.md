# Activity 9 - Security and User Authentication

## Description

This project implements a secure authentication system using Laravel. It includes basic security mechanisms to protect modern web applications, strictly separating public content from protected areas.

## Objective

To implement concepts related to security and user authentication, managing session states and database records.

## Features

- **Custom Authentication System:** Functional user registration, login, and logout.
- **Password Encryption:** All user passwords are automatically encrypted in the database using Laravel's Hash facade.
- **Access Control:** \* Unregistered (guest) users are restricted to the `landingpage`.
    - Registered users are granted access to the secure `dashboard`.
- **Dynamic Navigation:** The navigation bar intelligently adapts its options depending on the active user session.

## Technology Stack

- Laravel 12
- HTML5 / Blade Templates
- MySQL (XAMPP stack)
