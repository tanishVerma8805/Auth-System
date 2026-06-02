<div align="center">

# 🔐 Laravel Authentication & Authorization System

### Role-Based Access Control (RBAC) using Laravel Breeze & Spatie Permissions

<p>
A complete authentication and authorization system built with Laravel Breeze and Spatie Roles & Permissions.
</p>

<img src="https://img.shields.io/badge/Laravel-12.x-red?style=for-the-badge&logo=laravel">
<img src="https://img.shields.io/badge/PHP-8.x-blue?style=for-the-badge&logo=php">
<img src="https://img.shields.io/badge/MySQL-Database-orange?style=for-the-badge&logo=mysql">
<img src="https://img.shields.io/badge/Authentication-Breeze-green?style=for-the-badge">
<img src="https://img.shields.io/badge/Authorization-Spatie-purple?style=for-the-badge">

</div>

<hr>

<h2>📖 About The Project</h2>

<p>
This project demonstrates the implementation of a secure and scalable Role-Based Access Control (RBAC) system using Laravel. It provides user authentication, authorization, role management, and permission-based access control through Laravel Breeze and Spatie Permissions.
</p>

<p>
The system ensures that users can only access resources and functionalities assigned to their respective roles and permissions.
</p>

<hr>

<h2>✨ Features</h2>

<h3>🔑 Authentication</h3>

<ul>
<li>User Registration</li>
<li>User Login</li>
<li>User Logout</li>
<li>Session Management</li>
<li>Password Hashing</li>
<li>CSRF Protection</li>
<li>Secure Authentication Flow</li>
</ul>

<h3>🛡️ Authorization</h3>

<ul>
<li>Role-Based Access Control (RBAC)</li>
<li>Permission-Based Access Control</li>
<li>Multiple Role Support</li>
<li>Dynamic Permission Assignment</li>
<li>Middleware Protection</li>
<li>Route Authorization</li>
</ul>

<h3>👥 User Management</h3>

<ul>
<li>Create Users</li>
<li>Manage User Roles</li>
<li>Assign Permissions</li>
<li>View User Information</li>
<li>Access Control Management</li>
</ul>

<hr>

<h2>🏗️ Tech Stack</h2>

<table>
<tr>
<th>Technology</th>
<th>Purpose</th>
</tr>

<tr>
<td>Laravel</td>
<td>Backend Framework</td>
</tr>

<tr>
<td>Laravel Breeze</td>
<td>Authentication Scaffolding</td>
</tr>

<tr>
<td>Spatie Laravel Permission</td>
<td>Roles & Permissions Management</td>
</tr>

<tr>
<td>MySQL</td>
<td>Database</td>
</tr>

<tr>
<td>Blade</td>
<td>Frontend Templating</td>
</tr>

<tr>
<td>PHP</td>
<td>Server-side Programming</td>
</tr>

</table>

<hr>

<h2>🚀 Installation</h2>

<h3>1. Clone Repository</h3>

<pre>
git clone https://github.com/your-username/auth-system.git
cd auth-system
</pre>

<h3>2. Install Dependencies</h3>

<pre>
composer install
npm install
</pre>

<h3>3. Configure Environment</h3>

<pre>
cp .env.example .env
php artisan key:generate
</pre>

<h3>4. Configure Database</h3>

<pre>
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=auth_system
DB_USERNAME=root
DB_PASSWORD=
</pre>

<h3>5. Run Migrations</h3>

<pre>
php artisan migrate
</pre>

<h3>6. Start Development Server</h3>

<pre>
php artisan serve
</pre>

<hr>

<h2>🔄 Authentication Flow</h2>

<pre>
User Registration
       │
       ▼
Account Created
       │
       ▼
User Login
       │
       ▼
Authentication Check
       │
       ▼
Role Verification
       │
       ▼
Permission Verification
       │
       ▼
Access Granted / Denied
</pre>

<hr>

<h2>🎯 Example Roles & Permissions</h2>

<h3>👑 Admin</h3>

<ul>
<li>Create Users</li>
<li>View Users</li>
<li>Edit Users</li>
<li>Delete Users</li>
<li>Assign Roles</li>
<li>Assign Permissions</li>
</ul>

<h3>👨‍💼 Manager</h3>

<ul>
<li>View Users</li>
<li>Edit Users</li>
</ul>

<h3>👤 User</h3>

<ul>
<li>View Dashboard</li>
<li>Update Profile</li>
</ul>

<hr>

<h2>🔒 Middleware Examples</h2>

<pre>
Route::middleware(['auth'])->group(function () {

});

Route::middleware(['role:Admin'])->group(function () {

});

Route::middleware(['permission:create users'])->group(function () {

});
</pre>

<hr>

<h2>📂 Project Structure</h2>

<pre>
app/
├── Http/
│   ├── Controllers/
│   └── Middleware/

├── Models/
│   └── User.php

database/
├── migrations/
├── seeders/

routes/
└── web.php

resources/
└── views/
</pre>

<hr>

<h2>📸 Screenshots</h2>

<img src= "assets/register.png">
<img src= "assets/login.png">
<img src= "assets/permissions.png">
<img src= "assets/roles-create.png">
<img src= "assets/roles.png">
<img src= "assets/users.png">

<pre>
screenshots/
├── login.png
├── register.png
├── roles-create.png
├── users.png
├── roles.png
└── permissions.png
</pre>

<hr>

<h2>🧪 Testing</h2>

<pre>
php artisan test
</pre>

<hr>

<h2>📈 Future Improvements</h2>

<ul>
<li>Email Verification</li>
<li>Password Reset</li>
<li>Two-Factor Authentication (2FA)</li>
<li>User Activity Logs</li>
<li>Audit Trail</li>
<li>API Authentication using Laravel Sanctum</li>
<li>Permission Groups</li>
<li>Role Hierarchy</li>
</ul>

<hr>

<h2>🎓 Learning Outcomes</h2>

<ul>
<li>Laravel Authentication using Breeze</li>
<li>Role-Based Access Control (RBAC)</li>
<li>Spatie Permissions Package</li>
<li>Middleware Authorization</li>
<li>Database Migrations</li>
<li>Eloquent Relationships</li>
<li>Blade Templating</li>
<li>Secure User Management</li>
</ul>

<hr>

<h2>🤝 Contributing</h2>

<p>
Contributions, issues, and feature requests are welcome.
</p>

<pre>
git checkout -b feature/new-feature
git commit -m "Added new feature"
git push origin feature/new-feature
</pre>

<hr>

<h2>📄 License</h2>

<p>
This project is licensed under the MIT License.
</p>

<hr>

<div align="center">

## 👨‍💻 Author

### Tanish Verma

Web Developer • Web Development Enthusiast • Full Stack Learner

⭐ If you found this project useful, consider giving it a star on GitHub!

</div>
