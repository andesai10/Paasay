<?php
// Ensure this file (conn.php) is in the same directory and has correct permissions.
require_once "conn.php"; 

// Check if the form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    
    // Check if the submit button was set (or simply check for POST data)
    // NOTE: If your contact form uses a <button type="submit"> without a name="submit" attribute,
    // you should change the line below to: if(isset($_POST['name'])){
    if(isset($_POST['submit']) || isset($_POST['name'])){
    
        $name = $_POST['name'];
        $email = $_POST['email']; 
        $message = $_POST['message'];

        // 1. Check for empty fields
        if($name !="" && $email !="" && $message !=""){
            
            // 2. Define the SQL query string
            // NOTE: The values here are NOT protected against SQL Injection!
            $sql = "INSERT INTO contact_submissions (name, email, message)
            VALUES ('$name', '$email', '$message')";
            
            // 3. Execute the query and check the result
            if(mysqli_query($conn, $sql)){
                // SUCCESS: Redirect back to index.html
                echo "<script>alert('Message Sent Successfully!');window.location.href = 'index.html';</script>";
            } else {
                // FAILED INSERT: Display the specific MySQL error instead of redirecting silently
                echo "<h2>Database Insertion Failed!</h2>";
                echo "<p>Please check your table structure.</p>";
                echo "MySQL Error: " . mysqli_error($conn);
                // DO NOT REDIRECT YET, so you can see the error.
            }

        } else { 
            // If the fields are empty
            echo "<script>alert('Fields cannot be empty!');window.location.href = 'index.html';</script>";
        }
        
        mysqli_close($conn);
    } else {
        // Fallback if accessed without a form submission
        header("location: index.html");
        exit;
    }

} else {
    // If accessed directly via URL, redirect
    header("location: index.html");
    exit;
}
?>