# UI and Style Guide - Laravel School System

This document centralizes the UI/UX design patterns, styling conventions, and front-end architecture of the school management system.

## Front-End Architecture

### 1. JavaScript Consolidation
- **Unified Logic**: All global and component-specific JavaScript (sidebar toggles, dropdown management, chart initializations) is unified in `public/js/main.js`.
- **Redundancy Control**: Avoid inline `<script>` tags in Blade templates. All new UI logic should be appended to the central `main.js`.

### 2. Livewire-First Approach
- **Reactive Components**: The system uses Laravel Livewire for a Single Page Application (SPA) feel.
- **Polling**: Critical dashboards (like Statistics) use real-time polling (every 30 seconds) to refresh data without page reloads.

## UI Components & Design Patterns

### 1. Layout & Navigation
- **Responsive Sidebar**: 
    - **Desktop**: Collapsible for maximum workspace.
    - **Mobile**: Slide-in menu with a dark overlay.
- **Tabs Container**: Used for organizing large datasets (e.g., Submissions filtered by status).

### 2. Modals & Overlays
- **Custom Modals**: Implemented using Livewire with specialized styling.
- **Visual Effects**: Use `backdrop-filter: blur(5px)` and solid semi-transparent backgrounds to ensure readability and focus.

### 3. Data Visualization
- **Chart.js**: Global integration for consistency.
- **Theme Colors**:
    - **Re-interview**: Cyan-themed badges and cards.
    - **Accepted**: Emerald/Green.
    - **Rejected**: Rose/Red.
    - **Paid Fees**: Emerald (Green).
    - **Pending Fees**: Rose (Red).

### 4. Interactive Forms
- **Intelligent Fields**: National ID fields automatically extract birth dates and calculate age.
- **Validation States**: Real-time feedback for required fields and formatting.

## Recent UI/UX Refinements

- **Quick Review Modal**: A focused, two-column layout designed for speed. It highlights student name, ID, school, grade, and age, removing non-essential guardian data.
- **Status Badges**: Dynamic Tailwind CSS classes for consistent status representation across the platform.
- **Age Calculation**: Displayed in "Years, Months, Days" format for precise academic placement.
