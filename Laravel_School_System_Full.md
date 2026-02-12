# Laravel School System Full Documentation

## Overview
This project is a Laravel-based school management system designed to handle various administrative tasks for educational institutions. It includes features for managing users, schools, students, reports, settings, and instructions. The system leverages Laravel's MVC architecture, with controllers handling business logic, models interacting with the database, and Blade templates for the user interface.

## Latest Updates (February 4, 2026) - [CHECKPOINT: Complete Livewire Migration]
All Blade templates have been converted to Livewire components, following the "Livewire-First" architecture.

1.  **Complete Blade-to-Livewire Migration**:
    -   **SchoolManagement Module**:
        -   `SchoolsCreate`: Create new school branches
        -   `SchoolsEdit`: Edit existing school branches
        -   `GradesIndex`: Manage academic levels (semesters)
        -   `GradesCreate`: Add new academic levels
        -   `GradesEdit`: Edit academic levels
        -   `InstructionsIndex`: System instructions page
    
    -   **StudentAffairs Module**:
        -   `AdmissionReview`: Review and update student admission submissions
    
    -   **UserManagement Module**:
        -   `UsersIndex`: User management dashboard
        -   `UsersStatistics`: User statistics and analytics
        -   `SettingsIndex`: System settings management

2.  **Old Blade Files Removed**:
    -   `resources/views/SchoolManagement/` - Completely removed
    -   `resources/views/StudentAffairs/` - Completely removed
    -   `resources/views/UserManagement/` - Completely removed

3.  **Route Optimization**:
    -   All routes now point directly to Livewire components
    -   Added named routes for better navigation
    -   Removed intermediate Controller methods that only served views

4.  **Features Implemented**:
    -   Real-time form validation with Livewire
    -   Loading states with spinner icons
    -   Session flash messages for success/error feedback
    -   Live search and filtering with debounce
    -   Interactive guidance panels

## Previous Updates (January 31, 2026) - [CHECKPOINT: JS Consolidation & Payment Tracking]
The system's maintainability and student tracking capabilities were enhanced by unifying front-end logic and adding school fee collection status.

1.  **JavaScript Architecture Consolidation**:
    -   **Unified JS File**: Extracted all inline JavaScript from Blade templates into `public/js/main.js`.
    -   **Redundancy Elimination**: Cleaned up layout and component files to use the unified script.

2.  **Payment Status Implementation**:
    -   **Database Expansion**: Added `payment_status` (enum: `pending`, `paid`) to the `submissions` table.
    -   **Enhanced Models**: Updated `Submission` model with fillable fields and logic for payment tracking.
    -   **UI Filtering**: Added sub-tabs in the "Accepted" section to differentiate between students who paid fees and those who didn't.
    -   **Fee Management**: Integrated fee collection tracking in the review process and controller.

3.  **Statistics Dashboard Enhancements**:
    -   **Collection Metrics**: Integrated fee collection data into the `StatisticsService`.
    -   **Visual Analytics**: Added new analytical views to visualize the ratio of paid vs. pending fees.

4.  **Backend Refinements**:
    -   **Automatic Age Logic**: Moved age calculation logic to `NationalIDService` for consistent use across the system.

## Previous Updates (January 30, 2026) - [CHECKPOINT: Modular Reorganization & Status Expansion]
The system has been further professionalized by reorganizing the backend structure and expanding the student admission workflow.

