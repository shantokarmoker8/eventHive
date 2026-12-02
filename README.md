# 🎉 EventHive

**Event & Ticket Booking Platform**

EventHive is a backend application for managing events and booking tickets. Users can browse events, book tickets, and manage their bookings. Organizers can create and manage events.

## 🚀 Features

- User registration and login
- JWT authentication
- Role-based authorization (Attendee & Organizer)
- Create, update, delete, and browse events
- Search events
- Book and cancel tickets
- Automatic ticket price calculation
- Available seat management
- Personal booking history
- Centralized error handling
- SQL injection protection

## 🛠️ Technology Stack

- Node.js
- TypeScript
- Express.js 5
- PostgreSQL
- pg (Pool)
- bcrypt
- jsonwebtoken
- dotenv

## ⚙️ Installation & Setup

**1. Clone the repository**

```bash
git clone https://github.com/shantokarmoker8/eventHive.git
cd eventHive
```

**2. Install dependencies**

```bash
npm install
```

**3. Configure environment variables**

Create a `.env` file in the root directory:

```env
NODE_ENV=development
PORT=4000
DATABASE_URL="your_postgresql_connection_string"
JWT_SECRET="your_secret_key"
JWT_EXPIRES_IN=1d
```

You can use `.env.example` as a reference.

**4. Run the application**

```bash
npm run dev
```

## 🔐 Authentication

EventHive uses JWT for authentication.

After login, use the returned token in the Authorization header:

```http
Authorization: Bearer <JWT_TOKEN>
```

**User Roles:**

- **Attendee:** Browse events, book tickets, view and cancel own bookings.
- **Organizer:** Create and manage own events.

Organizers cannot book their own events.

## 🌐 API Documentation

**Base URL:**

```text
https://event-hive-five-omega.vercel.app/api/v1
```

### Authentication APIs

| Method | Endpoint       | Access |
| ------ | -------------- | ------ |
| POST   | `/auth/signup` | Public |
| POST   | `/auth/login`  | Public |

### Event APIs

| Method | Endpoint      | Access      |
| ------ | ------------- | ----------- |
| POST   | `/events`     | Organizer   |
| GET    | `/events`     | Public      |
| GET    | `/events/:id` | Public      |
| PATCH  | `/events/:id` | Event Owner |
| DELETE | `/events/:id` | Event Owner |

### Booking APIs

| Method | Endpoint               | Access        |
| ------ | ---------------------- | ------------- |
| POST   | `/bookings`            | Authenticated |
| GET    | `/bookings`            | Authenticated |
| PATCH  | `/bookings/:id/cancel` | Booking Owner |

Protected endpoints require a valid JWT token.

## 🗄️ Database

EventHive uses PostgreSQL with three main tables:

- `users`
- `events`
- `bookings`

Database operations use the native `pg` Pool driver and parameterized SQL queries.

## 🌍 Deployment

**Backend Live URL:**  
https://event-hive-five-omega.vercel.app

**Database:** PostgreSQL

## 🎤 Interview Videos

1. **JWT Authentication Flow:**  
   [Watch Question 1](https://drive.google.com/file/d/1bg7qQAaUCSzfW7URDg2O1R5d1AmZwyuQ/view)

2. **Role-Based Access Control (RBAC):**  
   [Watch Question 2](https://drive.google.com/file/d/1s7TVM33Jff9nE8gZ2eC8H7pSPANXO0VZ/view?usp=drive_link)

## 📬 Submission Links

- **GitHub Repository:** https://github.com/shantokarmoker8/eventHive
- **Live Backend:** https://event-hive-five-omega.vercel.app
