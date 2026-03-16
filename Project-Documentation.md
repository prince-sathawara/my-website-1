# PathFinder - Comprehensive Career Guidance Platform

PathFinder is a complete, dynamic web application designed to help students after their 10th or 12th standard figure out the best career path. It features a full assessment quiz, stream mapping, dynamic professional course enrollment, and a fully functional Admin Panel to manage everything on the website without editing code.

---

## 🚀 How to Run the Project

### Prerequisites
- PHP (Version 7.4 or newer)
- MySQL / MariaDB (Usually included in XAMPP or WAMP)

### Option 1: Using XAMPP / WAMP (For Local Testing & Database Management)
1. Ensure the `career_guidance` folder is inside your server root directory:
   - **XAMPP**: `C:\xampp\htdocs\career_guidance`
   - **WAMP**: `C:\wamp64\www\career_guidance`
2. Open your **XAMPP Control Panel** and "Start" both **Apache** and **MySQL**.
3. Go to your browser and type: `http://localhost/career_guidance/index.php`.
4. *Note: The database (`career_guidance_db`), tables, and dummy data will be created automatically the very first time you visit the page!*

### Option 2: Using the Built-In PHP Server (Quick Run)
*(Assuming you already have MySQL running in the background).*
1. Open a terminal (Command Prompt or PowerShell) inside the `career_guidance` folder.
2. Run the following command:
   ```bash
   php -S localhost:8000
   ```
3. Open your browser and go to: `http://localhost:8000/`.

---

## 🔐 Admin Panel Details

You can manage all inquiries, students, courses, careers, and quiz rules through the Admin Dashboard.
- **Admin URL:** `http://localhost:8000/admin/login.php`
- **Username:** `admin`
- **Password:** `admin123`

---

## 🧠 How the Career Quiz System Works

The Career Quiz is a dynamic evaluation engine designed to suggest the best academic/professional stream for a user.

1. **Pre-Quiz Inquiry Gate:** The quiz cannot be accessed immediately. Users clicking "Career Quiz" must first submit their Name, Email, and Phone. Once submitted:
   - Their session unlocks safely.
   - Their details are saved to the backend as a "Career Quiz Unlock" inquiry.
2. **Taking the Quiz:** The quiz consists of several questions analyzing the student's behavior, skills, and interests.
   - **Important:** The questions and their stream-associations are not hardcoded. They are fetched **dynamically** from the database!
3. **The Result & Algoritihm:** When the user finishes, the system tallies the points associated with Science, Commerce, Arts, or Diploma, and reveals their highest match.
4. **Data Syncing:** Upon getting their result, an invisible AJAX background request sends their calculated recommended stream directly to the Admin Panel. You can view exactly who took the quiz and what they got by clicking **"Quiz Results"** in the Admin dashboard.
5. **Admin Control:** Want to change a quiz question? Go to the Admin Dashboard > **"Manage Quiz"** and you can add new behavioral questions or delete old ones instantly.

---

## 💬 How the Inquiry System Works

The website actively captures leads through a robust inquiry system.

1. **The 30-Second Popup:** When a user explores the website for more than 30 seconds, an asynchronous modal pops up asking if they need counseling. To respect their experience, it uses browsers' `SessionStorage` to ensure it only aggressively interrupts them once per session.
2. **Dedicated Locations:** If a user closes the popup, they can still inquire via:
   - The persistent "Inquiry Now" button at the top header.
   - The dedicated `inquiry.php` page via the footer links.
3. **The Dropdown Segment:** Every inquiry form requires the user to specify their tier from an "Inquiry For" dropdown (e.g., *After 10th*, *Diploma*, *ITI*).
4. **Admin Logging:** Submitted inquiries drop straight into the Admin Panel under the **"Core Inquiries"** tab, complete with timestamps and their exact "Inquiry For" category so you can assign the right counselor to call them.

---

## 🎓 How the Course Management System Works

The platform acts as an enrollment hub for 10th-grade preparation, degrees, and modern professional certificates.

1. **Dynamic Catalog (`courses.php`):** 
   - All courses are grouped neatly by Category.
   - They are programmatically sorted so "After 10th" tier courses always display at the top, followed by 11th, 12th, and higher education.
   - There are responsive **Tabs** at the top allowing students to filter the grid down to specific categories instantly.
2. **Smart Application Form (`register.php`):** 
   - When users click "Register Now" or "Enroll", they are taken to the official student enrollment form.
   - The **"Select Course"** dropdown reads directly from the database schema `courses_list`. It dynamically prints every active course's Title alongside its exact Fee.
3. **Admin Control:** Everything on the `courses.php` page and dropdowns are driven by your Admin Panel.
   - To launch a new program, go to your Admin Dashboard > **"Manage Courses"**.
   - Type in the Title, Category, Fee, Duration, and Benefits.
   - The exact moment you hit "Add Course", the frontend website updates across the internet!

---

## 📊 How Stream Careers Work
If a student explores the "Science" or "Commerce" details page, they will see a list of careers they can pursue.
- In the Admin Panel under **"Add Careers"**, you can select any stream and continuously type in new emerging jobs (e.g. *Prompt Engineer*, *AI Specialist*, etc.).
- The system will dynamically inject these jobs right onto the public stream details page seamlessly!
