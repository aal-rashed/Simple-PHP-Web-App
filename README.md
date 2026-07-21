# Simple PHP Web App – Name & Age Database with Status Toggle

This project is a simple web application built using PHP, HTML, JavaScript, CSS, and SQL.  
It allows users to submit their name and age, store the data in a MySQL database, display all records, and toggle each record’s status (0 ↔ 1) using AJAX without refreshing the page.

The project is hosted on a free domain provided by InfinityFree.

---

##  Features

- Add new person (name + age)
- Store data in MySQL database
- Display all records in an HTML table
- Toggle status (0 ↔ 1) using AJAX
- Live update without page reload
- Hosted on InfinityFree

---

##  Technologies Used

| Technology | Purpose |
|-----------|---------|
| HTML | Page structure and form |
| CSS | Basic styling |
| JavaScript (AJAX) | Live status update |
| PHP | Backend logic |
| MySQL / SQL | Database storage |
| InfinityFree Hosting | Free domain + MySQL database |

---

## 📁 Project Files

### index.php
Handles:
- Form submission  
- Displaying all records  
- AJAX status updates  
- Database connection  

### Toggle.php
Handles:
- Receiving AJAX request  
- Flipping status (0 ↔ 1)  
- Returning updated status  

---

##  Database Structure

SQL to create the table:

CREATE TABLE persons (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    age INT,
    status TINYINT(1) DEFAULT 0
);

---

##  How It Works

1. User submits name and age  
   - The HTML form in `index.php` sends data using GET.  
   - PHP receives `name` and `age` and inserts them into the `persons` table with default `status = 0`.

2. Table loads all records  
   - `index.php` connects to the database and runs `SELECT * FROM persons`.  
   - All rows are displayed in an HTML table with columns: ID, Name, Age, Status, Action.

3. User clicks "Toggle"  
   - Each row has a button: `Toggle`.  
   - When clicked, JavaScript calls `toggleStatus(id)` which sends an AJAX request to `Toggle.php` with the record ID.

4. Toggle.php updates the database  
   - `Toggle.php` receives the ID via POST.  
   - It runs `UPDATE persons SET status = 1 - status WHERE ID = id`.  
   - Then it selects the new status and echoes it back as the response.

5. AJAX updates the table instantly  
   - The JavaScript callback receives the new status.  
   - It updates the `<td>` element for that row (e.g., `status{id}`) so the user sees the change immediately without reloading the page.

---

##  How to Run the Project (Step‑by‑Step)

### Step 1 — Download the project
- Download the files:
  - `index.php`
  - `Toggle.php`

### Step 2 — Upload to InfinityFree
- Log in to your InfinityFree account  
- Open the File Manager  
- Upload `index.php` and `Toggle.php` into the `htdocs` folder of your domain

### Step 3 — Create the database
- Go to the InfinityFree Control Panel  
- Open “MySQL Databases”  
- Create a new database  
- Open phpMyAdmin for that database  
- Run the SQL:

  - CREATE TABLE persons (
      ID INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(255),
      age INT,
      status TINYINT(1) DEFAULT 0
    );

### Step 4 — Update database credentials
- In both `index.php` and `Toggle.php`, set:

  - `$servername = "sql204.infinityfree.com";`  
  - `$username = "your_username";`  
  - `$password = "your_password";`  
  - `$dbname = "your_database_name";`

- Use the actual values from your InfinityFree MySQL settings.

### Step 5 — Open your website
- In your browser, go to your InfinityFree domain, for example:  
  - `https://yourdomain.infinityfreeapp.com/index.php`

### Step 6 — Test the app
- Enter a name and age in the form  
- Click “Submit”  
- Check that the new record appears in the table  
- Click “Toggle” next to a record  
- Confirm that the status changes between 0 and 1 instantly without page reload

---

##  Hosting

This project is hosted on:

- InfinityFree  
- Free domain and free MySQL database



