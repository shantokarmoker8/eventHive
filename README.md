# 🎉 EventHive

**Event & Ticket Booking Platform**

EventHive is a backend application for managing events and booking tickets. It allows users to browse events, book tickets, and manage their bookings. Organizers can create and manage their own events.

## 🚀 Project Overview

EventHive is built with Node.js, TypeScript, Express.js, and PostgreSQL. It provides RESTful APIs for authentication, event management, and ticket booking.

The application uses JWT authentication and Role-Based Access Control (RBAC) to manage user access securely.

## ✨ Features

- User registration and login
- JWT-based authentication
- Role-based authorization (Attendee and Organizer)
- Create, update, and delete events
- Browse and search events
- Book event tickets
- Automatic ticket price calculation
- Available seat management
- View personal booking history
- Cancel bookings and restore available seats
- Centralized error handling
- SQL injection protection using parameterized queries

## 🛠️ Technology Stack

| Technology   | Purpose                        |
| ------------ | ------------------------------ |
| Node.js      | JavaScript runtime             |
| TypeScript   | Type safety                    |
| Express.js 5 | Backend framework              |
| PostgreSQL   | Relational database            |
| pg (Pool)    | Database connection management |
| bcrypt       | Password hashing               |
| jsonwebtoken | JWT authentication             |
| dotenv       | Environment configuration      |

## 📂 Project Structure

```text
EventHive/
├── src/
│   ├── app.ts
│   ├── server.ts
│   ├── config/
│   │   ├── db.ts
│   │   ├── index.ts
│   │   └── initDB.ts
│   ├── middlewares/
│   │   ├── auth.middlewars.ts
│   │   └── globalErrorHandler.ts
│   ├── modules/
│   │   ├── auth/
│   │   │   ├── auth.controller.ts
│   │   │   ├── auth.interface.ts
│   │   │   ├── auth.routes.ts
│   │   │   └── auth.service.ts
│   │   ├── event/
│   │   │   ├── event.controller.ts
│   │   │   ├── event.interface.ts
│   │   │   ├── event.route.ts
│   │   │   └── event.service.ts
│   │   ├── booking/
│   │   │   ├── booking.controller.ts
│   │   │   ├── booking.interface.ts
│   │   │   ├── booking.route.ts
│   │   │   └── booking.service.ts
│   │   └── types/
│   │       └── express.d.ts
│   └── utils/
│       ├── appError.ts
│       ├── jwtHelpers.ts
│       └── passwordHelpers.ts
├── .env
├── .env.example
├── .gitignore
├── package.json
├── package-lock.json
├── tsconfig.json
└── README.md
```

## ⚙️ Installation & Setup

### 1. Clone the repository

```bash
git clone https://github.com/shantokarmoker8/eventHive.git
```

### 2. Go to the project directory

```bash
cd eventHive
```

### 3. Install dependencies

```bash
npm install
```

### 4. Configure environment variables

Create a `.env` file in the root directory.

Add the following variables:

```env
NODE_ENV=development
PORT=4000
DATABASE_URL="your_postgresql_connection_string"
JWT_SECRET="your_secret_key"
JWT_EXPIRES_IN=1d
```

You can use `.env.example` as a reference.

### 5. Run the application

```bash
npm run dev
```

Make sure PostgreSQL is available and the database connection details are correct before starting the application.

## 🔑 Environment Variables

| Variable         | Description                  |
| ---------------- | ---------------------------- |
| `NODE_ENV`       | Application environment      |
| `PORT`           | Server port                  |
| `DATABASE_URL`   | PostgreSQL connection string |
| `JWT_SECRET`     | Secret key used for JWT      |
| `JWT_EXPIRES_IN` | JWT expiration time          |

**Note:** Never upload your actual `.env` file or secret credentials to GitHub.

## 🔐 Authentication

EventHive uses JSON Web Tokens (JWT) for authentication.

After a successful login, the server generates a token containing the user's ID and role.

Protected API endpoints require the token in the Authorization header.

