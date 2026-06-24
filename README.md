# Symfony Example

## Prerequisites

Install these locally before you start:

- Docker
- Docker Compose
- Node.js and npm

The PHP and Composer tooling run inside Docker. Node/npm are used on the host to build frontend assets for this sample app.

## Installation

### 1. Build and start the containers

From the project root:

```bash
docker compose up -d --build
```

The app is exposed at `http://localhost:3000`

### 2. Install PHP dependencies with Composer in Docker

Run Composer inside the `php` container:

```bash
docker compose exec php composer install
```

### 3. Install frontend dependencies and build assets

Install Node packages

```bash
npm install
npm run build
```

Website is now available at

```text
http://localhost:3000
```

With API docs at 
```text
http://localhost:3000/api/doc
```
