# MiniX-PHP

Lightweight social media web application built using PHP, PostgreSQL, and Supabase, designed to demonstrate modern backend development, cloud database integration, and dynamic user interaction systems.

---

## Overview

MiniX-PHP is a mini social media platform that allows users to create accounts, share posts, and interact with dynamic content through a modern database-driven web application.

The project focuses on backend logic, authentication systems, cloud database integration, and building scalable social platform concepts using PHP and PostgreSQL.

---

## Features

- User Authentication System
- User Registration & Login
- Social Feed System
- Post Creation & Management
- Dynamic Content Rendering
- Cloud Database Integration
- Session Management
- Responsive User Interface
- Secure Data Handling
- Database-Driven Interactions

---

## Technologies Used

### Backend
- PHP

### Frontend
- HTML
- CSS
- JavaScript

### Database & Cloud
- PostgreSQL
- Supabase

### Tools & Platforms
- Git & GitHub
- VS Code

---

## System Capabilities

- Create and manage user accounts
- Publish and display social posts
- Store and retrieve data from PostgreSQL
- Handle user sessions securely
- Render dynamic content in real time
- Manage cloud-hosted database operations

---

## Database System

The project uses PostgreSQL with Supabase cloud integration to provide secure and scalable database management.

### Database Functions

- Store user accounts securely
- Manage social posts and interactions
- Handle authentication data
- Support dynamic content rendering
- Improve scalability and accessibility

---

## Database Schema

### Users Table

| Column Name | Data Type | Description |
|---|---|---|
| user_id | UUID | Unique user identifier |
| username | VARCHAR | Username |
| email | VARCHAR | User email |
| password | VARCHAR | Encrypted password |
| created_at | TIMESTAMP | Account creation date |

---

### Posts Table

| Column Name | Data Type | Description |
|---|---|---|
| post_id | UUID | Unique post identifier |
| user_id | UUID | Related user ID |
| content | TEXT | Post content |
| created_at | TIMESTAMP | Post creation date |

---

## Database Relationships

- One user can create multiple posts.
- Posts are linked to users using foreign keys.
- Authentication data is stored securely.
- PostgreSQL manages relational integrity between tables.

---

## Main Modules

### Authentication System
Manage secure user registration and login functionality.

### User Profiles
Handle user-related information and account management.

### Social Feed
Display dynamic posts and user-generated content.

### Post Management
Create, display, and manage social media posts.

### Database Integration
Connect and manage PostgreSQL data using Supabase.

---

## Installation

Clone the repository:

```bash
git clone https://github.com/AAFLY99/MiniX-PHP.git
cd MiniX-PHP
```

1. Create a Supabase project. To start empty, run [`schema.sql`](schema.sql) in its SQL editor. Skip that file if you are restoring a backup.
2. Copy `.env.example` to `.env` and fill in `DATABASE_URL`. Never commit `.env`.
3. Build and run with Docker, then open http://localhost:8080:

```bash
docker build -t minix .
docker run --rm -p 8080:8080 --env-file .env minix
```

To run without Docker, set `DATABASE_URL` in your shell and use PHP with the `pgsql` extension:

```bash
php -S localhost:8080 -t public
```

### Deploy on Railway

Railway builds the `Dockerfile` automatically. Add `DATABASE_URL` under the service's Variables. Use the Supabase **Session pooler** connection string.

---

## Future Improvements

- Real-time chat system
- Post reactions and comments
- Media upload support
- REST API integration
- Advanced profile customization
- Real-time notifications
- Mobile responsive optimization
- Cloud deployment

---

## Project Purpose

This project was developed to strengthen practical experience in backend web development, PostgreSQL databases, cloud-based systems, and scalable social media application architecture.

---

## Author

Ahmed Al Faleet

GitHub:
https://github.com/AAFLY99

---

## License

This project is developed for educational and portfolio purposes.
