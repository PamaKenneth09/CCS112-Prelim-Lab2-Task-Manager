Project Title: Task Manager Web Application (CCS112 - Prelim Laboratory 2)
Selected Domain: Task or Event Manager
Database Name: task_manager_db
Scope: CREATE, READ, UPDATE, and DELETE (Full CRUD)

Setup Instructions:
1. Install and open XAMPP. Start Apache and MySQL.
2. Copy the "task-manager" folder into C:\xampp\htdocs\.
3. Open http://localhost/phpmyadmin in your browser.
4. Click "Import" (or the "SQL" tab) and run database/project.sql to create the database, table, and sample records.
5. Check the database credentials in db.php (default: host=localhost, user=root, password=empty).

How to Run:
1. Open your browser and go to http://localhost/task-manager/index.php to view all saved tasks (READ).
2. Click "+ Add New Task" to open create.php and add a new task (CREATE).
3. Click "Edit" on any task to open edit.php, modify the pre-filled fields, and click "Update Task" (UPDATE).
4. Click "Delete" on any task and confirm the prompt to remove that record (DELETE).

Notes on Update and Delete:
- Each task is identified by its primary key (id) from the tasks table.
- When editing a task, edit.php validates the id, loads the existing record, keeps the id in a hidden field so it cannot be changed, and saves updates via POST using a PDO prepared statement (WHERE id = :id).
- When deleting a task, index.php submits the task id through a POST form after a confirmation prompt, and delete.php removes only that record using a PDO prepared statement (WHERE id = :id).
