# 🎓 First_Project — University

This is the “First_Project” from my university coursework, built as a foundational web application.
It demonstrates core front-end and back-end skills including CRUD operations, user management, and responsive interfaces.

---

## ✨ Features

* CRUD (Create, Read, Update, Delete) operations for managing core data.
* User registration and login with validation.
* Role-based access to certain functions.
* Responsive design for usability across devices (desktop, tablet, mobile).
* Clean, maintainable code structure to serve as a foundation for further development.

---

## 🏃 Demo / Usage

To test or demo the project:

* Run locally after setup (see Installation).
* Use the UI to create, view, edit, and delete records.
* Log in with a user account to access restricted features.

*(https://drive.google.com/file/d/1VM2DRrQn3M3zRYrJ1VU6iD91Aq5g0R7O/view?usp=drive_link)*

---

## ⚙️ Setup & Installation

1. Clone the repository

   ```bash
   git clone https://github.com/E-emanAshraf/University.git
   cd University/First_Project
   ```
2. Install dependencies (if any)

   ```bash
   composer install
   ```
3. Set up configuration (e.g. database, environment variables)

   ```bash
   # Copy .env.example to .env.
   ```
4. Run database migrations or initial setup 

   ```bash
   php artisan migrate.
   ```
5. Launch the application

   ```bash
   php artisan serve.
   ```

---

## 📂 Project Structure

```
First_Project/
├── public/ or static/             # Public assets (images, CSS, JS)
├── src/                          # Application source files
│   ├── controllers/              # Request handling logic
│   ├── models/                   # Data models / ORM
│   ├── views/ or templates/      # UI / HTML templates
│   ├── routes/                   # API or URL routing
│   ├── config/                    # Configuration files
│   └── utils/ or helpers/         # Reusable utilities
├── tests/                         # Unit / integration tests (if any)
├── .env.example                    # Sample environment variables file
├── README.md                       # This file
└── (other files like requirements, package.json, etc.)
```

## 🛠️ Technologies Used

* HTML5
* CSS3
* JavaScript (ES6+)
* Backend technology (Laravel)
* Database (MySQL)
