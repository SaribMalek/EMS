# Event Management System

A comprehensive event management system built with Symfony 7.1 that allows users to create, manage, and register for events.

## Features

### Core Functionality
- **Admin Panel**: Complete admin dashboard with statistics and management tools
- **Authentication System**: Secure login/logout with role-based access control
- **Event Management**: Create, read, update, and delete events with detailed information
- **Category System**: Organize events into categories (Technology, Business, Arts & Culture, Sports & Fitness, Education, Music & Entertainment)
- **User Management**: Event organizers with profiles and organization information
- **Attendee Registration**: Easy registration system with ticket generation
- **Capacity Management**: Track available seats and prevent overbooking

### Admin Panel Features
- **Dashboard**: Overview with statistics (total events, published events, categories, attendees)
- **Event Management**: Full CRUD operations for events
- **Category Management**: Create, edit, and delete categories
- **User Management**: View all users and organizers
- **Attendee Management**: View, update status, and manage all attendees
- **Quick Actions**: Fast access to create new events and categories
- **Role-Based Access**: Protected admin routes (ROLE_ADMIN required)

### Event Features
- Event title, description, and rich details
- Date and time management (start and end dates)
- Location information
- Maximum attendee capacity
- Pricing (free or paid events)
- Event status (draft, published, cancelled, completed)
- Event images
- Category classification

### Attendee Features
- Quick registration form
- Unique ticket number generation
- Special requirements field (dietary restrictions, accessibility needs)
- Registration status tracking (registered, confirmed, cancelled, attended)
- Printable digital tickets

### User Interface
- Responsive Bootstrap 5 design
- Beautiful home page with upcoming events
- Event listing with filters
- Detailed event pages
- Registration confirmation
- Clean and intuitive navigation

## Technology Stack

- **Framework**: Symfony 7.1
- **PHP**: 8.4.0
- **Database**: MySQL 8.0
- **ORM**: Doctrine
- **Template Engine**: Twig
- **CSS Framework**: Bootstrap 5.3.2
- **Icons**: Bootstrap Icons

## Installation & Setup

### Prerequisites
- PHP 8.4 or higher
- MySQL 8.0 or higher
- Composer 2.x
- WAMP/XAMPP or similar local server environment

### Installation Steps

1. **Database is already created and configured**
   - Database name: `event_management_system`
   - Connection configured in `.env` file

2. **Install dependencies** (Already done)
   ```bash
   composer install
   ```

3. **Run migrations** (Already done)
   ```bash
   php bin/console doctrine:migrations:migrate
   ```

4. **Load demo data** (Already done)
   ```bash
   php bin/console doctrine:fixtures:load
   ```

5. **Start the development server**
   ```bash
   php -S localhost:8000 -t public
   ```

6. **Access the application**
   - Open your browser and navigate to: `http://localhost:8000`

## Demo Data

The system comes pre-loaded with demo data including:

### Admin User
- **Email**: admin@admin.com
- **Password**: Password@123
- **Role**: ROLE_ADMIN
- **Access**: Full admin panel access

### Categories (6)
- Technology
- Business
- Arts & Culture
- Sports & Fitness
- Education
- Music & Entertainment

### Users/Organizers (4)
- John Doe (john.doe@example.com)
- Sarah Smith (sarah.smith@example.com)
- Michael Brown (michael.brown@example.com)
- Emma Wilson (emma.wilson@example.com)

**Password for all organizer users**: `password123`

### Events (10)
1. Web Development Summit 2025
2. AI & Machine Learning Workshop
3. Startup Networking Mixer
4. Digital Marketing Strategies 2025
5. Contemporary Art Exhibition
6. Jazz Music Festival
7. Marathon Training Camp
8. Yoga & Meditation Retreat
9. Python Programming Bootcamp
10. Public Speaking Masterclass

### Attendees
Multiple attendees registered for various events with different statuses and special requirements.

## Usage Guide

### Accessing the Admin Panel
1. Navigate to `http://localhost:8000/login`
2. Login with admin credentials:
   - **Email**: admin@admin.com
   - **Password**: Password@123
3. After successful login, you'll be redirected to the admin dashboard
4. Use the sidebar navigation to manage:
   - Events
   - Categories
   - Users/Organizers
   - Attendees

### Admin Panel Features
- **Dashboard**: View statistics and upcoming events
- **Create Events**: Full event creation with all details
- **Manage Categories**: Add, edit, or delete event categories
- **View Users**: See all registered organizers and their events
- **Manage Attendees**: Update attendee status (confirmed, attended, cancelled)
- **Quick Actions**: Fast access buttons on dashboard

