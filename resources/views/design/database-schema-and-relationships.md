# Database Schema and Relationships

<p class="lead">The tables, constraints and relationships behind the application's data, for reference when building or changing it.</p>

## Table: widgets

### Purpose

Stores widgets, which belong to users and can be nested under a parent widget.

### Columns

| Column       | Type             | Nullable | Default | Notes                        |
| ------------ | ---------------- | -------- | ------- | ---------------------------- |
| id           | bigint unsigned  | No       | AUTO    | PK                           |
| user_id      | bigint unsigned  | No       | -       | FK                           |
| parent_id    | bigint unsigned  | Yes      | -       | FK                           |
| code         | varchar(255)     | No       | -       | UNIQUE                       |
| name         | varchar(255)     | No       | -       |                              |
| slug         | varchar(255)     | No       | -       | UNIQUE                       |
| headline     | varchar(255)     | Yes      | -       |                              |
| overview     | mediumText       | Yes      | -       |                              |
| highlights   | mediumText       | Yes      | -       |                              |
| content      | longText         | Yes      | -       |                              |
| image_name   | varchar(255)     | Yes      | -       |                              |
| file_name    | varchar(255)     | Yes      | -       |                              |
| is_active    | boolean          | No       | true    |                              |
| status       | varchar(255)     | Yes      | -       | A `Widget::STATUS` code      |
| department   | varchar(255)     | Yes      | -       | A `Widget::DEPARTMENTS` code |
| position     | integer unsigned | No       | 0       |                              |
| price        | bigint unsigned  | Yes      | -       |                              |
| extra_data   | json             | Yes      | -       |                              |
| started_at   | timestamp        | Yes      | -       |                              |
| ended_at     | timestamp        | Yes      | -       |                              |
| expired_at   | timestamp        | Yes      | -       |                              |
| published_at | timestamp        | Yes      | -       |                              |
| released_at  | timestamp        | Yes      | -       |                              |
| created_at   | timestamp        | Yes      | -       |                              |
| updated_at   | timestamp        | Yes      | -       |                              |

### Constraints

- `user_id` references `users.id`
- `parent_id` references `widgets.id`

### Relationships

- A widget belongs to a user
- A user has many widgets
- A widget can belong to a parent widget
- A widget has many child widgets
