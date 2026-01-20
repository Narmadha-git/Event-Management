<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Past Event Posts</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body{
            background-image: url('uploads/imagee(1).jpg');
           background-size: cover;
           background-repeat: no-repeat;
        }
        .card {
            height: 100%;
            min-height: 500px;
            transition: transform 0.2s;
            display: flex;
            flex-direction: column;
        }

        .card:hover {
            transform: scale(1.03);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .card-img-container {
            padding: 15px;
            text-align: center;
        }

        .card-img-top {
            width: 80%; /* Image is 75% of the card width */
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .card-body {
            flex: 1;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .card-text {
            font-size: 1rem;
            margin-bottom: 15px;
        }

        .text-muted {
            font-size: 0.9rem;
        }

        .row > .col-lg-3 {
            display: flex;
        }

        .card {
            flex: 1;
        }

        .view-more-btn {
            
            text-align: center;
        }

        /* Modal settings */
        .modal-dialog {
            max-width: 50%; /* Make modal take up 75% of the screen */
        }

        .modal-body img {
            width: 100%; /* Make image take up full width of the modal */
            height: auto;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <hr>
        <h1 style="color:white; font-family:Georgia;"  class="text-center mb-4">Past Events</h1>
        <hr>
        <div class="row">
            <!-- 📝 COPY & PASTE THIS BLOCK FOR EACH EVENT -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card">
                    <div class="card-img-container">
                        <img src="uploads/quiz1.png" class="card-img-top" alt="Event 1 Image">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Quiz competition</h5>
                        <p class="card-text">
                            Join the ultimate quiz competition and test your knowledge across diverse topics! 
                        </p>
                        <div class="view-more-btn">
                            <!-- Button triggers modal -->
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#viewMoreModal1">View More</button>
                        </div>
    
                        <small class="text-muted">Posted on Jan 10, 2022</small>
                    </div>

                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card">
                    <div class="card-img-container">
                        <img src="uploads/LOGO.jpeg" class="card-img-top" alt="Event 2 Image">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">KEC hackathon</h5>
                        <p class="card-text">
                            Showcase your creativity and innovation in this hackathon—build, collaborate, and win exciting prizes!  
                        </p>
                        <div class="view-more-btn">
                            <!-- Button triggers modal -->
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#viewMoreModal2">View More</button>
                        </div>                       </p>
                        <small class="text-muted">Posted on March 05, 2025</small>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card">
                    <div class="card-img-container">
                        <img src="uploads/sns.png" class="card-img-top" alt="Event 3 Image">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Solvent Hack</h5>
                        <p class="card-text">
                            Solve real-world EEE challenges in Solvent Hack, showcasing innovation and technical process!                 </p>
                        <div class="view-more-btn">
                            <!-- Button triggers modal -->
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#viewMoreModal3">View More</button>
                        </div>
        
                        <small class="text-muted">Posted on March 08, 2025</small>
                    </div>
        
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card">
                    <div class="card-img-container">
                        <img src="uploads/rathinum.jpeg" class="card-img-top" alt="Event 4 Image">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Mathematical Workshop</h5>
                        <p class="card-text">
                            Enhance your math skills with hands-on problem-solving and real-world applications in this engaging workshop.                        </p>
                        <div class="view-more-btn">
                            <!-- Button triggers modal -->
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#viewMoreModal4">View More</button>
                        </div>
    
                        <small class="text-muted">Posted on March 15, 2025</small>
                    </div>

                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card">
                    <div class="card-img-container">
                        <img src="uploads/LOGO.jpeg" class="card-img-top" alt="Event 4 Image">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">FIESTA 2K25</h5>
                        <p class="card-text">
                            Explore innovative mathematical concepts and collaborative problem-solving at Math Symposium.                        <div class="view-more-btn">
                            <!-- Button triggers modal -->
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#viewMoreModal5">View More</button>
                        </div>
    
                        <small class="text-muted">Posted on March 9, 2025</small>
                    </div>

                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card">
                    <div class="card-img-container">
                        <img src="uploads/sairam.jpg" class="card-img-top" alt="Event 4 Image">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">HACKTRONIX 1.0</h5>
                        <p class="card-text">
                            Showcase your creativity and innovation in this hackathon—build, collaborate, and win exciting prizes! 
                            </p>
                            <div>
                                <center>
                            <!-- Button triggers modal -->
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#viewMoreModal6">View More</button>
                        </div>
                    </center>
    
                        <small class="text-muted">Posted on March 29, 2025</small>
                    </div>

                </div>
            </div>
            
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card">
                    <div class="card-img-container">
                        <img src="uploads/kpr.png" class="card-img-top" alt="Event 1 Image">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">HACKXELERATE' 25</h5>
                        <p class="card-text">
                            Showcase your creativity and innovation in this hackathon—build, collaborate, and win exciting prizes! 
                        </p>
                        <div class="view-more-btn">
                            <!-- Button triggers modal -->
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#viewMoreModal7">View More</button>
                        </div>
    
                        <small class="text-muted">Posted on Jan 10, 2022</small>
                    </div>

                </div>
            </div>
           <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card">
                    <div class="card-img-container">
                        <img src="uploads/psg.jpeg" class="card-img-top" alt="Event 1 Image">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">KRIYA 25</h5>
                        <p class="card-text">
                            Various events like workshops and paper presentations at one place!
                        </p>
                        <div class="view-more-btn">
                            <!-- Button triggers modal -->
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#viewMoreModal8">View More</button>
                        </div>
    
                        <small class="text-muted">Posted on Jan 10, 2025</small>
                    </div>

                </div>
            </div>

            <!-- ➕ Add more events below following the same structure -->
        </div>
    </div>


    <!-- Modal 1 for Event 1 -->
    <div class="modal fade" id="viewMoreModal1" tabindex="-1" aria-labelledby="viewMoreModalLabel1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewMoreModalLabel1">Quiz competition</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img src="uploads/quiz 1.jpeg" class="img-fluid" alt="Event 1 Larger Image">

                </div>
            </div>
        </div>
    </div>


    <!-- Modal 2 for Event 2 -->
    <div class="modal fade" id="viewMoreModal2" tabindex="-1" aria-labelledby="viewMoreModalLabel2" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewMoreModalLabel2">KEC Hackathon</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img src="uploads/kec hackathon.jpg" class="img-fluid" alt="Event 2 Larger Image">
                
                </div>
            </div>
        </div>
        </div>
            <!-- Modal 3 for Event 2 -->
    <div class="modal fade" id="viewMoreModal3" tabindex="-1" aria-labelledby="viewMoreModalLabel3" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewMoreModalLabel3">Quiz competition</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img src="uploads/solvent_hack.jpg" class="img-fluid" alt="Event 3 Larger Image">

                </div>
            </div>
        </div>
    </div>
        <!-- Modal 4 for Event 4 -->
        <div class="modal fade" id="viewMoreModal4" tabindex="-1" aria-labelledby="viewMoreModalLabel4" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="viewMoreModalLabel4">Quiz competition</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <img src="uploads/mathwork.jpg" class="img-fluid" alt="Event 1 Larger Image">
    
                    </div>
                </div>
            </div>
        </div>
                <!-- Modal 5 for Event 5-->
                <div class="modal fade" id="viewMoreModal5" tabindex="-1" aria-labelledby="viewMoreModalLabel5" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="viewMoreModalLabel5">Quiz competition</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <img src="uploads/mathquiz.jpg" class="img-fluid" alt="Event 1 Larger Image">
            
                            </div>
                        </div>
                    </div>
                </div>
                                <!-- Modal 6 for Event 6-->
                                <div class="modal fade" id="viewMoreModal6" tabindex="-1" aria-labelledby="viewMoreModalLabel6" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="viewMoreModalLabel6">24-hour HACKATHON</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <img src="uploads/hack.jpg" class="img-fluid" alt="Event 6 Larger Image">
                            
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                  <!-- Modal 6 for Event 6-->
                                 <div class="modal fade" id="viewMoreModal7" tabindex="-1" aria-labelledby="viewMoreModalLabel7" aria-hidden="true">
                                   <div class="modal-dialog modal-dialog-centered">
                                      <div class="modal-content">
                                      <div class="modal-header">
                                <h5 class="modal-title" id="viewMoreModalLabel7">24-hour HACKATHON</h5>
                                   <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                           </div>
                                   <div class="modal-body">
                                     <img src="uploads/hackxelerate.jpg" class="img-fluid" alt="Event 6 Larger Image">
                         
                                           </div>
                              </div>
                              </div>
                     </div>
                                                       <!-- Modal 8 for Event 6-->
                                                       <div class="modal fade" id="viewMoreModal8" tabindex="-1" aria-labelledby="viewMoreModalLabel8" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered">
                                                           <div class="modal-content">
                                                           <div class="modal-header">
                                                     <h5 class="modal-title" id="viewMoreModalLabel8">TECHNO TALENTS</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                        <div class="modal-body">
                                                          <img src="uploads/paper.jpg" class="img-fluid" alt="Event 6 Larger Image">
                                              
                                                                </div>
                                                   </div>
                                                   </div>
                                          </div>
                     

    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
