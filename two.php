<?php
// Step 1: Database connection
$servername = "localhost";
$username = "root";   // XAMPP ya WAMP main default hota hai
$password = "";       // default empty hoti hai
$dbname = "test_db";  // apna database name yahan likho

<?php
// Step 1: Database connection
$servername = "localhost";
$username = "root";   // XAMPP ya WAMP main default hota hai
$password = "";       // default empty hoti hai
$dbname = "test_db";  // apna database name yahan likho


// Step 2: Table create query
$sql = "CREATE TABLE users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(50) NOT NULL,
    email VARCHAR(100),
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

// Step 3: Query run karo
if ($conn->query($sql) === TRUE) {
  echo "Table 'users' created successfully!";
} else {
  echo "Error creating table: " . $conn->error;
}

// Step 4: Connection close karo
$conn->close();
?>

// Connection check karo
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Step 2: Table create query
$sql = "CREATE TABLE users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(50) NOT NULL,
    email VARCHAR(100),
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

// Step 3: Query run karo
if ($conn->query($sql) === TRUE) {
  echo "Table 'users' created successfully!";
} else {
  echo "Error creating table: " . $conn->error;
}

// Step 4: Connection close karo
$conn->close();
?>
