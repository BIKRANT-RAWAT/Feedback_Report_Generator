# AI-Powered Program Feedback & Report Generator

A web-based feedback management system built with **Laravel** that allows employees to submit feedback on organizational programs and enables administrators to generate structured, AI-powered feedback analysis reports using the **Google Gemini API**.

The application centralizes feedback collection, provides program-level insights, and generates downloadable PDF reports to support data-driven decision-making.

## Screenshots

### Homepage
![Homepage](images/homepage.png)

### Employee Signup
![Employee Signup](images/empsignup.png)

### Employee Dashboard
![Employee Dashboard](images/emplogin.png)

### Admin Dashboard
![Admin Dashboard](images/admindb.png)

### AI-Generated Report
![AI-Generated Report](images/airepo.png)

## Key Features

### Employee Module
- Employee registration with name, office ID, email, and password.
- Secure employee login using office ID and password.
- View programs created by the administrator.
- Submit feedback for individual programs.
- Rate programs on a scale of 1–10.
- Update previously submitted feedback.
- Prevent duplicate feedback submissions for the same program.

### Admin Module
- Secure admin login with predefined credentials.
- Create and manage programs.
- View program details and submitted feedback.
- View feedback ratings and average program ratings.
- Access feedback submitted by different employees.
- Generate AI-powered feedback analysis reports.
- View previously generated reports.
- Download reports as PDF documents.

### AI-Powered Report Generation
- Integrates the Google Gemini API for feedback analysis.
- Sends program information, ratings, and feedback data for analysis.
- Generates structured reports containing:
  - Executive Summary
  - What Participants Liked
  - What Participants Disliked
  - Critical Feedback
  - Areas for Improvement
  - Recommendations
  - Overall Conclusion
- Stores generated reports in the database.
- Displays reports through a dedicated report page.
- Generates downloadable PDF reports.

## Technology Stack

| Category | Technologies |
|---|---|
| Backend | PHP, Laravel |
| Frontend | HTML, CSS, Bootstrap 5, Blade |
| Database | MySQL |
| AI Integration | Google Gemini API |
| PDF Generation | Laravel DomPDF |
| Development Environment | XAMPP |
| Dependency Management | Composer |
| Version Control | Git |

## Application Architecture

The application follows Laravel's MVC architecture.

- **Models:** Handle database entities and relationships, including users, programs, feedback, and reports.
- **Views:** Blade templates render employee pages, admin dashboards, feedback forms, and reports.
- **Controllers:** Manage authentication, program creation, feedback submissions, and report generation.
- **Services:** The Gemini report service handles communication with the Gemini API and processes the generated report.
- **Middleware:** Protects employee and administrator routes based on authentication and user roles.

## Database Structure

The application uses four primary database entities:

| Table | Purpose |
|---|---|
| `users` | Stores employee and administrator accounts, including roles and office IDs. |
| `programs` | Stores programs created by administrators. |
| `feedbacks` | Stores employee feedback and ratings for programs. |
| `reports` | Stores AI-generated report data in JSON format. |

### Relationships

- One employee can submit feedback for multiple programs.
- One program can receive feedback from multiple employees.
- Each feedback entry belongs to one employee and one program.
- One program can have multiple generated reports.
- Each report belongs to a program and records the administrator who generated it.

## Installation and Setup

Follow these steps to run the project locally.

### 1. Clone the Repository

```bash
git clone https://github.com/YOUR_USERNAME/Feedback_Report_Generator.git
```

Navigate into the project directory:

```bash
cd Feedback_Report_Generator
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Configure Environment Variables

Create your environment file:

```bash
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Open `.env` and configure your database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=feedback_report_generator
DB_USERNAME=root
DB_PASSWORD=
```

Create a MySQL database named `feedback_report_generator` using phpMyAdmin or MySQL.

### 4. Configure Administrator Credentials

Add the following configuration to your `.env` file:

```env
ADMIN_NAME="System Administrator"
ADMIN_ID=ADMIN001
ADMIN_EMAIL=admin@example.com
ADMIN_PASSWORD="YourStrongAdminPassword"
```

The administrator account is created through the database seeder. Public administrator registration is not available.

### 5. Configure Google Gemini API

Obtain a Gemini API key and add the following to `.env`:

```env
GEMINI_API_KEY=your_gemini_api_key
GEMINI_MODEL=gemini-3.5-flash-lite
```

Keep your API key private. Do not commit your `.env` file to GitHub.

### 6. Configure the Application

Make sure `config/services.php` contains the following Gemini and admin configuration:

```php
'admin' => [
    'name' => env('ADMIN_NAME', 'System Administrator'),
    'office_id' => env('ADMIN_ID'),
    'email' => env('ADMIN_EMAIL'),
    'password' => env('ADMIN_PASSWORD'),
],

'gemini' => [
    'api_key' => env('GEMINI_API_KEY'),
    'model' => env('GEMINI_MODEL', 'gemini-3.5-flash-lite'),
],
```

### 7. Run Database Migrations

```bash
php artisan migrate
```

### 8. Create the Administrator Account

```bash
php artisan db:seed --class=AdminSeeder
```

### 9. Start the Development Server

```bash
php artisan optimize:clear
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

## Application Workflow

1. Employees register and log in using their office credentials.
2. Employees view programs created by the administrator.
3. Employees submit ratings and written feedback for programs.
4. Administrators log in through the admin portal.
5. Administrators create programs and review submitted feedback.
6. The administrator generates an AI-powered report.
7. The Gemini API analyzes the feedback and returns a structured report.
8. The report is saved in the database and displayed in the application.
9. Administrators can download the report as a PDF.

## Security and Validation

- Separate employee and administrator authentication.
- Role-based route protection using middleware.
- Password hashing through Laravel's hashing mechanism.
- CSRF protection on form submissions.
- Server-side validation for registration, login, program creation, and feedback.
- Unique employee office IDs and email addresses.
- One feedback entry per employee per program.
- API credentials stored in environment variables rather than application code.

## Future Enhancements

Potential improvements include:

- Interactive charts and visual analytics for program feedback.
- Filtering and searching feedback by rating or keyword.
- Exporting feedback data to Excel or CSV.
- Comparing feedback trends across multiple programs.
- Automated scheduled report generation.
- Deployment with production-grade hosting and monitoring.

## Author

**Your Name**

GitHub: [Your GitHub Profile](https://github.com/YOUR_USERNAME)

LinkedIn: [Your LinkedIn Profile](https://www.linkedin.com/in/YOUR_LINKEDIN_USERNAME/)

---

*Built with Laravel, MySQL, Bootstrap, and Google Gemini API.*