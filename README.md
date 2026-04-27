# 🚀 HireHub API (Freelance Marketplace System)

HireHub is a backend API built with Laravel for a freelance marketplace platform that connects clients with freelancers.  
Clients can create projects, freelancers can submit bids, and projects are managed through a full workflow system.

---

# 🧠 System Overview (Business Logic)

The system is built around 4 main entities:

### 👤 Users
- Can be `client` or `freelancer`
- Each user has a profile, skills, and optional freelancer profile

### 📌 Projects
- Created by clients
- Contains budget, description, status
- Receives bids from freelancers

### 💰 Bids
- Submitted by freelancers on projects
- Can be accepted or rejected
- Only one bid can be accepted per project

### ⭐ Reviews
- Clients can rate freelancers after project completion
- Used to calculate freelancer rating

---

# 🗄️ Database Structure

## 👤 users
- id
- first_name
- last_name
- email
- password
- role (client | freelancer)
- phone
- city_id

---

## 🧑‍💻 freelancer_profiles
- id
- user_id
- bio
- hourly_rate
- availability_status

---

## 📌 projects
- id
- user_id (client)
- title
- description
- budget
- status (open | in_progress | closed)

---

## 💰 bids
- id
- project_id
- freelancer_id
- amount
- status (pending | accepted | rejected)

---

## ⭐ reviews
- id
- freelancer_id
- client_id
- rating
- comment

---

## 🧠 skills
- id
- name

## pivot: skill_user
- user_id
- skill_id
- years_of_experience

---

## 🏙️ cities
- id
- name

---

# 🔁 System Workflow

## 1. Registration
- User registers as client or freelancer
- If freelancer → creates freelancer profile + skills

---

## 2. Project Creation
- Client creates a project
- Project status = `open`

---

## 3. Bidding Phase
- Freelancers submit bids on projects
- Each bid includes price offer

---

## 4. Bid Selection
- Client accepts one bid
- All other bids automatically rejected
- Project status changes to `in_progress`

---

## 5. Completion
- Project completed
- Client leaves review for freelancer
- Freelancer rating updated automatically

---

# ⚙️ Architecture

The project follows a clean layered architecture:

## 🔹 Controllers
- Handle HTTP requests only

## 🔹 Services
- Business logic layer (main logic lives here)

## 🔹 Repositories
- Database abstraction layer

## 🔹 Events & Listeners
- Handle side effects (notifications, rating updates)

## 🔹 Jobs (Queue)
- Async tasks like notifications

## 🔹 Cache Layer
- Improves performance for freelancers & projects lists

---

# 🚀 Features

- Authentication with Sanctum
- Role-based access (Client / Freelancer)
- Project & Bid system
- Freelancer rating system
- Event-driven notifications
- Queue-based background jobs
- Cached queries for performance
- RESTful API structure

---

# ⚡ Performance Features (Task 4)

- Redis/File caching for heavy queries
- Queue system for notifications
- Event-driven architecture
- N+1 query prevention using eager loading
- Optimized pagination

---

# 🔐 Authentication

Uses Laravel Sanctum:

```http
Authorization: Bearer {token}
📡 API Overview
Auth
POST /api/auth/register
POST /api/auth/login
POST /api/auth/logout
Projects
GET /api/projects
POST /api/projects
GET /api/projects/{id}
PUT /api/projects/{id}
Bids
POST /api/bids
GET /api/bids/{id}
POST /api/bids/{id}/accept
POST /api/bids/{id}/reject
Freelancers
GET /api/freelancers
GET /api/freelancers/{id}
Profile
PUT /api/profile
Stats
GET /api/stats
🧪 Example Flow
Client creates project
Freelancers submit bids
Client accepts bid
System triggers event → notification job runs
Freelancer completes project
Client leaves review
Rating updated automatically
🧑‍💻 Tech Stack
Laravel 12
PHP 8+
MySQL
Sanctum
Queues
Events/Listeners
Cache system
📌 Notes
Queue worker must be running for jobs
Cache improves performance for listing endpoints
Events handle system side effects automatically