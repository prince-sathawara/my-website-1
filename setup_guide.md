# Career Guidance Web Application - Setup Guide

Welcome to the **PathFinder** Career Guidance web application. Follow these instructions to set it up locally on your machine.

## Prerequisites
1. **XAMPP / WAMP / MAMP**: You need a local server environment with PHP 7.4+ and MySQL.
2. Ensure Apache and MySQL services are running.

## Step-by-Step Installation

### Step 1: Place Files
Ensure all the downloaded files are in your web server root directory.
For XAMPP, place the `career_guidance` folder inside `C:\xampp\htdocs\`.
For WAMP, place it in `C:\wamp64\www\`.

### Step 2: Configure Database Settings
The application is designed to automatically create the database and tables for you upon first load! 
However, you need to make sure your MySQL root credentials are correct:

1. Open `includes/db.php`.
2. Check the `$password` variable. If your local root MySQL user has a password, update it here. (Default relies on `''` which is standard for XAMPP).

### Step 3: Launch the Application
1. Open your browser.
2. Go to: `http://localhost/career_guidance/index.php` (or wherever you placed the folder).
3. The DB and tables will be instantly created via PDO since `CREATE DATABASE IF NOT EXISTS career_guidance;` is run automatically.
4. Dummy FAQs and the admin user are also inserted automatically!

### Step 4: Admin Access
You can manage registered students, view applications, and add new FAQs/Careers via the Admin Panel.
- **URL**: `http://localhost/career_guidance/admin/login.php`
- **Username**: `admin`
- **Password**: `admin123`

## Application Features Overview
- **Home Page**: Modern hero section, quick links, mapping of hobbies to careers, and brief step-by-step generic roadmaps.
- **Dynamic Streams**: Detailed pages for Science, Commerce, Arts, Diploma, ITI, etc.
- **Career Quiz**: A JavaScript-powered 15-question quiz calculating the best stream for a student based purely on their choices.
- **Student Registration**: Using core PHP prepared statements. Secure insertions.
- **Admin Panel**: A secured area (via PHP sessions) to view students and add FAQs/careers dynamically into the MySQL database.

## Architecture
This app follows a clean Core PHP structure. 
- `/assets`: Images, CSS, JS files
- `/includes`: Header, Footer, DB Config
- `/database`: Stores the raw SQL schema
- `/admin`: All admin related files

## Support
The UI is styled with Vanilla CSS (CSS3) adhering to visually appealing blue and purple gradients. Custom animations and flex/grid layouts maintain a responsive nature all the way down to mobile devices.
