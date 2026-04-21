<div align="center">
  <h1>💼 HireHub API</h1>
  <p>A high-performance RESTful API for a freelance marketplace connecting clients and freelancers.</p>
</div>

<hr />

## 📖 Overview
HireHub seamlessly connects **clients** and **freelancers**. Clients can post projects, freelancers submit offers, and the system enforces real-world business rules to ensure smooth collaboration and secure project completion.

---

## 🛠 Tech Stack

- **Framework:** Laravel 12
- **Language:** PHP 8.2
- **Database:** MySQL
- **Architecture:** Clean Architecture (Service-based)
- **Response Format:** Strict JSON REST API

---

## ✨ Key Features

- **User Roles:** Client, Freelancer, Admin
- **Freelancer Verification:** Secure, admin-verified freelancer profiles
- **Project Management:** Support for Fixed & Hourly budget projects
- **Smart Offers System:** Automatic offer rejection logic when a project is secured
- **Review & Rating System:** Real-world feedback mechanism
- **Advanced Filtering:** Sort and filter projects and freelancers seamlessly
- **Performance Optimized:** N+1 query problems eliminated using eager loading (`with()`) and aggregate counts (`withCount()`)

---

## 🏗 Architecture & Principles

Built with maintainability and scalability in mind:

- **Controllers** → HTTP layer & request delegation
- **Services** → Core business logic layer
- **Models** → Database relationships
- **Form Requests** → Strict data validation

> **Principles Applied:** SOLID, Clean Code, Scalable Design.

---

## ⚡ Performance Optimization

We addressed common performance bottlenecks found in standard APIs:
- **Issue:** N+1 queries in project listing & profiles.
- **Fix:** Implemented strict Eager Loading using `with()` and optimized counting via `withCount()`.
- **Result:** Minimized queries & blazing fast JSON responses.

---

## 🚀 Installation & Setup

1. **Clone the repository:**
   ```bash
   git clone https://github.com/aliyounes606/heirhub.git
   cd hirehub
   ```

2. **Install dependencies:**
   ```bash
   composer install
   ```

3. **Environment Setup:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Migration & Seeding:**
   *(Includes: Users, Projects, Offers, and Skills)*
   ```bash
   php artisan migrate --seed
   ```

5. **Start the local server:**
   ```bash
   php artisan serve
   ```

---

## 🛣 API Endpoints

### 🟢 Public Endpoints
- **POST** `/api/register` → Register new user
- **POST** `/api/login` → Login

### 🔵 Authenticated General Endpoints
> **Middleware:** `auth:sanctum`
- **POST** `/api/logout` → Logout user
- **GET** `/api/projects` → List all projects
- **GET** `/api/projects/{project}` → Get project details
- **GET** `/api/freelancers` → List available freelancers
- **GET** `/api/freelancers/{freelancer}` → Get freelancer profile details
- **GET** `/api/bids/{bid}` → View bid details

### 💼 Client Endpoints
> **Middleware:** `auth:sanctum`, `role:client`
- **POST** `/api/projects` → Create a new project
- **PATCH** `/api/bids/{bid}/accept` → Accept a freelancer's bid
- **PATCH** `/api/bids/{bid}/reject` → Reject a freelancer's bid

### 🧑‍💻 Freelancer Endpoints
> **Middleware:** `auth:sanctum`, `verified.freelancer`
- **POST** `/api/bids` → Submit a bid
- **PUT** `/api/profile` → Update profile and skills

### 🛡️ Admin Endpoints
> **Middleware:** `auth:sanctum`, `role:admin`
- **PATCH** `/api/admin/freelancers/{freelancer}/verify` → Verify a freelancer
- **GET** `/api/admin/stats` → Get system statistics

---

## 📄 Example Responses

### ✅ Success Examples

<details>
<summary><b>1. User Registration</b></summary>

```json
{
  "status": "success",
  "message": "تم إنشاء الحساب بنجاح",
  "data": {
    "user": {
      "id": 6,
      "first_name": "Ali",
      "last_name": "Ali",
      "email": "ali@testt.com",
      "city_id": 1,
      "full_name": "Ali Ali",
      "avatar_url": "https://ui-avatars.com/api/?name=Ali+Ali"
    },
    "token": "YOUR_TOKEN"
  }
}
```
</details>

