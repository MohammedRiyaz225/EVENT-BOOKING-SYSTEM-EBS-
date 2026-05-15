# Software Requirements Specification (SRS)
## Project: Event Booking System

---

### 1. Introduction

#### 1.1 Purpose
The purpose of this document is to provide a detailed description of the Event Booking System. It will illustrate the purpose and complete declaration of the development of the system. It will also explain system constraints, interface, and interactions with other external applications.

#### 1.2 Scope
The Event Booking System is a web-based application designed to streamline the process of discovering, booking, and managing events. The system caters to two primary users: **Customers** (who browse and book events) and **Administrators** (who manage events, bookings, and users).

#### 1.3 Definitions, Acronyms, and Abbreviations
- **SRS**: Software Requirements Specification
- **CRUD**: Create, Read, Update, Delete
- **Admin**: System Administrator
- **UX/UI**: User Experience / User Interface

---

### 2. Overall Description

#### 2.1 Product Perspective
The Event Booking System is a standalone web application built using the Laravel framework. It utilizes a MySQL database for data persistence and a modern frontend (Blade/Tailwind) for user interaction.

#### 2.2 Product Functions
- **User Authentication**: Secure login and registration for customers and admins.
- **Event Management**: Admin capability to create, edit, and delete event listings.
- **Booking Workflow**: Customers can browse events, book seats, and perform payments.
- **Payment Verification**: Manual "Scan & Pay" verification system.
- **Ticket Generation**: Automated ticket/pass generation for confirmed bookings.
- **Dashboard**: Specialized views for users to track bookings and admins to oversee system metrics.

#### 2.3 User Classes and Characteristics
- **Guest**: Can browse events but cannot book.
- **Registered User (Customer)**: Can book events, view booking history, and download tickets.
- **Administrator**: Full control over events, user management, and booking oversight.

#### 2.4 Operating Environment
- **Server**: PHP 8.2+, MySQL 8.0+, Laravel 11.x
- **Client**: Modern web browsers (Chrome, Firefox, Safari, Edge)
- **Responsive**: Fully optimized for Desktop, Tablet, and Mobile devices.

---

### 3. System Features (Functional Requirements)

#### 3.1 User Authentication
- **REQ-1**: The system shall allow users to register an account.
- **REQ-2**: The system shall allow users to log in using their credentials.
- **REQ-3**: The system shall implement role-based access control (RBAC) to distinguish between Admins and Customers.

#### 3.2 Event Discovery
- **REQ-4**: The system shall display featured events on the homepage.
- **REQ-5**: The system shall allow users to view detailed information about an event (Date, Time, Venue, Price, Description).
- **REQ-6**: The system shall provide an "Events" page listing all available events.

#### 3.3 Booking & Payments
- **REQ-7**: Registered users shall be able to book one or more tickets for an event.
- **REQ-8**: The system shall implement a "Scan & Pay" flow where users upload/confirm payment via a static QR code.
- **REQ-9**: The system shall allow users to view their booking status (Pending, Confirmed, Cancelled).

#### 3.4 Admin Management
- **REQ-10**: Admins shall be able to create new events with images and location details.
- **REQ-11**: Admins shall be able to update or delete existing events.
- **REQ-12**: Admins shall be able to view all bookings and manage their status.
- **REQ-13**: Admins shall be able to delete user accounts if necessary.

#### 3.5 Tickets & Downloads
- **REQ-14**: The system shall generate a "Venue Pass" (Ticket) upon successful booking.
- **REQ-15**: Users shall be able to download their tickets in a printable format.

#### 3.6 Notification Requirements
- **REQ-16**: The system shall send an automated email confirmation to the user upon successful booking confirmation.

---

### 4. External Interface Requirements

#### 4.1 User Interfaces
- **Customer Portal**: A clean, dark-themed UI focused on event browsing and easy booking.
- **Admin Dashboard**: A data-centric interface for managing system resources.
- **Responsive Design**: UI elements must adapt to various screen sizes.

#### 4.2 Software Interfaces
- **Laravel Framework**: Core application logic.
- **Tailwind CSS**: Styling and layout.
- **MySQL Database**: Storage of users, events, and bookings.
- **Vite**: Asset bundling and frontend optimization.

---

### 5. Non-Functional Requirements

#### 5.1 Performance
- The system should load the homepage within 2 seconds under normal network conditions.
- Database queries should be optimized to handle up to 1000 simultaneous users.

#### 5.2 Security
- Password hashing using Bcrypt.
- Protection against SQL Injection and Cross-Site Request Forgery (CSRF).
- Secure session management.

#### 5.3 Reliability
- The system should maintain 99.9% uptime.
- Data backups should be performed regularly.

#### 5.4 Usability
- The interface should be intuitive, requiring minimal user training.
- Error messages should be clear and helpful.

---

### 6. System Architecture

#### 6.1 Database Schema (Key Entities)
- **Users**: id, name, email, password, role, profile_photo.
- **Events**: id, title, description, date, time, location, price, image_path, available_seats.
- **Bookings**: id, user_id, event_id, tickets_count, total_price, status (Pending/Confirmed/Cancelled), payment_ref.

---
