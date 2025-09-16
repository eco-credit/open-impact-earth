# Open Impact - Environmental Impact Management System

Open Impact is a comprehensive Laravel-based web application designed for managing environmental impact projects, land areas, and sustainability reporting. The system enables organizations to track environmental restoration projects, manage land managers, monitor milestones, and generate detailed impact reports with metrics like CO2 sequestration, biodiversity value, and ecosystem services.

## Table of Contents

- [Installation](#installation)
- [Google Maps Setup](#google-maps-setup)
- [Database Setup & Seeding](#database-setup--seeding)
- [Running Tests](#running-tests)
- [Development Environment](#development-environment)
- [Application Architecture](#application-architecture)
- [Core Features](#core-features)
- [User Roles & Permissions](#user-roles--permissions)
- [Compliance Analyst Dashboard](#compliance-analyst-dashboard)
- [Role Control Middleware](#role-control-middleware)
- [API Documentation](#api-documentation)
- [Detailed Component Overview](#detailed-component-overview)
- [Optional: Eco Credit Module (Loans & Savings)](#optional-eco-credit-module-loans--savings)

## Installation

### Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js and npm
- MySQL 8.0
- Docker (optional, for Laravel Sail)

### Local Installation

1. **Clone the repository:**
   ```bash
   git clone <repository-url>
   cd open-impact
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies:**
   ```bash
   npm install
   ```

4. **Environment configuration:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure your database in `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=open_impact
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Build frontend assets:**
   ```bash
   npm run build
   # or for development
   npm run dev
   ```

## Optional: Eco Credit Module (Loans & Savings)

The Eco Credit Module is an optional package that enables loans, savings, and group financial/transaction records. You can include or remove it at any time.

### A) Include the module

1. Require the package (uses dev-main):
   ```bash
   composer require "eco-credit/eco-credit-module:dev-main"
   php artisan package:discover
   php artisan optimize:clear
   ```

   If Composer cannot find the repository, ensure your `composer.json` contains:
   ```json
   "repositories": [
       { "type": "vcs", "url": "https://github.com/eco-credit/eco-credit-module" }
   ]
   ```

2. Enable the module in `.env` and clear config cache:
   ```env
   ECO_CREDIT_MODULE=true
   ```
   ```bash
   php artisan config:clear
   ```

3. Run the module migrations (choose one):
   - Run directly from vendor (recommended):
     ```bash
     php artisan migrate --path=vendor/eco-credit/eco-credit-module/src/database/migrations
     ```
   - Or copy the migration(s) into your app, then run:
     ```bash
     cp vendor/eco-credit/eco-credit-module/src/database/migrations/* database/migrations/
     php artisan migrate
     ```

4. Enable the transaction trait on `App\Models\User` so accounts/transactions are available to components:
   - In `app/Models/User.php`, uncomment the import and trait usage:
     - `use EcoCredit\EcoCreditModule\Models\TransactionTrait;`
     - Add `TransactionTrait` to the class `use` list.

5. Verify UI tabs (behind the env flag):
   - Outputs index/show pages will display Environmental/Financial tabs when `ECO_CREDIT_MODULE=true`.
   - Land Manager show page will display Transaction and Financial tabs.

### B) Remove/disable the module

1. Disable via `.env`:
   ```env
   ECO_CREDIT_MODULE=false
   ```
   ```bash
   php artisan config:clear
   ```

2. (Optional) Remove the package:
   ```bash
   composer remove eco-credit/eco-credit-module
   composer clear-cache
   php artisan optimize:clear
   ```

## Google Maps Setup

The application integrates Google Maps on project (Output) pages via a Livewire `map-component`.

1. Create a Google Maps JavaScript API key and enable required libraries.
2. Add the key to `.env`:
   ```env
   GOOGLE_MAPS_API_KEY=your_key_here
   ```
3. The key is read from `config/google.php` and injected by `resources/views/layouts/app.blade.php`.
4. Clear the config cache after changing `.env`:
   ```bash
   php artisan config:clear
   ```
5. Reload the app; the Maps script will load only when a key is present.

### Docker Installation (Laravel Sail)

1. **Start the containers:**
   ```bash
   ./vendor/bin/sail up -d
   ```

2. **Run migrations and seeders:**
   ```bash
   ./vendor/bin/sail artisan migrate --seed
   ```

3. **Build assets:**
   ```bash
   ./vendor/bin/sail npm run build
   ```

## Database Setup & Seeding

### Running Migrations

```bash
php artisan migrate
# or with Sail
./vendor/bin/sail artisan migrate
```

### Database Seeding

The application includes comprehensive seeders that create:

- **Admin user** (`admin@email.com` / `Secret11`)
- **Client Owner** (`clientOwner@email.com` / `Secret11`)
- **Two organizations** with complete hierarchies
- **System users** (Project Managers, Field Officers)
- **Compliance analysts** (`analyst1@email.com`, `analyst2@email.com` / `Secret11`)
- **Sample outputs** with associated data
- **Land managers** and land areas
- **Milestones** and milestone files
- **Georeferences** for mapping

```bash
php artisan db:seed
# or with Sail
./vendor/bin/sail artisan db:seed
```

### Fresh Installation with Sample Data

```bash
php artisan migrate:fresh --seed
# or with Sail
./vendor/bin/sail artisan migrate:fresh --seed
```

## Running Tests

The application includes comprehensive test coverage using PHPUnit.

### Run all tests:
```bash
php artisan test
# or with Sail
./vendor/bin/sail artisan test
```

### Run specific test suites:
```bash
# Feature tests
php artisan test --testsuite=Feature

# Unit tests
php artisan test --testsuite=Unit

# API tests
php artisan test tests/Feature/Api/

# Livewire component tests
php artisan test tests/Feature/Livewire/
```

### Test Coverage Areas:
- **API endpoints** (Authentication, GDPR, Georeferences, Land Areas)
- **Controllers** (Output, Data Management, User Management)
- **Livewire components** (Modals, Forms, Account Management)
- **Authentication flows**
- **User role permissions**

## Development Environment

### Development Server:
```bash
php artisan serve
# or with Sail
./vendor/bin/sail up
```

### Asset Compilation:
```bash
# Development (with hot reload)
npm run dev

# Production build
npm run build
```

### Code Quality:
```bash
# Laravel Pint (code formatting)
./vendor/bin/pint

# Debug with Laravel Debugbar (included in dev dependencies)
# Available at /_debugbar when APP_DEBUG=true
```

## Application Architecture

### Framework & Technologies

- **Backend**: Laravel 11 with PHP 8.2+
- **Frontend**: Livewire 3.4 with Bootstrap 5.2.3
- **Database**: MySQL with Eloquent ORM
- **Authentication**: Laravel Sanctum for API tokens
- **File Processing**: CSV/ZIP upload and processing
- **Mapping**: Interactive maps with georeference support
- **Charts**: Laravel Charts for data visualization

### Key Dependencies

- **Livewire**: Real-time UI components
- **Wire Elements Modal**: Modal management
- **Spatie Laravel Sluggable**: SEO-friendly URLs
- **Laravel UI**: Authentication scaffolding
- **Eco Credit Module**: Custom environmental credit system

## Core Features

### 1. Project Management (Outputs)
- **Output Creation**: Environmental projects with funding basis tracking
- **Project Hierarchy**: Organizations → Outputs → Land Areas → Milestones
- **Slug-based URLs**: SEO-friendly project identification
- **Multi-organization Support**: Isolated data per organization

### 2. Land Area Management
- **Geographic Tracking**: Latitude/longitude coordinates
- **Area Calculations**: Support for hectares and acres
- **Land Manager Assignment**: User assignment to specific areas
- **Milestone Integration**: Progress tracking per land area

### 3. Impact Reporting System
- **Environmental Metrics**:
  - CO2 sequestered and reduced emissions
  - Number of trees planted/added
  - People benefiting from projects
  - Biodiversity value assessment
  
- **Ecosystem Services Tracking**:
  - Climate regulation
  - Water timing and flow regulation
  - Erosion control
  - Soil quality maintenance
  - Pollination services
  - Natural hazard mitigation
  - Nutrient cycling

- **Dynamic Report Generation**: Configurable metrics per output
- **Multi-year Tracking**: Historical data and projections

### 4. User Management & Roles
- **Hierarchical Role System**: Admin → Client Owner → Project Manager → Field Officer → Land Manager
- **Organization Isolation**: Users see only their organization's data
- **GDPR Compliance**: Consent tracking and data management
- **Field Officer Assignment**: Land managers assigned to field officers

### 5. Data Upload & Processing
- **CSV Import**: Bulk user and land area creation
- **ZIP File Support**: Multi-file uploads with automatic extraction
- **Data Validation**: Comprehensive validation during import
- **Import Timestamps**: Track data source and timing

### 6. Interactive Mapping
- **Georeference Management**: Center points and boundaries
- **Visual Land Areas**: Color-coded mapping
- **Zoom Controls**: Detailed area inspection
- **Legend Generation**: Dynamic map legends

### 7. Milestone Tracking
- **Progress Monitoring**: File-based milestone evidence
- **Image Management**: Photo uploads with metadata
- **GPS Coordinates**: Location-stamped evidence
- **Timeline Views**: Chronological progress display

## User Roles & Permissions

### Admin
- **System-wide access** to all organizations and data
- **User management** across all organizations
- **System configuration** and maintenance

### Client Owner
- **Organization management** and settings
- **Output creation** and high-level oversight
- **User management** within organization
- **Financial and compliance reporting**

### Project Manager
- **Output management** for assigned projects
- **Land manager oversight** and assignment
- **Impact report generation** and validation
- **Milestone review** and approval

### Field Officer
- **Land manager support** and training
- **Data collection** coordination
- **Field verification** of milestones
- **Local community** liaison

### Land Manager
- **Land area management** for assigned plots
- **Milestone documentation** and photo uploads
- **Progress reporting** to field officers
- **GPS coordinate** recording

## API Documentation

### Authentication
```bash
POST /api/login
# Returns Sanctum token for API access
```

### Core Resources
```bash
# Outputs
GET /api/outputs          # List user's outputs
GET /api/outputs/{id}     # Show specific output

# Land Areas
POST /api/land-areas      # Create land area
GET /api/land-areas/{id}  # Show land area
DELETE /api/land-areas/{id} # Delete land area

# Georeferences
POST /api/georeferences   # Create georeference
PUT /api/georeferences/{id} # Update georeference
DELETE /api/georeferences/{id} # Delete georeference

# User Management
GET /api/user            # Current user profile
PUT /api/user            # Update profile
DELETE /api/user         # Delete account (GDPR)

# GDPR Compliance
POST /api/gdpr           # Record consent/data preferences

# Milestones
GET /api/milestones      # List milestones
GET /api/milestone-files # List milestone files
POST /api/milestone-files # Upload milestone evidence
```

## Detailed Component Overview

### Models & Database Schema

#### Core Models:

**Output (Projects)**
- Primary project entity with funding basis
- Relationships: Organization, Users, Land Areas, Milestones, Impact Reports
- Slug-based routing for SEO
- Calculated attributes: hectares under management, project year

**User**
- Multi-role system with organization isolation
- GDPR compliance fields (consent, data processing, data sharing)
- Hierarchical relationships (field officers → land managers)
- Unique identifiers for field data collection

**Organization**
- Multi-tenant architecture root
- Settings: currency, contact information
- Isolation: users only see their organization's data

**LandArea**
- Geographic boundaries with coordinate support
- Unit conversion (hectares ↔ acres)
- Milestone and georeference associations
- Size calculations and management metrics

**ImpactReport**
- Environmental impact metrics storage
- Configurable reporting fields
- Multi-year data tracking
- Ecosystem services quantification

**Milestone**
- Project progress tracking
- File attachment support
- GPS coordinate recording
- Timeline-based organization

**Georeference**
- Geographic coordinate management
- Map center point definition
- Boundary and area calculations
- Integration with mapping components

### Services Layer

**UploadDataService**
- Orchestrates CSV and ZIP file processing
- Delegates to specialized services
- Handles multi-format data imports

**CsvService**
- CSV parsing and validation
- Data format standardization
- Multi-sheet support via array keys
- Empty value handling and cleanup

**UserService**
- Bulk user creation from imports
- Role assignment and validation
- Organization membership management
- Field officer assignment logic

**LandAreaService**
- Geographic data processing
- Coordinate validation and conversion
- Area calculation and management
- Integration with mapping systems

**ZipService**
- Archive extraction and processing
- File organization and storage
- Temporary file management
- Media file handling

### Livewire Components

**ImpactReportComponent**
- Dynamic impact report configuration
- Multi-metric selection and validation
- Real-time form updates
- Report generation and storage

**MapComponent**
- Interactive geographic visualization
- Land area boundary display
- Zoom and pan controls
- Legend generation and management

**AccountComponent**
- User profile management
- Currency and preference settings
- Password change functionality
- Email update handling

**UploadDataModal**
- File upload interface
- Format validation (CSV/ZIP)
- Progress indication
- Error handling and feedback

**MilestoneDisplayComponent**
- Timeline-based milestone view
- Pagination for large datasets
- Image gallery integration
- Progress tracking visualization

### Frontend Architecture

**Bootstrap 5 Integration**
- Responsive design system
- Component consistency
- Mobile-first approach
- Accessibility compliance

**Livewire Real-time Updates**
- Server-side rendering
- Minimal JavaScript footprint
- Real-time form validation
- Dynamic content updates

**Modal System**
- Wire Elements Modal integration
- Lazy loading for performance
- Form submission handling
- Error state management

**Asset Pipeline**
- Vite build system
- SASS preprocessing
- JavaScript bundling
- Hot module replacement

### Security Features

**Authentication & Authorization**
- Laravel Sanctum token management
- Role-based access control
- Organization-level isolation
- Route protection middleware

**GDPR Compliance**
- Consent tracking and management
- Data processing preferences
- Right to deletion implementation
- Audit trail maintenance

**Data Validation**
- Comprehensive input validation
- File type and size restrictions
- Geographic coordinate validation
- Enum-based constraint enforcement

**File Security**
- Upload path restrictions
- File type validation
- Virus scanning integration points
- Secure storage implementation

## Compliance Analyst Dashboard

The Compliance Analyst experience is a focused dashboard for milestone verification and land area review.

- **Route**: `/compliance-dashboard` (route name: `compliance`)
- **Access**: Only users with role `RoleEnum::COMPLIANCE_ANALYST`
- **Login redirect**: Analysts are redirected to the compliance dashboard after login
- **Navbar**: Brand and Dashboard links route analysts to the compliance dashboard
- **Map**: Displays all land areas for the analyst's organization using the existing `MapComponent`
- **Scoring**: Dropdown values include: Not Yet Scored, Compliant, Non-Compliant, Photos Unclear
- **UX details**:
  - Counters, navigation (Prev/Next), and the scoring form are hidden when there are no scores to complete
  - Requires a valid Google Maps API key (see [Google Maps Setup](#google-maps-setup))

### Seeded Analyst Accounts (for local development)

- `analyst1@email.com` / `Secret11`
- `analyst2@email.com` / `Secret11`

> Tip: For a fresh environment, run:
>
> ```bash
> php artisan migrate:fresh --seed
> ```

## Role Control Middleware

A flexible middleware controls role-based access using an allow/deny mode with one or more roles.

- **Alias**: `role.control`
- **Signature**: `role.control:<mode>,<ROLE_1>,<ROLE_2>,...`
  - Modes: `allow` (or `only`), `deny` (or `except`)
  - Roles can be enum names (e.g. `COMPLIANCE_ANALYST`) or enum values (e.g. `Compliance Analyst`)

### Examples

- Allow only compliance analysts:
  ```php
  Route::middleware(['auth', 'role.control:allow,COMPLIANCE_ANALYST'])->group(function () {
      Route::get('/compliance-dashboard', ComplianceComponent::class)->name('compliance');
  });
  ```
- Deny compliance analysts from other authenticated pages:
  ```php
  Route::middleware(['auth', 'role.control:deny,COMPLIANCE_ANALYST'])->group(function () {
      Route::resource('outputs', OutputController::class)->only(['index', 'show']);
  });
  ```

- Allow multiple roles:
  ```php
  Route::middleware(['auth', 'role.control:allow,CLIENT_OWNER,PROJECT_MANAGER'])->group(function () {
      // routes...
  });
  ```

This comprehensive system provides organizations with powerful tools for environmental impact management, from project inception through detailed reporting and compliance monitoring.

## License

MIT License

Copyright (c) 2025 Open Impact contributors

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
