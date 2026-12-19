<div align="center">
  <img width="100%" src="https://capsule-render.vercel.app/api?type=waving&color=0:0F172A,50:312E81,100:06B6D4&height=180&section=header&text=AttenZ%20Platform&fontSize=38&fontColor=FFFFFF&animation=fadeIn&fontAlignY=38&desc=Attendance%2C%20Timesheet%20%26%20Expense%20Management%20System&descAlignY=62&descSize=15" alt="AttenZ Header" />
</div>

<div align="center">

[![Laravel](https://img.shields.io/badge/Laravel-12.x-6366F1?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-0F172A?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Sanctum](https://img.shields.io/badge/Auth-Laravel%20Sanctum-06B6D4?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com/docs/sanctum)
[![OpenAPI](https://img.shields.io/badge/API%20Docs-Scramble-1E293B?style=for-the-badge)](https://scramble.dedoc.co/)

</div>

---

## Overview

**AttenZ** is an enterprise workforce management platform built with **Laravel 12**, **Tailwind CSS**, and **Laravel Sanctum**. It streamlines daily attendance tracking, timesheet submissions, expense approvals, automated email workflows, push notifications, and PDF/Excel reporting.

---

## Core Modules

| Module | Capabilities |
| :--- | :--- |
| **Attendance** | Daily check-in/check-out tracking, scheduled reminders (`AttendanceReminder`), email approval flows |
| **Timesheets** | Employee timesheet submission, manager email notifications, approval tracking |
| **Expenses** | Expense claim submission, templated email alerts, one-click email approval |
| **Reports & Exports** | PDF generation via **DomPDF** & spreadsheet exports via **Maatwebsite Excel** |
| **Notifications & Sync** | Push alerts via **Firebase** (`kreait/firebase-php`) & **Microsoft Graph** integration |
| **REST API & Docs** | Token auth via **Laravel Sanctum** & auto-generated OpenAPI docs via **Scramble** (`/docs/api`) |

---

## Tech Stack

<p>
  <img src="https://skillicons.dev/icons?i=php,laravel,tailwind,mysql,js,git&theme=dark" alt="Tech Stack" />
</p>

---

## Local Setup

```bash
git clone https://github.com/vishal10812/AttenZ.git
cd AttenZ
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
composer run dev
```

### Run Tests

```bash
php artisan test
```

---

## Author

**Vishal Kumar Pandey** — *Software Developer*

[![Portfolio](https://img.shields.io/badge/Portfolio-Visit-06B6D4?style=flat-square&logo=vercel&logoColor=white)](https://vishalkumarpandey.vercel.app/)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-Connect-6366F1?style=flat-square&logo=linkedin&logoColor=white)](https://linkedin.com/in/vishal-kumar-pandey-081640261)
[![GitHub](https://img.shields.io/badge/GitHub-vishal10812-0F172A?style=flat-square&logo=github&logoColor=white)](https://github.com/vishal10812)
