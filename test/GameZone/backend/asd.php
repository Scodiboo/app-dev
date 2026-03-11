<?php
include "db.php"; // make sure db.php is in the same folder or adjust path

if($conn){
    echo "Database connected successfully!";
} else {
    echo "Failed to connect!";
}
?>