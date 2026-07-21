# Simple PHP Web App 
Name & Age Database with Status Toggle

This project is a basic web application built using **PHP, HTML, JavaScript, CSS, and SQL**.  
It allows users to submit their name and age, store the data in a MySQL database, display all records, and toggle each record’s status (0 ↔ 1) using AJAX without refreshing the page.

The project is hosted on a free domain provided by **InfinityFree**.

---

## 🚀 Features

- Add new person (name + age)
- Store data in MySQL database
- Display all records in an HTML table
- Toggle status (0 ↔ 1) using AJAX
- Live update without page reload
- Hosted on InfinityFree

---

## 🛠️ Technologies Used

| Technology | Purpose |
|-----------|---------|
| **HTML** | Page structure and form |
| **CSS** | Basic styling |
| **JavaScript (AJAX)** | Live status update |
| **PHP** | Backend logic |
| **MySQL / SQL** | Database storage |
| **InfinityFree Hosting** | Free domain + MySQL database |

---

## 📁 Project Files

### **index.php**
Handles:
- Form submission  
- Displaying all records  
- AJAX status updates  
- Database connection  

### **Toggle.php**
Handles:
- Receiving AJAX request  
- Flipping status (0 ↔ 1)  
- Returning updated status  

---

## 🗄️ Database Structure

Run this SQL command in phpMyAdmin:

```sql
CREATE TABLE persons (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    age INT,
    status TINYINT(1) DEFAULT 0
);
