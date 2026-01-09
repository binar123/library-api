# Library API (Laravel 12)

Simple REST API for managing **Books** and **Authors**.
Used Action Pattern
---

## Requirements

- Docker
- Docker Compose

---

## Setup (Laravel Sail)

1) Copy environment file and start containers:

```bash
cp .env.example .env
./vendor/bin/sail up -d
```

2) Install dependencies and generate application key:

 ```bash
./vendor/bin/sail composer install
./vendor/bin/sail artisan key:generate
```

3) Run database migrations:

```bash
./vendor/bin/sail artisan migrate
```

## Authentication (Laravel Sanctum)

POST ```/api/books``` (and other protected endpoints) require authentication via Sanctum.

### Create a user and issue a token (CLI)

1) Interactive:

```bash
./vendor/bin/sail artisan sanctum:issue-token
```

2) Non-Interactive:

```bash
./vendor/bin/sail artisan sanctum:issue-token --email=dev@example.com --name=postman

```

3) Use as Bearer Token

```bash
Authorization: Bearer <PASTE_TOKEN_HERE>

```

## Create an Author (CLI)

Authors are created via an Artisan command:
```./vendor/bin/sail artisan authors:create```
The command will ask for first name and last name and create a new author record.

## API Documentation

Scramble UI: ```/docs/api```

## Running Tests

```./vendor/bin/sail artisan test```