<details>
<summary><b>2. User Login</b></summary>

```json
{
  "status": "success",
  "message": "تم تسجيل الدخول بنجاح",
  "token": "YOUR_TOKEN",
  "user": {
    "id": 6,
    "first_name": "Ali",
    "last_name": "Ali",
    "email": "ali@testt.com",
    "role": "freelancer",
    "full_name": "Ali Ali",
    "avatar_url": "https://ui-avatars.com/api/?name=Ali+Ali"
  }
}
```
</details>

<details>
<summary><b>3. Authenticated User</b></summary>

```json
{
  "status": "success",
  "data": {
    "id": 6,
    "first_name": "Ali",
    "last_name": "Ali",
    "email": "ali@testt.com",
    "role": "freelancer",
    "full_name": "Ali Ali",
    "avatar_url": "https://ui-avatars.com/api/?name=Ali+Ali",
    "profile": null
  }
}
```
</details>

<details>
<summary><b>4. Update Profile</b></summary>

```json
{
  "status": "success",
  "message": "تم تحديث الملف الشخصي والمهارات بنجاح",
  "data": {
    "id": 6,
    "full_name": "Ali Ali",
    "profile": {
      "bio": "Expert developer",
      "hourly_rate": "50.00",
      "availability": "available",
      "is_verified": false,
      "portfolio_links": [
        "https://github.com/Ali-a"
      ],
      "rating_stars": "0.0 ⭐",
      "joined_since": "Member since April 2026",
      "skills": [
        {
          "name": "Laravel",
          "years_of_experience": 0
        },
        {
          "name": "Vue.js",
          "years_of_experience": 0
        }
      ]
    }
  }
}
```
</details>


<details>
<summary><b>5. Freelancers List</b></summary>

```json
{
  "status": "success",
  "data": {
    "data": [
      {
        "id": 1,
        "bio": "Laravel developer with one year of experience",
        "hourly_rate": "25.00",
        "availability": "available",
        "is_verified": true,
        "rating_stars": "0.0 ⭐",
        "joined_since": "Member since April 2026",
        "user": {
          "full_name": "Ali ali",
          "avatar_url": "https://ui-avatars.com/api/?name=Ali+ali"
        },
        "skills": [
          {
            "name": "Laravel",
            "years_of_experience": 1
          }
        ]
      }
    ]
  }
}
```
</details>


<details>
<summary><b>6. Create Project</b></summary>

```json
{
  "message": "تم إنشاء المشروع بنجاح",
  "data": {
    "id": 2,
    "title": "E-commerce Website",
    "budget_type": "fixed",
    "budget": "1000.00",
    "formatted_budget": "$ 1000.00 (Fixed Price)",
    "time_left": "41 days left",
    "user": {
      "full_name": "client client"
    }
  }
}
```
</details>

<details>
<summary><b>7. Projects List</b></summary>

```json
{
  "data": [
    {
      "id": 1,
      "title": "Build E-commerce API",
      "status": "open",
      "days_left": "60 Days left",
      "offers_count": 0,
      "budget": "$1,500.00",
      "owner": {
        "full_name": "HireHub Client"
      }
    }
  ]
}
```
</details>

<details>
<summary><b>8. Verify Freelancer (Admin)</b></summary>

```json
{
  "status": "success",
  "message": "تم التحقق من المستقل بنجاح."
}
```
</details>

### ❌ Error Examples

<details>
<summary><b>Unauthorized Role</b></summary>

```json
{
  "message": "ليس لديك صلاحية للوصول إلى هذا المورد."
}
```
</details>

<details>
<summary><b>Unverified Freelancer</b></summary>

```json
{
  "message": "يجب توثيق حسابك قبل التمكن من التقديم على المشاريع أو تعديل بياناتك."
}
```
</details>

<details>
<summary><b>Unauthenticated Access</b></summary>

```json
{
  "message": "غير مصرح لك بالدخول."
}
```
</details>
