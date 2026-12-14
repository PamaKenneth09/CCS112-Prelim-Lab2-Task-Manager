Project Title: Task Manager Web Application (CCS112 - Prelim Laboratory 2)
Selected Domain: Task or Event Manager
Database Name: task_manager_db
Scope: Full CRUD Operations (CREATE, READ, UPDATE, DELETE)

Setup Instructions:
1. Install and open XAMPP Control Panel, then start Apache and MySQL.
2. Place the "task-manager" project folder inside C:\xampp\htdocs\.
3. Open http://localhost/phpmyadmin in your browser.
4. Click the "Import" tab (or the "SQL" tab) and execute database/project.sql to create the task_manager_db database, the tasks table, and sample records.
5. Verify the database connection settings in db.php (default XAMPP credentials: host=localhost, dbname=task_manager_db, username=root, password=empty).

How to Run All 4 CRUD Operations:
1. READ (View Tasks):
   - Open http://localhost/task-manager/index.php in your browser.
   - All saved tasks are displayed in a responsive table ordered by creation date (newest first), along with priority/status badges and Edit/Delete action buttons.
2. CREATE (Add New Task):
   - Click "+ Add New Task" (or go to http://localhost/task-manager/create.php).
   - Fill out Task Title, Description, Priority, Due Date, and Status, then click "Save Task".
   - Valid submissions are inserted into MySQL and redirect back to index.php with a confirmation alert.
3. UPDATE (Edit Task):
   - Click the "Edit" button on any task row to open edit.php?id=<id>.
   - The form loads pre-filled with the task's current values while keeping the primary key (id) non-editable.
   - Modify the fields and click "Update Task". Server-side validation checks all inputs before updating the record and redirecting to index.php with an update confirmation alert.
   - Navigating to an invalid or nonexistent ID (e.g., edit.php?id=9999) safely displays a "Task not found or invalid task ID." message without exposing errors.
4. DELETE (Remove Task):
   - Click the "Delete" button on any task row.
   - A JavaScript confirmation dialog prompts you to confirm before submitting. Clicking "Cancel" leaves the record untouched; clicking "OK" submits a POST request to delete.php, removes only the selected task, and redirects to index.php with a deletion confirmation alert.

Record Identification & Security (Primary Key + PDO Prepared Statements):
- Every task in the `tasks` table is uniquely identified by its auto-increment primary key (`id`).
- For UPDATE (`edit.php`), the selected task's `id` is passed via the Edit link (`edit.php?id=<id>`), validated with `FILTER_VALIDATE_INT`, fetched via a prepared SELECT (`WHERE id = :id`), and stored in a non-editable hidden input (`<input type="hidden" name="id">`) for the POST submission. The update query executes a PDO prepared statement (`UPDATE tasks SET ... WHERE id = :id`) so only the targeted record is modified and SQL injection is prevented.
- For DELETE (`delete.php`), each row uses an HTML `<form method="POST" action="delete.php">` with a hidden `id` input rather than an unsafe GET link. `delete.php` strictly enforces `POST` requests, validates `id` as a positive integer, confirms the record exists, and executes a PDO prepared statement (`DELETE FROM tasks WHERE id = :id`) to safely delete only the chosen record.
