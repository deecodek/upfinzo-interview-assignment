# EMI Processing Application

This application processes loan data to calculate and display EMI (Equated Monthly Installment) details in a dynamic table format task assignmed by Upfinzo.

## Setup Instructions

### Prerequisites
- PHP >= 8.2
- Composer
- MySQL or SQLite

### Installation Steps

1. Clone the repository
2. Navigate to the project directory
3. Install dependencies:
   ```bash
   composer install
   ```
4. Copy the environment file:
   ```bash
   cp .env.example .env
   ```
5. Generate the application key:
   ```bash
   php artisan key:generate
   ```
6. Configure your database settings in the `.env` file
7. Run migrations:
   ```bash
   php artisan migrate
   ```
8. Seed the database with sample data:
   ```bash
   php artisan db:seed
   ```
9. Start the development server:
   ```bash
   php artisan serve
   ```

## Architecture

### Controllers
- `LoanDetailController` - Handles loan detail operations
- `LoginController` - Manages user authentication

### Services
- `AuthService` - Provides authentication logic
- `LoanDetailService` - Processes loan detail operations
- `EmiProcessService` - Handles EMI processing and calculations

### Models
- `User` - Represents user authentication data
- `LoanDetail` - Represents loan information

### Repository Interfaces
- `UserRepositoryInterface` - Defines user data access methods
- `LoanDetailRepositoryInterface` - Defines loan detail data access methods

### Migrations
- `create_loan_details_table` - Defines loan details schema
- `create_users_table` - Defines user authentication schema

## Key Features

- View loan details
- Process EMI calculations
- Display EMI breakdown in a dynamic table

## Routes Configuration

- `GET /` - Welcome page
- `GET /login` - Login page
- `POST /login` - Authenticate user
- `POST /logout` - Logout user
- `GET /loan-details` - View all loan details
- `GET /loan-details/{id}` - View specific loan detail
- `POST /process-emi` - Process EMI calculations
- `GET /emi-data` - Get EMI data for display

## Usage

1. Access the application via browser
2. Login with the following credentials:
   - Username: `developer`
   - Password: `Test@Password123#`
3. Navigate to the loan details page
4. Click "Process EMI Data" to calculate and view EMI breakdown