Supported formats:

```http
Authorization: Bearer <JWT_TOKEN>
```

Or:

```http
Authorization: <JWT_TOKEN>
```

### User Roles

| Role      | Permissions                                                                |
| --------- | -------------------------------------------------------------------------- |
| Attendee  | Browse events, book tickets, view and cancel own bookings                  |
| Organizer | Browse events, book other organizers' events, create and manage own events |

Organizers cannot book their own events.

## 🌐 API Documentation

**Base URL (Local):**

```text
http://localhost:4000/api/v1
```

### Standard Response Format

Successful response:

```json
{
  "success": true,
  "message": "Operation successful",
  "data": {}
}
```

Error response:

```json
{
  "success": false,
  "message": "Error message"
}
```

---

### 1. Authentication APIs

#### Register User

- **Method:** `POST`
- **Endpoint:** `/auth/signup`
- **Access:** Public

Request body:

```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "role": "attendee"
}
```

`role` is optional. The default role is `attendee`. Accepted roles are `attendee` and `organizer`.

Success: `201 Created`

Message: `User registered successfully`

Response data contains:

- `id`
- `name`
- `email`
- `role`
- `created_at`
- `updated_at`

Error codes: `400`, `409`

#### Login User

- **Method:** `POST`
- **Endpoint:** `/auth/login`
- **Access:** Public

Request body:

