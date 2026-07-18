# Laravel Post Management API (V1)

A professional, secure RESTful API built for managing blog posts, fully equipped with user authentication, data transformation, and automated testing suites. Designed with modern backend development best practices using Laravel 11.

## Key Features

- **API Versioning (V1):** Structured with standard API routing and controller versioning (`Api/V1/`) for scalable future enhancements.
- **Robust Authentication:** Secured with user authentication processes using Laravel Breeze and token management.
- **Post Management (CRUD):** Complete endpoint architecture to create, read, update, and delete posts securely.
- **Form Requests & Validation:** Dedicated validation layers (`StorePostRequest`) to enforce data integrity.
- **Data Transformation:** Clean and secure JSON responses utilizing API Resources (`PostResource`, `UserResource`).
- **Automated Testing:** Comprehensive feature and unit tests powered by **Pest PHP** to ensure endpoint reliability.

## Tech Stack

- **Framework:** Laravel 11.x
- **Database:** MySQL
- **Authentication:** Laravel Sanctum / Breeze Tokens
- **Testing Suite:** Pest PHP

## Getting Started

### Prerequisites

- PHP >= 8.2
- Composer
- MySQL

### Installation

1. **Clone the repository:**
    ```bash
    git clone [https://github.com/mohamedyahya125/laravel-api.git](https://github.com/mohamedyahya125/laravel-api.git)
    cd laravel-api
    ```
