# 📦 Learn HMVC in Laravel

## Modular Application Development with Laravel

**Learn HMVC in Laravel** is a learning-oriented repository that focuses on implementing the **HMVC (Hierarchical Model–View–Controller)** architecture using the **Laravel Framework**. This project is intended as a practical guide for developers who want to understand how to structure Laravel applications in a **modular, clean, and scalable** way.

By separating application features into independent modules, HMVC helps improve code organization, maintainability, and team collaboration—especially for medium to large-scale Laravel projects.

---

## 🎯 Purpose

* Learn the concept and workflow of HMVC in Laravel
* Understand modular application structure
* Practice building independent and reusable modules
* Apply best practices for scalable Laravel development

---

## ✨ What You Will Learn

* HMVC fundamentals in Laravel
* Creating and managing Laravel modules
* Organizing Controllers, Models, Views, and Routes per module
* Communication between modules
* Clean and maintainable project structure

---

## 🛠 Tech Stack

* **Framework** : Laravel
* **Architecture** : HMVC (Modular Development)
* **Language** : PHP
* **Database** : MySQL (optional for learning)
* **Template Engine** : Blade

---

## 🧩 HMVC Structure Overview

This project follows an HMVC-based modular structure where each feature is isolated into its own module.

### Example Folder Structure

```
Modules/
├── Auth/
│   ├── Http/
│   │   └── Controllers/
│   ├── Models/
│   ├── Routes/
│   └── Views/
├── User/
├── Product/
└── Dashboard/
```

Each module can contain its own:

* Controllers
* Models
* Views
* Routes
* Migrations (optional)

---

## ⚙️ Installation

1. Clone the repository

```bash
git clone https://github.com/username/learn-hmvc-laravel.git
```

2. Navigate to the project directory

```bash
cd learn-hmvc-laravel
```

3. Install dependencies

```bash
composer install
```

4. Copy environment file

```bash
cp .env.example .env
```

5. Generate application key

```bash
php artisan key:generate
```

6. Configure database in `.env` (optional)

7. Run migrations (if available)

```bash
php artisan migrate
```

8. Run the development server

```bash
php artisan serve
```

---

## 📌 Project Status

🚧 **Learning & Experimental Project**
This repository is intended for educational purposes and experimentation with HMVC architecture in Laravel.

---

## 🤝 Contributions

Contributions are welcome for learning purposes.

1. Fork the repository
2. Create a new feature branch
3. Commit your changes
4. Submit a Pull Request

---

## 📄 License

This project is licensed under the **MIT License**.

---

## 👨‍💻 Author

Created as a personal learning project to explore HMVC architecture in L
