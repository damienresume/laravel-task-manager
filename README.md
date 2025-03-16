# Laravel Task Manager

A robust task management application built with Laravel that helps you organize, track, and manage your tasks efficiently.

## 📋 Features

- **User Authentication**: Secure registration and login system
- **Task Management**: Create, view, update, and delete tasks
- **Task Categories**: Organize tasks with custom categories
- **Task Priority Levels**: Set priority levels for your tasks
- **Due Dates**: Assign due dates to keep track of deadlines
- **Task Status**: Track progress with different status options
- **Search & Filter**: Find tasks quickly with powerful search and filtering options
- **Responsive Design**: Works seamlessly on desktop and mobile devices

## 🔧 Requirements

- PHP >= 8.0
- Composer
- Node.js & NPM
- MySQL or PostgreSQL
- Laravel requirements as specified in the [Laravel documentation](https://laravel.com/docs/10.x/deployment#server-requirements)

## 🚀 Installation

1. **Clone the repository**

```bash
git clone https://gitlab.com/engineer-damien-lawson-codes/laravel-task-manager.git
cd laravel-task-manager
```

2. **Install PHP dependencies**

```bash
composer install
```

3. **Install NPM dependencies and compile assets**

```bash
npm install
npm run dev
```

4. **Create a copy of the .env file**

```bash
cp .env.example .env
```

5. **Generate application key**

```bash
php artisan key:generate
```

6. **Configure the database in .env file**

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=
```

7. **Run migrations and seed the database**

```bash
php artisan migrate --seed
```

8. **Start the local development server**

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`.

## ⚙️ Configuration

### Email Configuration

Configure email settings in your `.env` file for task notifications:

```
MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### Queue Configuration

For background processing of notifications:

```
QUEUE_CONNECTION=database
```

Run the queue worker:

```bash
php artisan queue:work
```

## 📝 Usage Guide

### Dashboard

After logging in, you'll be taken to the dashboard where you can see an overview of your tasks.

### Creating Tasks

1. Click on the "New Task" button
2. Fill in the task details:
   - Title (required)
   - Description
   - Category
   - Due date
   - Priority level
3. Click "Save Task"

### Managing Tasks

- **View Task**: Click on any task to view its details
- **Edit Task**: Click the edit icon on a task or in the task detail view
- **Delete Task**: Click the delete icon (tasks can be recovered from the trash)
- **Mark as Complete**: Click the checkbox next to a task

### Filtering and Searching

- Use the search bar to find tasks by keyword
- Filter tasks by:
  - Status (Pending, In Progress, Completed)
  - Priority (Low, Medium, High, Urgent)
  - Category
  - Due date range

### Categories

Manage your task categories from the Categories section in the sidebar.

## 🔄 API Documentation

The Laravel Task Manager provides a RESTful API for integration with other applications.

### Authentication

API requests require a Bearer token that can be obtained through the `/api/login` endpoint.

### Available Endpoints

- `GET /api/tasks` - List all tasks
- `GET /api/tasks/{id}` - Get a specific task
- `POST /api/tasks` - Create a new task
- `PUT /api/tasks/{id}` - Update a task
- `DELETE /api/tasks/{id}` - Delete a task
- `GET /api/categories` - List all categories

For detailed API documentation, refer to the `/api/documentation` endpoint when the application is running.

## 🧪 Testing

Run the test suite with:

```bash
php artisan test
```

## 🤝 Contributing

We welcome contributions to the Laravel Task Manager! Here's how you can help:

1. **Fork the repository**
2. **Create a feature branch**:
   ```bash
   git checkout -b feature/amazing-feature
   ```
3. **Commit your changes**:
   ```bash
   git commit -m 'Add some amazing feature'
   ```
4. **Push to the branch**:
   ```bash
   git push origin feature/amazing-feature
   ```
5. **Open a Pull Request**

### Coding Standards

- Follow PSR-12 coding standards
- Write tests for new features
- Keep documentation updated

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 📞 Support

If you encounter any problems or have questions, please open an issue on the GitLab repository.

