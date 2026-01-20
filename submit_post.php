<?php
include 'db.php'; // Include database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize user inputs to prevent SQL injection
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Handle the event image upload
    $image_name = uniqid() . "_" . basename($_FILES["image"]["name"]); // Generate a unique name for the image
    $image_tmp = $_FILES["image"]["tmp_name"];
    $upload_dir_image = "uploads/" . $image_name;

    // Handle the college logo upload
    $logo_name = uniqid() . "_" . basename($_FILES["college_logo"]["name"]); // Generate a unique name for the logo
    $logo_tmp = $_FILES["college_logo"]["tmp_name"];
    $upload_dir_logo = "uploads/" . $logo_name;

    // Validate if both images are uploaded
    if (is_uploaded_file($image_tmp) && is_uploaded_file($logo_tmp)) {
        // Create 'uploads' directory if it doesn't exist
        if (!is_dir('uploads')) {
            mkdir('uploads', 0755, true); // Create uploads directory
        }

        // Move the uploaded files to the 'uploads' directory
        if (move_uploaded_file($image_tmp, $upload_dir_image) && move_uploaded_file($logo_tmp, $upload_dir_logo)) {
            // Insert data into the database
            $query = "INSERT INTO to_post (title, message, image, college_logo, created_at) VALUES ('$title', '$message', '$image_name', '$logo_name', NOW())";

            if (mysqli_query($conn, $query)) {
                // Redirect to index.php after successful insertion
                header("Location: index.php?success=1");
                exit; // Terminate the script after the redirect
            } else {
                // Handle database insert error
                echo "Error inserting data into database: " . mysqli_error($conn);
            }
        } else {
            // Handle file upload failure
            echo "Failed to upload images. Please try again.";
        }
    } else {
        // Handle case where files are not uploaded
        echo "No files uploaded or upload failed. Please try again.";
    }
}
?>