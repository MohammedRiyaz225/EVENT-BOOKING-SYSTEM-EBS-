# Project Report: Event Booking System
## Software Requirements Specification (SRS) & Documentation

---

### 1. Introduction

#### 1.1 Purpose
The purpose of this document is to provide a comprehensive Software Requirements Specification (SRS) and a project report for the **Event Booking System**. It serves as a blueprint for the development, implementation, and maintenance of the application.

#### 1.2 Problem Statement
Traditional event booking processes often involve manual overhead, leading to errors in seat allocation and delayed payment confirmations. This system addresses these issues by providing a centralized, automated platform for event management and ticketing.

#### 1.3 Project Scope
The application is a web-based platform built with Laravel that allows:
- Admins to manage event inventory and monitor bookings.
- Users to discover events, book tickets, and receive digital passes.
- A manual payment verification system using static QR codes ("Scan & Pay").

---

### 2. System Analysis (SRS)

#### 2.1 Functional Requirements
- **FR-1: User Authentication**: Registration, Login, and Logout functionality.
- **FR-2: Event Management**: CRUD operations for event listings (Title, Price, Venue, Date).
- **FR-3: Search & Discovery**: Users can browse events by date, category, or featured status.
- **FR-4: Booking Engine**: Seat availability check and ticket reservation.
- **FR-5: Payment Integration**: Mock payment flow with QR code instructions.
- **FR-6: Ticket Generation**: PDF/HTML ticket generation with booking references.
- **FR-7: Admin Dashboard**: Real-time stats on total sales, active events, and user growth.

#### 2.2 Non-Functional Requirements
- **Performance**: Homepage response time < 500ms.
- **Security**: CSRF protection, SQL injection prevention, and password hashing (Bcrypt).
- **Scalability**: Capable of handling thousands of records via Eloquent ORM.
- **Responsive Design**: Mobile-first UI using Tailwind CSS.

---

### 3. System Design

#### 3.1 Technology Stack
- **Backend**: PHP 8.2+ (Laravel 11.x)
- **Frontend**: Blade Templating Engine, Tailwind CSS, Vite
- **Database**: MySQL
- **Authentication**: Laravel Breeze

#### 3.2 Database Schema (ER Description)
- **Users**: Stores user profiles and roles (admin vs user).
- **Events**: Stores event metadata, pricing, and location.
- **Bookings**: Junction table linking Users to Events, storing ticket counts and statuses.

---

### 4. Implementation Details

#### 4.1 Key Modules
1. **Event Controller**: Handles the logic for displaying events to users and CRUD for admins.
2. **Booking Controller**: Manages the multi-step booking process: selection -> payment -> confirmation.
3. **Ticket Controller**: Logic for generating and downloading the "Venue Pass".
4. **Admin Middleware**: Restricts access to sensitive routes, ensuring only authorized personnel can modify event data.

---

### 5. Testing & Verification

#### 5.1 Unit Testing
- Validation of ticket limits (e.g., minimum 1, maximum 10 per booking).
- Role-based access testing (ensuring users cannot access admin routes).

#### 5.2 Manual Testing
- **Booking Flow**: Verified from event selection to ticket download.
- **Responsive Check**: UI tested on Chrome DevTools for iPhone, iPad, and Desktop views.

---

### 6. Conclusion
The Event Booking System successfully provides a modern, efficient way to manage event ticket sales. By leveraging the Laravel ecosystem, the project maintains high standards of security and performance while offering a premium user experience.

---

### 7. Appendix
- **Project Structure**: Standard Laravel MVC.
- **Deployment**: Local development via `php artisan serve`.
