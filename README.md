# Mini ERP Procurement Module (Laravel 12)

A Mini ERP Procurement Module built with **Laravel 12** following clean architecture, Eloquent relationships, database transactions, and Laravel best practices.

This project demonstrates a complete procurement workflow where employees create Purchase Requisitions (PR), managers approve or reject them, and the procurement team generates Purchase Orders (PO) from approved requisitions.

---

## 🚀 Features

### 📊 Dashboard

* Total Products
* Total Suppliers
* Pending Purchase Requisitions
* Approved Purchase Requisitions

---

### 📦 Product Management

* Create Product
* View Product List
* Update Product
* Delete Product
* Stock Management

---

### 🚚 Supplier Management

* Create Supplier
* View Supplier List
* Update Supplier
* Delete Supplier

---

### 📝 Purchase Requisition (PR)

* Create Purchase Requisition
* Multiple Products in a Single Requisition
* Automatic PR Number Generation (`PR-00001`)
* Prevent Duplicate Products in the Same Requisition
* Quantity Validation (Must be Greater Than Zero)
* Database Transaction for Data Integrity
* Search by:

  * PR Number
  * Employee
  * Department
* Filter by Status
* Approve / Reject Requisition
* Approved Requisitions Cannot Be Edited or Deleted
* Requisition Report

---

### 📄 Purchase Order (PO)

* Create Purchase Order Only from Approved Requisitions
* Automatic PO Number Generation (`PO-00001`)
* Supplier Selection During PO Creation
* Purchase Order Report
* Search by:

  * PO Number
  * PR Number
  * Supplier Name
  * Supplier Phone

---

### 📦 Inventory Management

* Product Stock Automatically Decreases when Products are Added to a Purchase Requisition
* Stock Automatically Restores if Requisition Items are Removed
* Transaction-based Stock Updates

---

## 🛠 Laravel Concepts Used

* Laravel 12
* MVC Architecture
* Resource Controllers
* Blade Templates
* Eloquent ORM
* Model Relationships
* Route Model Binding
* Request Validation
* Database Transactions
* Query Builder
* Pagination
* Search & Filtering
* Seeders
* Database Migrations

---

## 🗂 Database Structure

* Departments
* Employees
* Suppliers
* Products
* Purchase Requisitions
* Requisition Items
* Purchase Orders

---

## 🔗 Eloquent Relationships

* Department → Employees
* Employee → Department
* Purchase Requisition → Employee
* Purchase Requisition → Department
* Purchase Requisition → Requisition Items
* Requisition Item → Product
* Purchase Order → Supplier

---

## ✅ Business Rules

* Automatic PR Number Generation
* Automatic PO Number Generation
* Only Approved Purchase Requisitions Can Generate Purchase Orders
* Duplicate Products Are Not Allowed Within the Same Requisition
* Quantity Must Be Greater Than Zero
* Approved Requisitions Cannot Be Edited
* Approved Requisitions Cannot Be Deleted
* All Critical Operations Use Database Transactions
* Input Validation for Every Form
* Search and Filter Support
* Clean CRUD Operations

---

## 📸 Modules

* Dashboard
* Product Management
* Supplier Management
* Purchase Requisition Management
* Purchase Order Management
* Reports

---

## ⚙️ Installation

```bash
git clone https://github.com/samim5274/fleek_task.git

cd fleek_task

composer install

cp .env.example .env

php artisan key:generate

php artisan migrate --seed

php artisan serve
```

---

## 💻 Technologies

* PHP 8.x
* Laravel 12
* MySQL
* Blade
* Tailwind CSS
* Font Awesome

---

## 📁 Project Structure

```
app/
├── Models
├── Http
│   ├── Controllers
│   └── Requests
database/
├── migrations
├── seeders
resources/
├── views
routes/
```

---

## 📌 Assignment Objectives Covered

* ✅ Dashboard
* ✅ Product CRUD
* ✅ Supplier CRUD
* ✅ Purchase Requisition with Multiple Products
* ✅ Auto PR Number
* ✅ Duplicate Product Qty update Prevention
* ✅ Quantity Validation
* ✅ Database Transactions
* ✅ Approve / Reject Workflow
* ✅ Prevent Editing/Deleting Approved PR
* ✅ Purchase Order Creation from Approved PR
* ✅ Auto PO Number
* ✅ Search Functionality
* ✅ Status Filtering
* ✅ PR & PO Reports
* ✅ Resource Controllers
* ✅ Eloquent Relationships
* ✅ Form Validation
* ✅ Blade UI
* ✅ Database Migration & Seeder
* ✅ Pagination
* ✅ Product Search
* ✅ Stock Update Logic
* ✅ Query Optimization

---

## 👨‍💻 Author

**Shamim Hossain**

Laravel Backend Developer

GitHub: https://github.com/samim5274
