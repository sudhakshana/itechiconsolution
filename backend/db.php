<?php
$host = "localhost";        // Databse Server in Same machine
$user = "root";             // MYSQL database, localhost has default name 'root'
$password = "";
$database = "itechicon_db";   // Database Name 'itecicon_db'

<?php
$conn = new mysqli("localhost", "root", "", "itechicon");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>