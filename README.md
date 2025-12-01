#  News Aggregator Backend (Laravel 10)

This project is a backend system for a **News Aggregator Application**, built with **Laravel 10**.  
It fetches articles from multiple external news APIs, stores them locally, and exposes clean API 
endpoints for the frontend.

##  Authentication

All `/api/v1/*` routes (except `login`) require a **Bearer token**.

### **Login Credentials (Seeded Users)**

| Role  | Email                | Password |
|-------|----------------------|----------|
| Admin | admin@example.com    | password |
| User  | user@example.com     | password |

### **Login Endpoint**

1. `POST /api/v1/login`  
   Request body:
   ```json
   {
     "email": "admin@example.com",
     "password": "password"
   } 
   Response: 
   ```json
     {
    "success": true,
    "message": "Login successful",
    "data": {
        "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIzIiwianRpIjoiNmRkYTVlZWYzMWZhNTRiNDgxY2QxNDE3NGQwN2UwM2VlYzlkNzhkMGFjNGE1NzgwZjNhOGJhODNlY2VkNGU1ZjNhN2I5YWEwY2FhNTFhNWIiLCJpYXQiOjE3NjQ2MDExOTguMjUzNzk0LCJuYmYiOjE3NjQ2MDExOTguMjUzNzk5LCJleHAiOjE3OTYxMzcxOTguMjMzODE0LCJzdWIiOiIxIiwic2NvcGVzIjpbXX0.X45u9qvPBEFljMf6syrxYfrFyjN5lZ8mOxyQ5yyOB2BVOokpODiG9my0dykbpEysvnxekjKDB4yYntrvh7s4I5X0v1ZE0zAZa5a31LDAqDF88je8T8fsiEQohO-F-cDITVuR2ynxMI0ZI7xzKg1dyLngoJQcLLTzfJx-sA52ssJG3rhiE1XHhbxaI1xS6s9ZpKdq0FCSubGNkIadXIYS57grCYiNv18z7MDmTnSuwatH42yuTxEO1BDoQhX3JgyrgJ7OUMbPJBDHoRrKkK98lAcBOuywwFZreqGmZLIPfqAUKp5amcw7Di3sZhLzyjoncb3ey9iP2xIYgsvUoj3eDtJed-BgfJHR1HM_FVqSXQ1Uuy8okOFBe8doLLdF6PQWCFal4g6iexX6LQD0K_bI1Mwf1T_EE9ryDokh-zuDc49su8AFxVMcolzrOJY274CGr6sFPxju_ZzhpszhG1FnQcSJWbcrsWSnFpGckYLmeszlUS9suv0JY6SkwS9SgPpPWZjiLQdaJs5dUgph7MN-yvuF3U_vrsFo6j6689PGZoYGi_FcP-FZjojgjHPIgO7Hd7X3yhrOwu1YoWDN02nmHKLiVM-1tlG8mWmoytdj-3SVnPUGWliVRM7wCZSPCx4FS-nN65TSSEXmAu5gRYjeceXXLH8Vt2vEyLyaDvmCEnI",
        "token_type": "Bearer",
        "expires_at": "2026-12-01T14:59:58.000000Z",
        "user": {
        "id": 1,
        "name": "Admin User",
        "email": "admin@example.com",
        "roles": [
            "admin"
        ]
        }
    }
    }```

2. Add header to every subsequent request:  
   `Authorization: Bearer xxxxxxxx`

---

##  API Endpoints (Main)

### **GET /api/v1/articles**
Fetch articles with filtering.

Parameters:
- `search`
- `sources[]`
- `categories[]`
- `authors[]`
- `from_date`
- `to_date`
- `page` (default 1)
- `per_page` (default 20)

### **GET /api/v1/articles/{id}**
Fetch single article.

### **POST /api/v1/login**
User login (Token-based).

### **GET /api/v1/profile**
User profile info

###  Features Implemented
- Fetch articles from **4 external APIs** (NYTimes, Guardian, NewsAPI, OpenNews)
- Store aggregated articles locally in MySQL
- Filtering, searching, and pagination
- DTO structure for Requests & Responses
- Repository + Service Architecture (SOLID)
- API Resources for consistent response formatting
- Custom ApiResponse helper for success/error payloads
- Containerized with **Docker + Docker Compose**

---

##  Tech Stack
- PHP 8.2
- Laravel 10
- MySQL 8
- Nginx
- Docker & Docker Compose
- GuzzleHttp for API consumption

---

#  Project Structure (Key Folders)

app/

├── DTO/

│ ├── Requests/

│ └── Responses/

├── Http/

│ ├── Controllers/

│ ├── Resources/

│ └── Middleware/

├── Services/

├── Repositories/

├── Traits/

└── Models/

└── docker/

  └── nginx/

└── tests/

  └── Units/

#  Environment Setup


### 1️. Clone the project

git clone https://github.com/esekelvin24/news-aggregator.git
cd news-aggregator

### 2️. Copy environment file

cp .env.example .env


### 3️. Generate app key

php artisan key:generate


### 4️. Update your API keys inside `.env` or you can use mine gotten from the .env.example

NYT_API_KEY=

OPENNEWS_API_KEY=

GUARDIAN_API_KEY=

NEWSAPI_API_KEY=


### 5️. Run migrations

- php artisan migrate


### 6. Install Laravel Passport for OAuth 2.0

- php artisan passport:install

### 7. Scheduler / Article Fetching

The project uses Laravel Scheduler to periodically fetch articles from external APIs.

- php artisan schedule:run


---

#  Running Tests

Unit test was written to test the service layer of this app, to check kindly run the command below

- php artisan test


---


#  Running With Docker (Recommended)

Ensure Docker & Docker Compose are installed.

1. Ensure you have rename the .env.example to .env
2. Update your API keys inside `.env` or you can use mine gotten from the .env.example

   NYT_API_KEY=

   OPENNEWS_API_KEY=

   GUARDIAN_API_KEY=

   NEWSAPI_API_KEY=

### Start Containers:

Go to the project root directory and run the command below

- docker-compose up -d



### Visit Application:

http://localhost:8081/api/documentation



#  Best Practices Used (DRY, SOLID, KISS)
- **Repository Pattern** → decouples DB from services  
- **Service Layer** → business logic separated  
- **DTOs** → request/response clean structure  
- **ApiResponse Helper** → unified responses  
- **Dependency Injection Everywhere**  
- **Each class has one job (Single Responsibility)**  

---

