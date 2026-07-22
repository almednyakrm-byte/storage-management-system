# نظام إدارة المخازن (الاستورages، الإصنع، المبيعات)
==========================

### Overview & Project Purpose

نظام إدارة المخازن هو تطبيق مفتوح المصدر يهدف إلى تسهيل إدارة المخازن في الشركات، مما يسمح للمستخدمين بمراقبة وتحليل البيانات المتعلقة بالاستورages، الإصنع، والمبيعات. يعتمد النظام على تقنيات البرمجة الحديثة مثل Docker و MySQL و Laravel.

### Project Structure Mapping


.
├── app
│   ├── Controllers
│   ├── Models
│   ├── Providers
│   ├── Requests
│   └── Services
├── config
│   ├── database.php
│   ├── middleware.php
│   └── routes.php
├── database
│   ├── migrations
│   └── seeds
├── docker-compose.yml
├── docker
│   ├── Dockerfile
│   └── laravel
│       ├── Dockerfile
│       └── laravel.ini
├── public
│   ├── css
│   ├── js
│   └── index.php
├── resources
│   ├── lang
│   ├── views
│   └── assets
├── tests
│   ├── Feature
│   └── Unit
├── vendor
└── .env


### Step-by-Step Instructions on Running the Environment using Docker-compose up

1. **تأكد من توفر Docker و Docker Compose على جهازك**.
2. **افتح ترمينال** و انتقل إلى مجلد المشروع.
3. **أدخل الأمر التالي** لتشغيل Docker Compose: `docker-compose up -d`
4. **انتظر حتى يتم تشغيل جميع الخدمات**.
5. **افتح ترمينال جديد** و انتقل إلى مجلد المشروع.
6. **أدخل الأمر التالي** لتشغيل تطبيق Laravel: `docker-compose exec app php artisan serve`
7. **افتح متصفحك** و انتقل إلى `http://localhost:8000` لفتح تطبيق Laravel.

### Listing of Modules, Tables, and Roles

#### Modules

* استورages (إدارة المخازن)
* الإصنع (إدارة الإنتاج)
* المبيعات (إدارة المبيعات)

#### Tables

* `stores` (إدارة المخازن)
* `products` (إدارة المنتجات)
* `sales` (إدارة المبيعات)
* `orders` (إدارة الطلبات)
* `employees` (إدارة الموظفين)
* `roles` (إدارة الأدوار)

#### Roles

* `admin` (مسؤول النظام)
* `store_manager` (مدير مخزن)
* `sales_manager` (مدير مبيعات)
* `employee` (موظف)

### Contact Developer Details

* **اسم المطور**: [اسمك]
* **بريد إلكتروني**: [بريدك الإلكتروني]
* **رابط GitHub**: [رابط GitHub الخاص بك]
* **رابط LinkedIn**: [رابط LinkedIn الخاص بك]

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com
