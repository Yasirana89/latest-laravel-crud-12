# 🚀 Laravel 12 Employee Management (Single Model, AJAX CRUD, Modal Based)

This project is a **modern Laravel 12 application** demonstrating how to manage multiple related tables (`employees`, `educations`, `experiences`) using **only one model (`Employee`)** and **one controller** with **AJAX-based CRUD operations** — all on a **single-page interface** without page reloads.

The frontend uses **Bootstrap + jQuery AJAX** for smooth interactions and modals for adding, editing, and viewing employee data.  
It also features **pagination** and a popup card view displaying complete employee information from all tables.

---

## 🧩 Project Features

✅ **Laravel 12 (latest version)**  
✅ **Single Model (`Employee`) for 3 Tables**  
✅ **Single Controller (`EmployeeController`)**  
✅ **AJAX CRUD (Create, Read, Update, Delete) without page reload**  
✅ **Add Employee** modal form  
✅ **Edit Employee** modal form  
✅ **Popup view** that shows all employee, education, and experience data in styled cards  
✅ **Pagination** for large employee lists  
✅ **Factory + Seeder** to generate fake sample data  
✅ **Clean and reusable architecture** — controller uses model methods, not DB facade directly  

---

## 🧠 Database Structure

### 🧍‍♂️ employees
| Field | Type | Description |
|--------|------|-------------|
| id | int | Primary key |
| emp_name | string | Employee full name |
| emp_email | string | Unique email address |
| emp_salary | decimal | Employee salary |
| emp_department | string | Department name |
| emp_age | int | Age of employee |
| emp_contact | string | Contact number |

### 🎓 educations
| Field | Type | Description |
|--------|------|-------------|
| id | int | Primary key |
| employee_id | foreign key | References employees(id) |
| emp_degree | string | Degree name |

### 💼 experiences
| Field | Type | Description |
|--------|------|-------------|
| id | int | Primary key |
| employee_id | foreign key | References employees(id) |
| companies | string | Company names |
| years_of_experience | int | Number of experience years |
| skills | string | Technical skills |

---

## ⚙️ Installation Guide

Follow these steps to set up and run the project locally.

### 1️⃣ Clone the Repository

```bash
git clone https://github.com/your-username/laravel-employee-crud.git
cd laravel-employee-crud
```

### 2️⃣ Install Dependencies

```bash
composer install
npm install
npm run dev
```

### 3️⃣ Create `.env` File

Copy the example environment file:

```bash
cp .env.example .env
```

Then update the database configuration in `.env`:

```
DB_DATABASE=laravel_employee
DB_USERNAME=root
DB_PASSWORD=
```

### 4️⃣ Generate App Key

```bash
php artisan key:generate
```

### 5️⃣ Run Migrations + Seeder

This will create all three tables and fill them with fake demo data:

```bash
php artisan migrate --seed
```

### 6️⃣ Start Development Server

```bash
php artisan serve
```

Then open:  
👉 [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## 🧮 Project Structure

```
app/
 ├── Http/
 │   └── Controllers/
 │       └── EmployeeController.php
 ├── Models/
 │   └── Employee.php
database/
 ├── factories/
 │   └── EmployeeFactory.php
 ├── migrations/
 │   ├── create_employees_table.php
 │   ├── create_educations_table.php
 │   └── create_experiences_table.php
 └── seeders/
     └── EmployeeSeeder.php
resources/
 └── views/
     └── employee.blade.php   ← Single-page view with AJAX CRUD
public/
 └── js/
     └── employee.js          ← AJAX logic
routes/
 └── web.php
```

---

## 🧑‍💻 How It Works

1. The page loads all employees using AJAX with pagination.  
2. “Add Employee” opens a modal form for creating a new employee.  
3. “Edit” opens a prefilled modal form using AJAX data.  
4. “Delete” removes the employee instantly (confirmation popup).  
5. “View” shows a modal with all related data in beautiful Bootstrap cards (Employee, Education, Experience).  
6. No full page reloads — all actions are handled dynamically.

---

## 🧰 Tech Stack

- **Laravel 12**
- **PHP 8.3+**
- **MySQL 8+**
- **Bootstrap 5**
- **jQuery AJAX**
- **Eloquent ORM**
- **Faker** (for seeding)

---

## 📦 Seeder & Factory

You can easily generate fake employees with their related education and experience data:

```bash
php artisan db:seed --class=EmployeeSeeder
```

This populates:
- 10 random employees
- Each with one education record
- Each with one experience record

---

## 🎨 Screenshots (optional)
- **Main Page:** Shows employees list with pagination  
- **Add Modal:** Form for adding a new employee  
- **Edit Modal:** Prefilled form for updating employee  
- **View Popup:** Shows all table data in cards  

*(You can add images/screenshots here after running the project.)*

---

## 🧾 License
This project is open-source under the [MIT License](LICENSE).
