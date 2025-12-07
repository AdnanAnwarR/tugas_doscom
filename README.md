# Online Learning Management System

A comprehensive Learning Management System (LMS) built with Laravel 12, featuring role-based access control for administrators, teachers, and students.

## Features

### Admin Features
- User management (create, update, delete users)
- Classroom management (view all classrooms)
- Assignment and exam management
- System-wide statistics and reports
- Comprehensive reporting system (classroom, assignment, exam reports)
- Recent activities monitoring

### Teacher Features
- Create and manage own classrooms
- Create assignments with file attachments
- Create exams with multiple choice and essay questions
- View submission status and grade assignments
- View exam results and statistics
- Generate reports for owned classrooms (classroom, assignment, exam reports)
- Dashboard with submission rates and upcoming deadlines

### Student Features
- Enroll in classrooms using class codes
- View enrolled classrooms and materials
- Submit assignments with file uploads
- Take exams with countdown timer
- View grades and exam results
- Dashboard with pending tasks and upcoming deadlines

### General Features
- Role-based authentication and authorization
- Real-time notifications for upcoming deadlines
- Responsive design with AdminLTE and Bootstrap 5
- File upload security (PDF, DOC, DOCX, ZIP)
- Property-based testing for correctness validation
- CSRF protection and rate limiting

## Tech Stack

- **Framework**: Laravel 12
- **Authentication**: Laravel Breeze
- **Frontend**: AdminLTE 3.2, Bootstrap 5, jQuery
- **Database**: SQLite (configurable)
- **Testing**: PHPUnit with Property-Based Testing
- **Icons**: Font Awesome 6

## Requirements

- PHP 8.2 or higher
- Composer
- Node.js & NPM
- SQLite extension enabled

## Installation

1. Clone the repository
```bash
git clone <repository-url>
cd <project-directory>
```

2. Install PHP dependencies
```bash
composer install
```

3. Install NPM dependencies
```bash
npm install
```

4. Copy environment file
```bash
copy .env.example .env
```

5. Generate application key
```bash
php artisan key:generate
```

6. Run database migrations
```bash
php artisan migrate
```

7. Seed the database (optional)
```bash
php artisan db:seed
```

This will create:
- Default admin account: `admin@example.com` / `password`
- Demo data: 3 teachers, 10 students, classrooms, assignments, exams

8. Build frontend assets
```bash
npm run build
```

## Running the Application

1. Start the development server
```bash
php artisan serve
```

2. Access the application at `http://localhost:8000`

## Default Credentials

After seeding, you can login with:

**Admin Account:**
- Email: `admin@example.com`
- Password: `password`

## Testing

Run all tests:
```bash
php artisan test
```

Run specific test suite:
```bash
php artisan test --filter=AdminUserPropertyTest
```

Run with coverage:
```bash
php artisan test --coverage
```

### Test Statistics
- **Total Tests**: 104
- **Total Assertions**: 22,238
- **Property-Based Tests**: 40 properties with 50-100 iterations each

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # Admin controllers
│   │   ├── Teacher/        # Teacher controllers
│   │   ├── Student/        # Student controllers
│   │   └── Auth/           # Authentication controllers
│   ├── Middleware/         # Custom middleware
│   ├── Requests/           # Form request validation
│   └── Policies/           # Authorization policies
├── Models/                 # Eloquent models
├── Services/               # Business logic services
└── View/Composers/         # View composers

database/
├── factories/              # Model factories
├── migrations/             # Database migrations
└── seeders/                # Database seeders

resources/
└── views/
    ├── admin/              # Admin views
    ├── teacher/            # Teacher views
    ├── student/            # Student views
    ├── layouts/            # Layout templates
    └── auth/               # Authentication views

tests/
└── Feature/                # Feature tests with property-based testing
```

## Key Features Implementation

### Role-Based Access Control
- Three roles: Admin, Teacher, Student
- Middleware for route protection
- Policies for resource authorization

### Classroom Management
- Unique 6-character class codes
- Teacher ownership validation
- Student enrollment system

### Assignment System
- File upload support (PDF, DOC, DOCX, ZIP, max 10MB)
- Deadline tracking with late submission marking
- Resubmission allowed before deadline
- Submission status tracking

### Exam System
- Multiple choice and essay questions
- Countdown timer with auto-submit
- Automatic scoring for multiple choice
- One attempt per student
- Cannot modify exam after attempts exist

### Notification System
- Real-time notifications in navbar
- Upcoming deadlines (within 24 hours)
- Badge count display
- Separate notifications for teachers and students

### Reporting System
- Classroom reports (student count, assignments, exams, average grades, submission rates)
- Assignment reports (submission rates, late submissions, on-time rates)
- Exam reports (completion rates, score distribution, average/highest/lowest scores)
- Date range filtering
- Classroom filtering
- Export to PDF/Excel (placeholder for future implementation)

### Security Features
- Rate limiting (5 login attempts per minute)
- CSRF protection on all forms
- File upload validation
- Password hashing with bcrypt
- Private file storage

## Database Schema

### Main Tables
- `users` - User accounts with roles
- `classrooms` - Classroom information
- `classroom_student` - Enrollment pivot table
- `assignments` - Assignment details
- `submissions` - Student submissions
- `exams` - Exam details with questions JSON
- `exam_attempts` - Student exam attempts with answers JSON

## API Routes

### Admin Routes
- `/admin/dashboard` - Admin dashboard
- `/admin/users` - User management
- `/admin/classes` - Classroom management
- `/admin/assignments` - Assignment management
- `/admin/exams` - Exam management
- `/admin/reports` - Generate and export reports

### Teacher Routes
- `/teacher/dashboard` - Teacher dashboard
- `/teacher/classes` - Manage own classrooms
- `/teacher/assignments` - Manage assignments
- `/teacher/exams` - Manage exams
- `/teacher/reports` - Generate reports for owned classrooms

### Student Routes
- `/student/dashboard` - Student dashboard
- `/student/classes` - View enrolled classrooms
- `/student/classes/join` - Enroll with class code
- `/student/submissions` - Submit assignments
- `/student/exams` - Take exams

## Contributing

This project follows Laravel best practices and includes comprehensive testing. When contributing:

1. Write tests for new features
2. Follow PSR-12 coding standards
3. Update documentation as needed
4. Ensure all tests pass before submitting

## License

This project is open-sourced software licensed under the MIT license.

## Support

For issues and questions, please open an issue in the repository.
