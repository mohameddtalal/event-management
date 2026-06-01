# Event Management API

A Laravel-based event management API with user authentication using Sanctum, event CRUD, attendee management, queued email notifications, and scheduled reminder delivery.

## Features

- API authentication with Laravel Sanctum.
- `events` resource with public listing and secured create/update/delete.
- Nested attendee routes for managing attendees per event.
- Event reminder notifications queued via Laravel notifications.
- Reminder command scheduled in `app/Console/Kernel.php` and executable manually.

## Setup

1. Clone the repository.
2. Install dependencies:
   ```bash
   composer install
   ```
3. Copy `.env.example` to `.env` and configure database, mail, and queue settings.
4. Generate app key:
   ```bash
   php artisan key:generate
   ```
5. Run migrations and seeders if available:
   ```bash
   php artisan migrate
   ```
6. Start the local server:
   ```bash
   php artisan serve
   ```

## Authentication

This API uses Laravel Sanctum token authentication.

### Login

- Endpoint: `POST /api/login`
- Payload:
  ```json
  {
    "email": "user@example.com",
    "password": "password"
  }
  ```
- Response:
  ```json
  {
    "token": "plain-text-token"
  }
  ```

### Logout

- Endpoint: `POST /api/logout`
- Header: `Authorization: Bearer {token}`

### Current User

- Endpoint: `GET /api/user`
- Header: `Authorization: Bearer {token}`

## API Routes

### Events

- `GET /api/events`
  - Public endpoint returning paginated events.
- `POST /api/events`
  - Authenticated.
  - Creates a new event for the authenticated user.
  - Request fields:
    - `name` (required, string)
    - `description` (nullable, string)
    - `start_time` (required, date)
    - `end_time` (required, date, after `start_time`)
- `GET /api/events/{event}`
  - Public endpoint returning a single event with relations.
- `PUT/PATCH /api/events/{event}`
  - Authenticated.
  - Updates an existing event.
- `DELETE /api/events/{event}`
  - Authenticated.
  - Deletes the event.

### Attendees

Attendee routes are nested under events:

- `GET /api/events/{event}/attendees`
  - Lists attendees for the event.
- `POST /api/events/{event}/attendees`
  - Authenticated.
  - Creates an attendee for the event.
  - Note: current implementation creates attendees with `user_id = 1`.
- `GET /api/events/{event}/attendees/{attendee}`
  - Returns a single attendee record.
- `DELETE /api/events/{event}/attendees/{attendee}`
  - Authenticated.
  - Deletes an attendee.

## Notifications & Queues

### Reminder notifications

Notification class: `app/Notifications/EventReminderNotification.php`

- Uses `ShouldQueue`, so reminder emails are queued.
- Email content includes event name and start time.
- The notification calls `route('events.show', $event->id)` for the action URL.

### Queue setup

- Configure your queue driver in `.env`, for example:
  ```env
  QUEUE_CONNECTION=database
  ```
- Run the queue worker:
  ```bash
  php artisan queue:work
  ```
- If using the database queue, ensure queue tables are migrated:
  ```bash
  php artisan queue:table
  php artisan migrate
  ```

## Scheduled Reminder Command

Command: `php artisan app:send-event-reminders`

- Defined in `app/Console/Commands/SendEventReminders.php`
- Loads events starting between `now()` and `now()->addDay()`.
- Sends queued notifications to each attendee of those events.
- Scheduled in `app/Console/Kernel.php` with `->everyMinute()`.

### Run scheduler

- To run scheduled commands once:
  ```bash
  php artisan schedule:run
  ```
- To run continuously:
  ```bash
  php artisan schedule:work
  ```

## Models and Relationships

- `User`
  - Uses `HasApiTokens` for Sanctum authentication.
  - Uses `Notifiable` for queued notifications.
- `Event`
  - Belongs to `User`.
  - Has many `Attendee`.
- `Attendee`
  - Belongs to `User`.
  - Belongs to `Event`.

## Notes

- The `events` endpoints use `App\Http\Resources\EventResource` to return event data with related `user`, `attendees`, and `attendees.user`.
- The application currently allows attendee creation with a hardcoded `user_id = 1`; update this logic to attach the desired authenticated user.
- Ensure mail settings are configured before sending notifications.

## Development

- Use `composer install` to install dependencies.
- Use `php artisan migrate` to prepare the database.
- Use `php artisan serve` to start the app.
- Use `php artisan queue:work` to process queued notification jobs.
- Use `php artisan schedule:work` to keep the scheduler running.
