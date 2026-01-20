<?php 
include 'db.php'; // Include database connection

// Fetch posts
$result = mysqli_query($conn, "SELECT * FROM to_post ORDER BY created_at DESC");
if (!$result) {
    die('Database query failed: ' . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Recent Posts</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body{
            background-image: url('uploads/imagee(1).jpg');
            background-size:cover ;
            background-repeat: no-repeat;
        }
        .logo-img {
            width: 80%;
            height: 200px;
            object-fit: cover;
            border-radius: 4%; /* Circular appearance for logos */
            margin: 10px auto; /* Center the logo */
            display: block;
        }
        .posted-date
        {
           margin-top: 20px;
        }
        .card {
            height: auto;
            min-height: 350px; /* Adjust card height */
            transition: transform 0.2s;
            text-align: center; /* Center-align card content */
        }

        .card:hover {
            transform: scale(1.03);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .modal-img {
            width: 100%;
            height: auto;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <hr>
        <h2 style="color:white; font-family:Georgia;" class="text-center mb-4">Upcoming Events</h2>
        <hr>
        <div class="row">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($post = mysqli_fetch_assoc($result)): ?>
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                        <div class="card">
                            <!-- Display College Logo -->
                            <?php
                                $logo = !empty($post['college_logo']) ? 'uploads/' . htmlspecialchars($post['college_logo']) : 'default_logo.png';
                            ?>
                            <img src="<?php echo $logo; ?>" class="logo-img" alt="College Logo">

                            <div class="card-body">
                                <h5 class="card-title"><strong><?php echo htmlspecialchars($post['title']); ?></h5></strong>
                                <p class="card-text">
                                    <?php 
                                        $message = htmlspecialchars($post['message']);
                                        echo strlen($message) > 100 ? substr($message, 0, 100) . '...' : $message;
                                    ?>
                                </p>
                                <div class="d-flex justify-content-between">
                                    <!-- Register Button -->
                                    <a href="register.php?event_id=<?php echo $post['id']; ?>" class="btn btn-success" style="width: 100px;">Register</a>
                                    
                                    <!-- View More Button -->
                                    <button style="width: 150px;" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#viewMoreModal<?php echo $post['id']; ?>">View More</button>
                                </div>
                                <small class="posted-data">Posted on <?php echo date('F j, Y', strtotime($post['created_at'])); ?></small>
                            </div>
                        </div>
                    </div>

                    <!-- View More Modal -->
                    <div class="modal fade" id="viewMoreModal<?php echo $post['id']; ?>" tabindex="-1" aria-labelledby="viewMoreModalLabel<?php echo $post['id']; ?>" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="viewMoreModalLabel<?php echo $post['id']; ?>"><?php echo htmlspecialchars($post['title']); ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <?php
                                        $image = !empty($post['image']) ? 'uploads/' . htmlspecialchars($post['image']) : 'default_image.jpg';
                                    ?>
                                    <img src="<?php echo $image; ?>" class="modal-img" alt="Event Image">
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center">No posts found.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Include Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>