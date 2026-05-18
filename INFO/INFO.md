# KidiNet System Context & Architectural Directives (INFO.md)

**TARGET AUDIENCE:** Human Developers, LLMs, and Autonomous AI Agents interacting with this repository.
**PROJECT DEFINITION:** "KidiNet" — A strictly controlled, walled-garden internet environment for children.

## 1. Architectural Paradigm
This project operates as a **Majestic Monolith** using a single Laravel application to serve two fundamentally distinct environments:
1.  **Parent Portal:** A standard Web application accessible via browser.
2.  **Child Sandbox:** A Native Desktop application via NativePHP (Electron).

**CRITICAL RULE FOR AI AGENTS:** You must never conflate the web execution context with the native execution context. They share a database and models but must never share routing, session state, or view logic.

## 2. Technology Stack
* **Backend:** Laravel PHP
* **Frontend/Reactivity:** Livewire, Alpine.js, Tailwind CSS
* **Desktop Wrapper:** NativePHP (Electron Provider)
* **Database:** Standard Laravel configured DB (SQLite local/PostgreSQL production)

## 3. Structural Isolation Protocol
To prevent route cross-contamination and security breaches, the directory structure enforces strict namespaces. Do not deviate from these boundaries.

### Livewire Components
* `app/Livewire/Parent/` -> Logic exclusively for the web portal.
* `app/Livewire/Child/` -> Logic exclusively for the NativePHP application.
* **Forbidden:** Placing domain-specific components in the root `app/Livewire/` without explicit interface boundaries.

### Routing & Middleware
* `routes/web.php` -> Contains only Parent Portal routes. Protected by standard web `auth`.
* `routes/native.php` -> Contains only Child Sandbox routes.
* **Security Barrier:** All routes in `native.php` MUST be protected by an `EnsureNativeExecution` middleware that verifies the application is running within the NativePHP environment (e.g., checking `env('NATIVEPHP_RUNNING')`). The web server must reject access to these routes.

### Views
* `resources/views/layouts/parent.blade.php` -> Standard web layout with navigation.
* `resources/views/layouts/child-native.blade.php` -> Kiosk-mode layout, explicitly stripping standard browser navigation, URL bars, and developer tools.

## 4. Core Data Schema Blueprint
1.  `users`: Parent accounts (Authentication owners).
2.  `children`: Linked to `user_id`. Contains NO PII (Personally Identifiable Information) beyond an alias, age bracket, and permission matrix.
3.  `activity_logs`: Linked to `child_id`. Immutable ledger of actions (website visits, app usage, AI chat metadata) for parental auditing.

## 5. Development & Implementation Directives
* **Repository Rule:** Maintain the monolith. Do not attempt to split the codebase into a polyrepo or multiple Laravel installations. 
* **OS-Level Manipulation:** When writing code for the Child Sandbox, prioritize utilizing NativePHP's `Window`, `Menu`, and `GlobalShortcut` APIs to enforce kiosk mode, disable OS-level escape sequences (like Alt+Tab or Cmd+Q where possible), and trap the user inside the application.
* **Authentication Flow:** Children do not possess passwords or standard login credentials. The Native Application authenticates the hardware via machine-level tokens linked to a parent's account during a one-time initial setup flow.
* **External Requests:** Any web browsing within the child app must be routed through an internal proxy or strictly validated via an allowlist before rendering in an iframe or webview. Do not allow raw URL access.