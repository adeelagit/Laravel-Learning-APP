# LearnUp App

**LearnUp** is an educational web application built with **Laravel 8**, **Breeze Authentication**, and **Bootstrap**. The application provides separate dashboards for **Admin** and **Students**, allowing seamless management and access to learning content, quizzes, practice questions, and feedback.

---

## Features

### Authentication
- User registration and login using **Laravel Breeze**.
- Role-based authentication for **Admin** and **Students**.

### Admin Dashboard
Admin can manage the learning platform via a sidebar navigation:

- 🏠 **Dashboard** – Overview of statistics with charts.
- 🎓 **Students** – View and manage student accounts.
- 🗂️ **Grades** – Create, update, and delete grades.
- 📚 **Topics** – Manage topics per grade.
- 📁 **Lesson Content** – Upload PDFs, videos, and other lesson materials.
- ❓ **Practice Questions** – Add, edit, and assign practice questions.
- 📝 **Quizzes** – Create and manage quizzes for students.
- 🎮 **Games** – Manage educational games for students.
- 💬 **Student Feedback** – View feedback and respond; email notifications sent upon admin reply.
- 🔒 **Logout** – Securely log out of the admin panel.

### Student
- Access assigned **lessons, quizzes, games, and practice questions** uploaded by the admin  
- Track **progress bars** for quizzes and practice questions  
- View **feedback replies** from admin with unread notifications 
- Secure **logout** 


*Url of Admin register form:*

http://127.0.0.1:8000/admin/register


*Url of student register form:*
http://127.0.0.1:8000/register  - for register 

*Url of student and admin login form:*

http://127.0.0.1:8000/  - for  login student and admin

http://127.0.0.1:8000/login  - for  login student and admin