### Browsing Events (Public)
1. Visit the home page to see upcoming events
2. Click "Browse Events" or navigate to the Events menu
3. View event details by clicking "View Details"

### Creating an Event
1. Navigate to Events > Create New Event
2. Fill in all required information:
   - Title
   - Description
   - Location
   - Start and End Date/Time
   - Maximum Attendees
   - Price (optional)
   - Category
   - Organizer
   - Status
3. Click "Create Event"

### Registering for an Event
1. Browse events and select one
2. Click "Register for Event"
3. Fill in the registration form:
   - First Name
   - Last Name
   - Email
   - Phone (optional)
   - Special Requirements (optional)
4. Submit the form
5. Receive a unique ticket number
6. View or print your ticket

### Managing Categories
1. Navigate to Categories menu
2. Create new categories with name, slug, and description
3. View events in each category
4. Edit or delete categories as needed

### Managing Attendees
1. Navigate to Attendees menu
2. View all registered attendees
3. See ticket numbers, event details, and registration status
4. Filter by event or status

## Database Schema

### Main Tables
- **user**: Event organizers with authentication
- **category**: Event categories
- **event**: Main events table with all event details
- **attendee**: Event registrations with ticket information

### Relationships
- Events belong to Categories (Many-to-One)
- Events belong to Organizers/Users (Many-to-One)
- Attendees belong to Events (Many-to-One)
- Categories have many Events (One-to-Many)
- Users have many organized Events (One-to-Many)

## File Structure

```
src/
├── Controller/          # Controllers for handling requests
│   ├── AttendeeController.php
│   ├── CategoryController.php
│   ├── EventController.php
│   └── HomeController.php
├── Entity/             # Doctrine entities (database models)
│   ├── Attendee.php
│   ├── Category.php
│   ├── Event.php
│   └── User.php
├── Form/               # Symfony forms
│   ├── AttendeeType.php
│   ├── CategoryType.php
│   └── EventType.php
├── Repository/         # Database repositories
│   ├── AttendeeRepository.php
│   ├── CategoryRepository.php
│   ├── EventRepository.php
│   └── UserRepository.php
└── DataFixtures/       # Demo data fixtures
    └── AppFixtures.php

templates/
├── attendee/           # Attendee views
├── category/           # Category views
├── event/              # Event views
├── home/              # Home page
└── base.html.twig     # Base template
```

## API Endpoints

### Events
- `GET /` - Home page with upcoming events
- `GET /event` - List all events
- `GET /event/{id}` - View event details
- `GET /event/new` - Create new event form
- `POST /event/new` - Submit new event
- `GET /event/{id}/edit` - Edit event form
- `POST /event/{id}/edit` - Update event
- `POST /event/{id}` - Delete event

### Categories
- `GET /category` - List all categories
- `GET /category/{id}` - View category details
- `GET /category/new` - Create new category form
- `POST /category/new` - Submit new category
- `GET /category/{id}/edit` - Edit category form
- `POST /category/{id}/edit` - Update category
- `POST /category/{id}` - Delete category

### Attendees
- `GET /attendee` - List all attendees
- `GET /attendee/register/{id}` - Registration form for event
- `POST /attendee/register/{id}` - Submit registration
- `GET /attendee/{id}` - View ticket details
- `POST /attendee/{id}/cancel` - Cancel registration

## Features to Extend

This system can be extended with:
- User authentication and authorization
- Email notifications for registrations
- Payment integration for paid events
- QR code generation for tickets
- Event search and filtering
- Calendar view of events
- Event ratings and reviews
- Social media sharing
- Event analytics dashboard
- Waiting list for full events
- Recurring events
- Multi-language support

## Development

### Adding New Features
1. Create entities in `src/Entity/`
2. Generate migrations: `php bin/console make:migration`
3. Run migrations: `php bin/console doctrine:migrations:migrate`
4. Create forms in `src/Form/`
5. Create controllers in `src/Controller/`
6. Create templates in `templates/`

### Useful Commands

```bash
# Clear cache
php bin/console cache:clear

# Create a new entity
php bin/console make:entity

# Create a new controller
php bin/console make:controller

# Create a new form
php bin/console make:form

# View all routes
php bin/console debug:router

# Reload fixtures (WARNING: This will delete all data)
php bin/console doctrine:fixtures:load
```

## License

This project is open source and available for educational purposes.

## Support

For issues or questions, please refer to the Symfony documentation at https://symfony.com/doc

---

**Developed with Symfony 7.1 Framework**