1.  **Deep Modular Reorganization**:
    -   **Requests Reorganization**: Moved all Form Requests into specialized sub-namespaces under `App\Http\Requests\`.
    -   **Services Reorganization**: Centralized logic into domain-specific services in `App\Services\`.
    -   **Namespace Consistency**: Updated all components to follow the new modular structure.

2.  **Expanded Admission Workflow**:
    -   Added a new **"Re-interview" (إعادة مقابلة)** status.
    -   Updated database schema to support the expanded status field.
    -   Integrated the new status into the Statistics Service and reporting tools.

## Previous Updates (January 29, 2026 - Evening) - [CHECKPOINT: Livewire-First Architecture]
Major refactoring to move towards a modern, efficient "Livewire-First" architecture, reducing code redundancy.

1.  **Full-Page Livewire Components**:
    -   Eliminated redundant Controllers that were only serving views.
    -   Routes now point directly to Livewire components.
    -   Removed intermediate Blade "wrapper" views.

2.  **Logic Consolidation**:
    -   Moved business logic directly into Livewire components and dedicated Services.
    -   Unified Statistics routing to the high-performance `StatisticsDashboard`.

## Previous Updates (January 29, 2026 - Afternoon) - [CHECKPOINT: Advanced Architecture & Service Layers]
Refined the service layer to decouple complex business logic from the presentation layer.

1.  **Extended Service Layer**:
    -   **SubmissionService**: Centralized logic for complex exports (Excel/HTML) and CSV imports.
    -   **StatisticsService**: Decoupled dashboard calculation logic from UI components.

2.  **Advanced Validation**:
    -   Implemented specialized Form Requests for data integrity (e.g., `ImportSubmissionRequest`).

## Previous Updates (January 28, 2026) - [CHECKPOINT: Interactive Dashboards & Modals]
Enhanced user interactivity using Laravel Livewire for SPA-like features.

1.  **Core Livewire Components**:
    - **SchoolsIndex**: Real-time management and modal-based editing.
    - **SubmissionsIndex**: Tab-based filtering and advanced review logic.
    - **StatisticsDashboard**: Real-time data polling and dynamic updates.

2.  **National ID Intelligence**:
    - Automatic data extraction from Egyptian IDs.
    - **Auto-Grade Selection**: Age-based academic placement logic.

## Migration Process
The project utilizes Laravel's built-in migration system.

### Core Infrastructure
- `0001_01_01_000000_create_users_table.php`: Base users table.
- `2026_01_19_170233_add_fields_to_users_table.php`: User roles and school associations.
- `2026_01_19_170057_create_schools_table.php`: School branches.
- `2026_01_19_170058_create_grades_table.php`: Academic levels.
- `2026_01_30_141245_add_re_interview_to_submissions_status.php`: Status expansion.
- `2026_01_31_150000_add_payment_status_to_submissions.php`: Fee collection tracking.

### Student Management Flow
- `2026_01_19_170123_create_submissions_table.php`: The Core Admission Table.
- `2026_01_19_170357_create_students_table.php`: Official academic records.

To refresh and seed the database: `php artisan migrate:fresh --seed`

## Folder Structure
```
school-ent/
├── app/
│   ├── Http/Controllers/      # Orchestrators (minimal, mostly for API)
│   ├── Http/Requests/         # Validation Logic
│   ├── Livewire/              # Reactive UI Components
│   │   ├── SchoolManagement/  # School & Grades Management
│   │   ├── StudentAffairs/    # Admissions & Students
│   │   └── UserManagement/    # Users & Settings
│   ├── Models/                # Database Entities
│   └── Services/              # Business Logic
├── database/                  # Migrations & Seeders
├── public/js/                 # Unified Front-end Logic (main.js)
├── resources/                 # Views & Styles
│   └── views/livewire/        # Livewire Views
└── routes/                    # Web Routes (pointing to Livewire)
```

## Complete Livewire Components List

### SchoolManagement Module
| Component | Description | Route |
|-----------|-------------|-------|
| `SchoolsIndex` | School branches listing | `/schools` |
| `SchoolsCreate` | Create new school | `/schools/create` |
| `SchoolsEdit` | Edit school (ID required) | `/schools/{id}/edit` |
| `GradesIndex` | Academic levels listing | `/students/semesters` |
| `GradesCreate` | Create new grade | `/students/semesters/create` |
| `GradesEdit` | Edit grade (ID required) | `/students/semesters/{id}/edit` |
| `InstructionsIndex` | System instructions | `/instructions` |

### StudentAffairs Module
| Component | Description | Route |
|-----------|-------------|-------|
| `StatisticsDashboard` | Main statistics | `/dashboard` |
| `SubmissionsIndex` | Admission submissions | `/students/submissions` |
| `CreateSubmission` | Create new submission | `/students/submissions/create` |
| `AdmissionReview` | Review submission | `/students/submissions/{id}/review` |
| `SchoolStudents` | Accepted students | `/students` |

### UserManagement Module
| Component | Description | Route |
|-----------|-------------|-------|
| `UsersIndex` | User management | `/users` |
| `UsersStatistics` | User statistics | `/users/statistics` |
| `RolesIndex` | Roles management | `/users/roles` |
| `SettingsIndex` | System settings | `/settings` |

## Key Reference Points
- **Admissions Dashboard**: `/students/submissions`
- **Statistics Hub**: `/students/statistics`
- **Admin Access**: `admin@school.com` / `password`
- **Logic Hub**: All critical calculations (Age, Grade, Stats) are in `App\Services\`.
