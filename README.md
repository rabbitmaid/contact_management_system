# Contact Management System (Connecta)

The Contact Management System is a web-based application designed to help users organize, manage, and track personal and business contacts efficiently. The system provides a centralized repository for storing contact information, associating contacts with organizations, and maintaining accurate records for communication and relationship management.

The application is built with Laravel and follows a structured relational database design that supports scalability, maintainability, and future CRM enhancements.

## Features

- User account management and authentication
- Contact creation, editing, and deletion
- Organization management
- Association of contacts with organizations
- Search and filtering of contacts
- Contact notes and profile information
- Secure ownership of contacts by users
- Scalable database structure for future CRM functionality

## Core Entities

### Users

Users are authenticated individuals who manage contacts within the system.

#### Stored User Information

- First name
- Last name
- Email address
- Password

### User Roles

Users are divided into two types, the administrator and the normal users. The administrator manages the system while the normal users create and manage their contacts in the system.

#### Admin

- Create, edit, and delete users
- Manage all contacts
- Manage all organizations
- View reports and analytics
- Configure system settings

#### User

- Create and manage contacts
- View and update assigned organizations
- Manage their own profile
- Cannot manage other users
- Cannot access system settings

## Organizations

Organizations represent companies, institutions, or groups that contacts may belong to.

### Stored Organization Information

- Organization name
- Website
- Industry

## Contacts

Contacts represent individuals managed by users.

### Stored Contact Information

- First name
- Last name
- Job title
- Birthday
- Notes
- Associated organization / no organization


## Database Relationships

```txt
    User
    └── Has Many Contacts

    Organization
    └── Has Many Contacts

    Contact
    ├── Belongs To User
    └── Belongs To Organization (Optional)
```

## Technology Stack

- Backend: [Laravel](https://laravel.com/docs/13.x/installation)
- Dashboard: [Filament PHP](https://filamentphp.com/docs/5.x/introduction/overview)
- RBAC (Role Based Access Control) : [Laravel Permission by Spartie](https://spatie.be/docs/laravel-permission/v8/introduction)
- Database: [MySQL / MariaDB([]](https://www.mysql.com/)
- Authentication: [Laravel Authentication](https://laravel.com/docs/13.x/authentication)
- ORM: [Laravel Eloquent ORM](https://laravel.com/docs/13.x/eloquent)

## Project Goals

The primary objectives of this project are:

- Provide a centralized contact repository.
- Simplify contact and organization management.
- Ensure data integrity through relational database design.

## Documentation

- [Installation Guide](docs/installation.md)

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
