#  Laravel Multi-Level Category Management


## Project URL

```
http://127.0.0.1:8000/categories
```


## 🚀 Installation Guide

### 1️⃣ Clone Repository

```bash
git clone https://github.com/milanshah1410/lara-multi-category-crud.git
cd your-project
```

### 2️⃣ Install Dependencies

```bash
composer install
```

### 3️⃣ Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4️⃣ Configure Database

Update `.env` file:

```
DB_DATABASE=your_db
DB_USERNAME=root
DB_PASSWORD=
```

### 5️⃣ Run Migration & Seeder

```bash
php artisan migrate
php artisan db:seed --class=CategorySeeder
```

### 6️⃣ Start Server

```bash
php artisan serve
```


## 👨‍💻 Author

Developed by **Milan Shah**
