# OGSM Tracker Backend

A simple RESTful API for managing Objectives, Goals, Strategies, and Measures (OGSM) using PHP and SQLite.

## Features

- User authentication (JWT)
- CRUD operations for Objectives
- CRUD operations for Goals (nested under Objectives)
- CRUD operations for Strategies (nested under Goals)
- CRUD operations for Measures (nested under Strategies)
- Progress tracking for Measures
- Simple file-based SQLite database
- No external dependencies (except PHP)

## Requirements

- PHP 7.4 or higher
- SQLite extension for PHP
- Web server (Apache/Nginx) with mod_rewrite enabled

## Installation

1. Clone the repository:
   ```bash
   git clone [your-repository-url]
   cd ogsm-tracker-backend
   ```

2. Initialize the database:
   ```bash
   php database/init.php
   ```
   This will create a new SQLite database file at `database/ogsm.sqlite`.

3. Configure your web server to point to the `public` directory.

## API Documentation

### Authentication

#### Register a new user
```
POST /api/register
```
Request body:
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "yourpassword"
}
```

#### Login
```
POST /api/login
```
Request body:
```json
{
  "email": "john@example.com",
  "password": "yourpassword"
}
```

### Objectives

#### List all objectives (GET /api/objectives)
#### Create objective (POST /api/objectives)
#### Get objective (GET /api/objectives/{id})
#### Update objective (PUT /api/objectives/{id})
#### Delete objective (DELETE /api/objectives/{id})

### Goals

#### List goals for objective (GET /api/objectives/{id}/goals)
#### Create goal (POST /api/objectives/{id}/goals)
#### Get goal (GET /api/goals/{id})
#### Update goal (PUT /api/goals/{id})
#### Delete goal (DELETE /api/goals/{id})

### Strategies

#### List strategies for goal (GET /api/goals/{id}/strategies)
#### Create strategy (POST /api/goals/{id}/strategies)
#### Get strategy (GET /api/strategies/{id})
#### Update strategy (PUT /api/strategies/{id})
#### Delete strategy (DELETE /api/strategies/{id})

### Measures

#### List measures for strategy (GET /api/strategies/{id}/measures)
#### Create measure (POST /api/strategies/{id}/measures)
#### Get measure (GET /api/measures/{id})
#### Update measure (PUT /api/measures/{id})
#### Update measure progress (PUT /api/measures/{id}/progress)
#### Delete measure (DELETE /api/measures/{id})

## Example Requests

### Create an Objective
```bash
curl -X POST http://localhost/api/objectives \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -d '{"title":"Increase Revenue","description":"Increase company revenue by 20%"}'
```

### Create a Goal
```bash
curl -X POST http://localhost/api/objectives/1/goals \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -d '{"title":"Acquire 100 new customers","target_date":"2023-12-31"}'
```

## Security

- Always use HTTPS in production
- Store JWT tokens securely (in HTTP-only cookies or secure storage)
- Change the JWT secret in `config/database.php`
- Implement rate limiting in production

## License

MIT
