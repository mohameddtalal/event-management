# 🚀 Event Management API (Laravel)

A powerful RESTful API built with Laravel for managing events and attendees, featuring authentication, authorization, queued notifications, and scheduled reminders.

---

## ✨ Features

* 🔐 Authentication using Laravel Sanctum (API tokens)
* 🧾 Full CRUD for Events
* 👥 Nested Attendee Management per Event
* 🛡️ Authorization via Policies
* 📧 Queued Email Notifications
* ⏰ Scheduled Event Reminders (Laravel Scheduler)
* ⚡ Clean API responses using Resources

---

## 🛠️ Tech Stack

* Laravel 11
* MySQL / MariaDB
* Laravel Sanctum
* Laravel Queues
* Laravel Scheduler

---

## ⚙️ Installation

```bash
git clone https://github.com/your-username/event-management.git
cd event-management
composer install
```

### Environment Setup

```bash
cp .env.example .env
```

Configure:

* Database
* Mail (for notifications)
* Queue driver

---

### Generate App Key

```bash
php artisan key:generate
```

---

### Run Migrations

```bash
php artisan migrate
```

---

### Start Server

```bash
php artisan serve
```

---

## 🔐 Authentication (Sanctum)

### Login

**POST** `/api/login`

```json
{
  "email": "user@example.com",
  "password": "password"
}
```

Response:

```json
{
  "token": "your-api-token"
}
```

---

### Authenticated Requests

Add header:

```http
Authorization: Bearer {token}
```

---

## 📡 API Endpoints

### 🎯 Events

| Method | Endpoint              | Description              |
| ------ | --------------------- | ------------------------ |
| GET    | `/api/events`         | List all events (public) |
| POST   | `/api/events`         | Create event (auth)      |
| GET    | `/api/events/{event}` | Show event               |
| PUT    | `/api/events/{event}` | Update event             |
| DELETE | `/api/events/{event}` | Delete event             |

---

### 👥 Attendees (Nested)

| Method | Endpoint                                   |
| ------ | ------------------------------------------ |
| GET    | `/api/events/{event}/attendees`            |
| POST   | `/api/events/{event}/attendees`            |
| GET    | `/api/events/{event}/attendees/{attendee}` |
| DELETE | `/api/events/{event}/attendees/{attendee}` |

---

## 🛡️ Authorization

* Implemented using Laravel Policies
* Example:

  * Only event owner can update/delete event
  * Attendee can be deleted by:

    * Event owner
    * The attendee نفسه

---

## 📧 Notifications & Queues

### Setup Queue

```env
QUEUE_CONNECTION=database
```

```bash
php artisan queue:table
php artisan migrate
php artisan queue:work
```

---

### Event Reminder Notification

* Sent to attendees before event starts
* Uses queued jobs (`ShouldQueue`)
* Located at:

```
app/Notifications/EventReminderNotification.php
```

---

## ⏰ Scheduler

### Command

```bash
php artisan app:send-event-reminders
```

### What it does:

* Finds events starting within 24 hours
* Notifies all attendees

---

### Run Scheduler

#### One-time run:

```bash
php artisan schedule:run
```

#### Continuous:

```bash
php artisan schedule:work
```

---

## 🧠 Relationships

* **User**

  * hasMany Events
  * hasMany Attendees

* **Event**

  * belongsTo User
  * hasMany Attendees

* **Attendee**

  * belongsTo User
  * belongsTo Event

---

## ⚠️ Important Notes

* Replace any hardcoded `user_id` with:

```php
auth()->id()
```

* Ensure mail config is correct before testing notifications

---

## 🚀 Future Improvements

* Roles & Permissions (Admin / User)
* Prevent duplicate attendees
* Real-time notifications (WebSockets)
* Event invitations system
* Pagination + filtering + search

---

## 👨‍💻 Author

Built by [Mohamed Talal]

---

## 📄 License

This project is open-source and available under the MIT License.
