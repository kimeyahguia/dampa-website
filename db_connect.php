<?php
$conn = new mysqli('localhost', 'u441738194_tadpte', '05qNw6I1!v', 'u441738194_tadpte');
if ($conn->connect_error)
  die('Database connection failed: ' . $conn->connect_error);



// Set charset to UTF-8
$conn->set_charset("utf8mb4");