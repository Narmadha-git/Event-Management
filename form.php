<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create a Post</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-image: url('uploads/imagee(1).jpg');
            background-size: cover;
            background-repeat: no-repeat;
            height: auto;
        }
        .form-box {
            margin: 100px auto; /* Center horizontally while keeping spacing */
            background-color: #f8f9fa; /* Light background color */
            padding: 20px;
            width: 50%;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            display: flex; /* Ensures structured layout */
            flex-direction: column;
            justify-content: center;
        }
        label {
            text-align: left; /* Align labels to the left */
            font-weight: bold; /* Optional, for better readability */
        }
        .form-control {
            margin-bottom: 15px; /* Add spacing between inputs */
        }
        button {
            width: 100%; /* Button spans the width of the container */
        }
        .arrow-button {
            display: flex; /* Use flexbox for alignment */
            justify-content: center; /* Center the arrow */
            align-items: center; /* Center the arrow */
            width: 50px; /* Width of the circular background */
            height: 50px; /* Height of the circular background */
            border-radius: 50%; /* Make it circular */
            background-color: white; /* Background color of the circle */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2); /* Shadow effect for the circle */
            transition: background 0.3s, transform 0.2s; /* Transition effects */
            text-decoration: none; /* No underline */
           
       
            position: fixed;
            bottom: 10px;
            left: 20px;

        }

        .arrow-button:hover {
            background-color: #e0e0e0; /* Change background on hover */
            transform: translateY(-2px); /* Slight lift effect */
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2 class="text-center">Post an Event</h2>
        <form action="submit_post.php" method="POST" enctype="multipart/form-data">
            <label>Event Title:</label>
            <input type="text" name="title" class="form-control" placeholder="Event Title" required>
            
            <label>College Logo:</label>
            <input type="file" name="college_logo" class="form-control" required>
            
            <label>Description:</label>
            <textarea name="message" class="form-control" placeholder="Event Message" required></textarea>
            
            <label>Event Image:</label>
            <input type="file" name="image" class="form-control" required>
            
            <button type="submit" class="btn btn-success">Post</button>
        </form>
    </div>
    <a href="org.php" class="arrow-button"> <!-- Change 'previous-page.html' to your desired link -->
                <span class="arrow">←</span>
            </a>
</body>
</html>