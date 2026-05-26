<p align="center">
  <img src="public/images/chirper_logo.svg" alt="Chirper Logo" width="400">
</p>

# Chirper

The Chirper application allows for visitors to place chirps on a website.

## About

Chirper is a simple social media platform built with Laravel that demonstrates the framework's core features and best practices. The application showcases modern Laravel development techniques including:

- Authentication and authorization
- Database migrations and Eloquent ORM
- Form validation and request handling
- Blade templating engine
- Tailwind CSS for styling

New features:

- Super Admin
- Show/hide password button
- Admin dashboard
- User Managment (change password, make admin)
- Banned Words (add, edit and delete)
- Pagination

## Screenshots

### Super Admin

![Super Admin](./screenshots/superadmin.png)

### Banned Words

![Banned Words](./screenshots/bannedwords.png)

### Pagination

![Pagination](./screenshots/pagination.png)

### User Management

![User Management](./screenshots/usermanagement.png)

### User Management-Admin

![User Management-Admin](./screenshots/usermanagement-admin.png)

### User Management-Activate

![User Management-Activate](./screenshots/usermanagement-activate.png)

### User Management-Deactivate

![User Management-Deactivate](./screenshots/usermanagement-deactivate.png)

### User Management-Delete

![User Management-Delete](./screenshots/usermanagement-delete.png)

### User Management-Remove Admin

![User Management-Remove Admin](./screenshots/usermanagement-remove-admin.png)

### User Management-Restore User

![User Management-Restore User](./screenshots/usermanagement-restore-user.png)

## Getting Started

To run this application locally, follow the instructions.

Create a MySQL database.
Data Import from chirper.sql
Extract the files from chirper.zip into project folder on local hard drive.
Open the project in an editor. Visual Studio Code.

Run these commands in the terminal.

composer install
npm install
cp .env.example .env
php artisan key:generate

Set up the .env file to connect to the MySQL database that you have created above.

php artisan db:seed --force

npm run dev
php artisan serve

Open the website and use these credinationals to login.

admin@admin.com
password

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
