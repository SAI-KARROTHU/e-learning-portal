# E-Learning Portal - ER Diagram Documentation

## Entity Relationship Diagram

### Tables and Relationships

```
┌─────────────────┐
│     users       │
├─────────────────┤
│ user_id (PK)    │───┐
│ email           │   │
│ password        │   │
│ full_name       │   │
│ role            │   │
│ is_verified     │   │
│ otp             │   │
│ otp_expiry      │   │
│ created_at      │   │
│ updated_at      │   │
└─────────────────┘   │
                      │
                      ├───┬──────────────────┐
                      │   │                  │
                      │   │                  │
                      │   │                  │
                      │   │                  │
                      │   │                  ▼
                      │   │         ┌─────────────────┐
                      │   │         │    courses      │
                      │   │         ├─────────────────┤
                      │   │         │ course_id (PK)  │
                      │   └─────────│ instructor_id   │
                      │             │ title           │
                      │             │ description     │
                      │             │ category_id     │
                      │             │ price           │
                      │             │ duration_hours  │
                      │             │ difficulty_level│
                      │             │ thumbnail_url   │
                      │             │ is_published    │
                      │             │ created_at      │
                      │             │ updated_at      │
                      │             └─────────────────┘
                      │                      │
                      │                      │
                      │                      │
                      │                      │
                      │                      │
                      │                      │
┌─────────────────┐   │                      │
│   categories    │   │                      │
├─────────────────┤   │                      │
│ category_id (PK)│◄──┘                      │
│ category_name   │                          │
│ description     │                          │
│ created_at      │                          │
└─────────────────┘                          │
                                             │
                                             │
                                             │
                                             │
                                             │
                                             │
                                             │
┌─────────────────┐         ┌─────────────────┐
│  enrollments    │         │     lessons     │
├─────────────────┤         ├─────────────────┤
│ enrollment_id(PK)│         │ lesson_id (PK)  │
│ user_id (FK)    │─────────│ course_id (FK)  │◄──────┐
│ course_id (FK)  │─────────│ title           │       │
│ enrollment_date │         │ content         │       │
│ progress_%      │         │ video_url       │       │
│ status          │         │ order_number    │       │
└─────────────────┘         │ duration_minutes│       │
                             │ created_at      │       │
                             └─────────────────┘       │
                                                         │
                                                         │
                                                         │
                                                         │
┌─────────────────┐         ┌─────────────────┐         │
│ lesson_progress │         │     reviews     │         │
├─────────────────┤         ├─────────────────┤         │
│ progress_id (PK)│         │ review_id (PK)  │         │
│ user_id (FK)    │─────────│ user_id (FK)    │─────────┤
│ lesson_id (FK)  │─────────│ course_id (FK)  │─────────┤
│ is_completed    │         │ rating          │         │
│ completed_at    │         │ comment         │         │
└─────────────────┘         │ created_at      │         │
                             └─────────────────┘         │
                                                         │
                                                         │
                                                         │
┌─────────────────┐                                     │
│    analytics    │                                     │
├─────────────────┤                                     │
│ analytics_id(PK)│                                     │
│ metric_name     │                                     │
│ metric_value    │                                     │
│ recorded_date   │                                     │
│ created_at      │                                     │
└─────────────────┘                                     │
                                                       │
                                                       │
                                                       │
                                                       │
                                                       │
                                                       │
                                                       │
```

## Table Descriptions

### 1. users
Stores user information including authentication details and roles.
- **Primary Key**: user_id
- **Relationships**: 
  - One-to-many with courses (as instructor)
  - One-to-many with enrollments
  - One-to-many with lesson_progress
  - One-to-many with reviews

### 2. categories
Categorizes courses for better organization.
- **Primary Key**: category_id
- **Relationships**: One-to-many with courses

### 3. courses
Main course information and details.
- **Primary Key**: course_id
- **Foreign Keys**: category_id, instructor_id
- **Relationships**: 
  - Many-to-one with categories
  - Many-to-one with users (instructor)
  - One-to-many with enrollments
  - One-to-many with lessons
  - One-to-many with reviews

### 4. enrollments
Tracks student course enrollments and progress.
- **Primary Key**: enrollment_id
- **Foreign Keys**: user_id, course_id
- **Unique Constraint**: (user_id, course_id) - prevents duplicate enrollments

### 5. lessons
Individual lessons within a course.
- **Primary Key**: lesson_id
- **Foreign Key**: course_id
- **Relationships**: 
  - Many-to-one with courses
  - One-to-many with lesson_progress

### 6. lesson_progress
Tracks student progress on individual lessons.
- **Primary Key**: progress_id
- **Foreign Keys**: user_id, lesson_id
- **Unique Constraint**: (user_id, lesson_id)

### 7. reviews
Student reviews and ratings for courses.
- **Primary Key**: review_id
- **Foreign Keys**: user_id, course_id
- **Unique Constraint**: (user_id, course_id) - one review per course per user

### 8. analytics
Stores analytics data for dashboard visualization.
- **Primary Key**: analytics_id
- **No foreign keys** - independent table for metrics

## Relationships Summary

| Relationship Type | Tables | Description |
|-------------------|--------|-------------|
| One-to-Many | categories → courses | One category can have many courses |
| One-to-Many | users → courses | One instructor can teach many courses |
| One-to-Many | users → enrollments | One user can have many enrollments |
| One-to-Many | courses → enrollments | One course can have many enrollments |
| One-to-Many | courses → lessons | One course can have many lessons |
| One-to-Many | lessons → lesson_progress | One lesson can have many progress records |
| One-to-Many | users → lesson_progress | One user can have many progress records |
| One-to-Many | courses → reviews | One course can have many reviews |
| One-to-Many | users → reviews | One user can write many reviews |

## Key Features

1. **User Roles**: Student, Admin, Instructor
2. **OTP Verification**: Email-based authentication
3. **Course Categories**: Organized learning paths
4. **Progress Tracking**: Lesson and course completion
5. **Review System**: Student feedback and ratings
6. **Analytics**: Dashboard metrics and reporting
