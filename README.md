# NM Base Framework

> A lightweight PHP MVC framework built from scratch with OOP principles —
> routing, queues, scheduling, Redis, and a clean template engine, all under one roof.

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat-square&logo=php&logoColor=white)
![Version](https://img.shields.io/badge/version-1.0.0-emerald?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-blue?style=flat-square)

---

## Table of Contents

- [Overview](#overview)
- [Architecture](#architecture)
- [File Structure](#file-structure)
- [Getting Started](#getting-started)
- [Requirements](#requirements)

---

## Overview

**NM Base Framework** is a hand-crafted PHP MVC framework designed for developers who want full control over their stack without the overhead of a full-blown framework. Every layer is isolated into a focused, single-responsibility module.

---

## Architecture

### 🔀 Routing

Compiles named routes with dynamic segments into optimised regex patterns. Dispatches HTTP requests to the right controller action.

Key files: `Router.php`, `Route.php`, `RouteCompiler.php`, `Request.php`, `Response.php`

### 🗄 Database & Query Builder

Fluent query builder with joins, aggregates, and where clauses. Wraps PDO with transaction management and SQL validation.

Key files: `QueryBuilder.php`, `JoinBuilder.php`, `WhereBuilder.php`, `SqlValidator.php`

### ⚙️ Queue System

Async job processing via Database, Redis, or Sync drivers. Supports unique job guards to prevent duplicate execution.

Key files: `QueueManager.php`, `Worker.php`, `DatabaseDriver.php`, `RedisDriver.php`

### 🕑 Task Scheduler

Cron-style task scheduling with fluent time expressions. Runs commands, closures, or queued jobs on a defined cadence.

### 🧩 Template Engine

Lightweight view layer with layouts, slots, partials, and escaped output — no bloated dependencies.

### 🔴 Redis Integration

First-class Redis support for caching, queue backend, and rate limiting via a thin, unified client wrapper.

---

## File Structure

```
nm-base-framework/
├── app/
│   ├── Controllers/
│   ├── Models/
│   └── Views/
├── core/
│   ├── Routing/
│   │   ├── Router.php
│   │   ├── Route.php
│   │   ├── RouteCompiler.php
│   │   ├── Request.php
│   │   └── Response.php
│   ├── Database/
│   │   ├── QueryBuilder.php
│   │   ├── JoinBuilder.php
│   │   ├── WhereBuilder.php
│   │   └── SqlValidator.php
│   ├── Queue/
│   │   ├── QueueManager.php
│   │   ├── Worker.php
│   │   ├── DatabaseDriver.php
│   │   └── RedisDriver.php
│   ├── Scheduler/
│   └── View/
├── config/
├── public/
│   └── index.php
└── README.md
```

---

## Getting Started

```bash
# Clone the repository
git clone https://github.com/nooreddinemaiza/nm-base-framework.git
cd nm-base-framework

# Install dependencies
composer install

# Copy and configure environment
cp .env.example .env

# Start a local server
php -S localhost:8000 -t public/
```

---

## Requirements

- PHP 8.0+
- Composer
- MySQL / MariaDB
- Redis *(optional, for queue/cache backend)*

---

## Author

**Nooreddine Maiza** — [nooreddinemaiza.github.io](https://nooreddinemaiza.github.io)

---

*NM Base Framework v1.0.0 — First Release*