```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

Success: `200 OK`

Message: `Login successful`

Response data contains:

- `token`
- `user` object (`id`, `name`, `email`, `role`)

Error codes: `400`, `401`

---

### 2. Event APIs

#### Create Event

- **Method:** `POST`
- **Endpoint:** `/events`
- **Access:** Organizer only
- **Authentication:** Required

Request body:

```json
{
  "title": "Tech Conference",
  "description": "A technology conference",
  "category": "tech",
  "date": "2026-12-10T10:00:00.000Z",
  "location": "Dhaka",
  "total_seats": 100,
  "price": 500
}
```

The organizer ID is taken from the authenticated user's token. Available seats are initialized with the total seats.

Success: `201 Created`

Message: `Event created successfully`

Response data contains the created event, including `available_seats`, `organizer_id`, `created_at`, and `updated_at`.

Error codes: `400`, `401`, `403`

#### Get All Events

- **Method:** `GET`
- **Endpoint:** `/events`
- **Access:** Public

Optional query parameter:

```text
/events?search=technology
```

Search matches event titles and descriptions using case-insensitive partial matching.

Events are returned in newest-first order.

Success: `200 OK`

Message: `Events retrieved successfully`

Response data: Array of events. An empty result returns an empty array.

#### Get Single Event

- **Method:** `GET`
- **Endpoint:** `/events/:id`
- **Access:** Public

Example:

```text
/events/1
```

Success: `200 OK`

Message: `Event retrieved successfully`

Response data contains event details and a nested organizer object:

```json
{
  "organizer": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com"
  }
}
```

Error codes: `400`, `404`

#### Update Event

- **Method:** `PATCH`
- **Endpoint:** `/events/:id`
- **Access:** Organizer who owns the event
- **Authentication:** Required

Request body example:

```json
{
  "title": "Updated Tech Conference",
  "total_seats": 120
}
```

Allowed fields:

- `title`
- `description`
- `category`
- `date`
- `location`
- `total_seats`
- `price`

At least one field is required.

When `total_seats` changes, available seats are recalculated based on confirmed tickets already sold. The new total cannot be lower than the number of tickets sold.

Changing the event price affects future bookings only.

Success: `200 OK`

Message: `Event updated successfully`

Error codes: `400`, `401`, `403`, `404`

#### Delete Event

- **Method:** `DELETE`
- **Endpoint:** `/events/:id`
- **Access:** Organizer who owns the event
- **Authentication:** Required

An event cannot be deleted if it has confirmed bookings. Cancelled bookings are removed with the event.

Success: `200 OK`

Message: `Event deleted successfully`

Response:

```json
{
  "success": true,
  "message": "Event deleted successfully",
  "data": null
}
```

Error codes: `400`, `401`, `403`, `404`

---

### 3. Booking APIs

#### Book Event Tickets

- **Method:** `POST`
- **Endpoint:** `/bookings`
- **Access:** Authenticated attendee or organizer
- **Authentication:** Required

Request body:

```json
{
  "event_id": 1,
  "tickets_booked": 2
}
```

Business rules:

- The event must exist.
- Organizers cannot book their own events.
- The event date must not have passed.
- Sufficient available seats must exist.
- Total price is calculated automatically.
- Available seats are decreased after successful booking.

Success: `201 Created`

Message: `Tickets booked successfully`

Response data contains the booking ID, event ID, attendee ID, tickets booked, total price, status, and timestamps.

Error codes: `400`, `401`, `403`, `404`

#### Get My Bookings

- **Method:** `GET`
- **Endpoint:** `/bookings`
- **Access:** Any authenticated user
- **Authentication:** Required

Returns only the authenticated user's bookings, newest first.

Success: `200 OK`

Message: `Bookings retrieved successfully`

Response data contains:

- Booking `id`
- Nested `event` object (`id`, `title`, `date`, `location`)
- `tickets_booked`
- `total_price`
- `status`
- `created_at`

An empty result returns an empty array.

Error codes: `401`

#### Cancel Booking

- **Method:** `PATCH`
- **Endpoint:** `/bookings/:id/cancel`
- **Access:** Authenticated owner of the booking
- **Authentication:** Required

Example:

```text
/bookings/1/cancel
```

Business rules:

- The booking must exist.
- Only the booking owner can cancel it.
- An already cancelled booking cannot be cancelled again.
- The event date must not have passed.
- Available seats are restored after cancellation.

Success: `200 OK`

Message: `Booking cancelled successfully`

Response data contains the updated booking details with status `cancelled`.

Error codes: `400`, `401`, `403`, `404`, `409`

---

## 🛡️ Security & Error Handling

- Passwords are hashed using bcrypt.
- JWT is used to authenticate users.
- Role-based middleware protects restricted routes.
- Event and booking ownership is checked before allowing protected actions.
- Parameterized SQL queries are used to help prevent SQL injection.
- Database constraints maintain data integrity.
- A custom `AppError` class is used for application errors.
- Centralized error-handling middleware provides consistent error responses.
- Sensitive information and stack traces are not exposed in API responses.

## 🗄️ Database

EventHive uses PostgreSQL with three main tables:

- **users:** Stores user information and roles.
- **events:** Stores event details, seat capacity, and pricing.
- **bookings:** Stores ticket booking information and booking status.

Database operations use the native `pg` Pool driver and parameterized SQL queries.

## 🎤 Interview Videos

The following videos cover two technical interview questions from the assignment.

1. **JWT Authentication Flow:**  
   [Watch Question 1 Video](https://drive.google.com/file/d/1bg7qQAaUCSzfW7URDg2O1R5d1AmZwyuQ/view)

2. **Role-Based Access Control (RBAC):**  
   [Watch Question 2 Video](https://drive.google.com/file/d/1s7TVM33Jff9nE8gZ2eC8H7pSPANXO0VZ/view?usp=drive_link)

## 🌍 Deployment

- **Backend Live URL:** Not deployed yet
- **Database:** PostgreSQL

## 📬 Submission Links

- **GitHub Repository:** [EventHive](https://github.com/shantokarmoker8/eventHive)
- **Live Deployment:** To be added
- **Interview Video 1:** [JWT Authentication Flow](https://drive.google.com/file/d/1bg7qQAaUCSzfW7URDg2O1R5d1AmZwyuQ/view)
- **Interview Video 2:** [Role-Based Access Control](https://drive.google.com/file/d/1s7TVM33Jff9nE8gZ2eC8H7pSPANXO0VZ/view?usp=drive_link)

---

**Developed as part of EventHive Assignment 2.**
