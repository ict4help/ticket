# Ticket Management System (TMS)

IMPORTANT: Please check the DEMO of the application before you get it. Download is free, but support and updates are paid.

<p>Please check our video on <a href="https://www.youtube.com/watch?v=gKHI0T6fxGQ" target="_blank">TMS</a></p>
<p>Check the demo on <a href="https://tmsdemo.allinsidemarket.eu" target="_blank">DEMO</a></p>
<p>You can thank to <a href="https://allinsidemarket.eu" target="_blank">Allinside Market Codes</a></p>
<p>You can buy me a coffee <a href="https://buymeacoffee.com/allinside" target="_blank">Allinside</a></p><a href="https://www.buymeacoffee.com/allinside" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;" ></a>

[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com)
![License](https://img.shields.io/badge/License-ASLA%20Commercial-blue)
![Status](https://img.shields.io/badge/Status-Active%20Development-success)

A modern **Ticket Management System (TMS)** built with **Laravel**...

A modern **Ticket Management System** built with **Laravel**, designed to simplify issue tracking, customer support, and internal team collaboration.

## Features

* 🎫 Ticket creation and management
* 📊 Dashboard with ticket statistics
* 👥 User and Agent roles
* 🔒 Authentication and authorization
* 📂 Ticket categories
* 🚦 Ticket statuses (New, Open, Pending, Closed, etc.)
* 👤 Ticket ownership and assignment
* 🔍 Advanced search and filtering
* 📱 Responsive Bootstrap 5 interface
* ⚡ Fast frontend asset compilation with Vite

## Technology Stack

* **Backend:** Laravel
* **Frontend:** Blade Templates, Bootstrap 5
* **JavaScript:** Vite
* **Database:** MySQL
* **Authentication:** Laravel Authentication
* **Icons:** Bootstrap Icons

## Requirements

* PHP 8.2+
* Composer
* Node.js 20+
* MySQL 8+
* Apache or Nginx

## Installation

```bash
git clone https://github.com/ict4help/ticket.git
cd ticket

composer install
npm install

cp .env.example .env

php artisan key:generate

# Configure your database credentials in .env

php artisan migrate --seed

npm run build

php artisan serve
```

## Roles

### User

* Create support tickets
* View own tickets
* Track ticket status
* Reply to assigned tickets

### Agent

* Manage assigned tickets
* Change ticket status
* Assign ownership
* Manage ticket categories
* Respond to customers

## Project Status

This project is under active development and new features are continuously being added.

## Planned Features

* Email notifications
* File attachments
* Internal notes
* Ticket priorities
* SLA management
* API
* Activity logs
* Dark mode
* Real-time notifications
* Reports and analytics

## License

Copyright © Allinside RO.

This software is licensed under the **ASLA Commercial License**.

You may not copy, modify, distribute, sublicense, or use this software without prior written permission from **Allinside RO**.

For commercial licensing inquiries, please contact **Allinside RO**.

---

**Ticket Management System (TMS)** is a commercial help desk solution developed by **Allinside RO**, focused on providing a modern, secure, and efficient platform for managing customer support and internal service requests.
