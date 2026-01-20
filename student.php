<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Content and CSS Slider</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        .header {
            background-image: url('uploads/imga.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            transform: perspective(500px) rotateX(20deg);
            box-shadow: 10px 10px 20px rgba(0, 0, 0, 0.5);
            height: 30vh;
            padding: 50px;
            text-align: center;
        }
        body {
            background-color: rgba(19, 170, 204, 0.1);
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .gallery {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 20px;
        }
        .gallery img {
            margin: 10px;
            border-radius: 8px;
            width: 300px;
            height: auto;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            opacity: 0;
            transform: translateY(20px);
            animation: fadeIn 1s forwards;
        }
        .gallery img:nth-child(1) { animation-delay: 0.2s; }
        .gallery img:nth-child(2) { animation-delay: 0.4s; }
        .gallery img:nth-child(3) { animation-delay: 0.6s; }
        .gallery img:nth-child(4) { animation-delay: 0.8s; }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        nav ul li {
            display: inline;
            margin: 0 15px;
        }
        nav ul li a {
            color: rgba(139, 222, 149, 0.1);
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s, transform 0.3s;
        }
        main {
            padding: 20px;
        }
        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }
        .card {
            background: #ffffff;
            padding: 20px;
            border-radius: 7px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
            height: 600px;
        }
        .card:hover {
            transform: translateY(-7px);
        }
        footer {
            background-color: #00093E;
            color: white; 
            text-align: center;
            padding: 20px 0;
            font-family: Arial, sans-serif;
        }
        footer .social-icons {
            margin: 15px 0;
        }
        footer .social-icons a {
            margin: 0 10px; 
            display: inline-block;
            transition: transform 0.3s ease;
        }
        footer .social-icons img {
            width: 40px;
            height: 40px;
        }
        footer .social-icons a:hover {
            transform: scale(1.2); 
        }
        footer p {
            margin: 0;
            font-size: 14px;
        }
        .scroll-to-top {
            position: fixed;
            bottom: 20px; 
            right: 20px; 
            background-color: #070707; 
            color: white; 
            border: none;
            border-radius: 50%; 
            text-align: center;
            width: 50px; 
             height: 50px; 
            font-size: 24px; 
            line-height: 50px; 
            text-decoration: none; 
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2); 
            cursor: pointer; 
        }
        .scroll-to-top:hover {
            background-color: #555; 
        }
        img:hover {
            transform: scale(1.2); 
        }
        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            background-color: rgb(10, 10, 10);
        }
        .slider {
            position: relative;
            width: 100%;
            max-width: 750px;
            margin: auto;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
        nav {
            padding: 10px; 
            color: white; 
            background-color: rgb(187, 214, 242);
            align-items: center; 
        }
        .nav-container {
            display: flex; 
            align-items: center; 
        }
        #search-bar {
            margin-left: 20px; 
            padding: 5px; 
            border: none; 
            border-radius: 5px; 
        }
        #search-button {
            margin-left: 10px;
            padding: 5px 10px; 
            background-color: white; 
            color: #007bff;
            border: none; 
            border-radius: 5px; 
            cursor: pointer;
        }
        #results-container {
            display: flex; 
            flex-wrap: wrap; 
            margin-top: 20px; 
        }
        .result-box {
            border: 1px solid #ccc; 
            border-radius: 5px; 
            padding: 10px; 
            margin: 10px; 
            width: calc(30% - 20px); 
        }
        .slides {
            display: flex;
            transition: transform 0.5s ease;
        }
        .slide {
            min-width: 100%;
            box-sizing: border-box;
        }
        .slide img {
            width: 100%;
            border-radius: 10px;
            display: block;
        }
        button.prev, button.next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            border-radius: 50%;
        }
        button.prev {
            left: 10px;
        }
        button.next {
            right: 10px;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px 0;
            text-align: center;
            width: 100%;
            margin-top: auto;
            bottom: 0;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
            position: fixed;
        }
        .footer p {
            margin: 0; 
        }
        .footer .list-inline {
            padding: 0; 
            list-style: none; 
        }
        .footer .list-inline-item {
            display: inline; 
            margin: 0 10px; 
        }
        .footer a {
            text-decoration: none; 
            color: #007bff; 
        }
        .footer a:hover {
            text-decoration: underline; 
        }
        header #search-bar {
            margin-top: 10px;
        }
        header #search-bar input {
            padding: 10px;
            border: 2px solid #141213;
            border-radius: 5px;
            width: 250px;
        }
        header #search-bar button {
            padding: 10px 20px;
            border: none;
            background-color: white;
            color: #40dcde;
            border-radius: 5px;
            cursor: pointer;
        }
        header #search-bar button:hover {
            background-color: #f0f0f0;
        }
        header #search-bar .fa-search {
            margin-left: -25px;
            cursor: pointer;
            color: #0f0407;
        }
        main {
            padding: 20px;
            text-align: center;
        }
        .hackathon-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        .hackathon-box {
            border: 1px solid #4CAF50;
            border-radius: 10px;
            padding: 20px;
            width: 300px;
            background-color: white;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .hackathon-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        .hackathon-box h5 {
            margin: 0;
            color: #0b0a0a;
        }
        .hackathon-box p {
            margin: 5px 0;
        }
        .hackathon-box img {
            width: 100%; 
            border-radius: 5px;
        }
        .custom-container {
            width: 95%;
            margin: 0 auto;
            padding-top: 20px;
            padding-bottom: 20px;
        }
        .post-events-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: #1a3267; 
            color: white;
            padding: 16px 28px;
            font-size: 16px;
            font-weight: 500;
            border-radius: 50px;
            text-decoration: none;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
            display: inline-block;
            letter-spacing: 0.5px;
        }
        .post-events-btn:hover {
            background-color: #dee0e7;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            transform: translateY(-2px);
        }
        .post-events-btn:active {
            transform: translateY(0);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        .nav-button {
            border-radius: 5px; 
            padding: 10px 15px; 
            margin-top: 20px;
            background-color: #014289; 
            color: white; 
            text-decoration: none; 
            transition: background-color 0.3s; 
            font-size: 14px; 
        }
        .nav-button:hover {
            background-color: #4576a6;
            color: white; 
        }
        .navbar-nav .nav-link {
            font-size: 14px; 
            margin-top: 7px;
            margin-bottom: 2px; 
        }
        .row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-start;
        }
        .col {
            box-sizing: border-box;
        }
        .left-col {
            width: 38%;
            margin-left: 80px;
        }
        .right-col {
            width: 48%;
        }
        .nav-link {
            font-size: 16px;
            font-family: Verdana;
            color: rgb(28, 26, 26);
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg" style="background-color:rgb(227, 236, 247);">
        <img src="uploads/head.png" style="width:100px; height:70px; margin-left:50px;">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item active">
                    <a class="nav-link" href="student.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="past events.php">Past Events</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Upcoming events/Posts</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="aboutus.php">About us</a>
                </li>
            </ul>
            <header>
                <div id="search-bar">
                    <input type="text" placeholder="Search for Events" id="search-input">
                    <i class="fa fa-search" onclick="search()"></i>
                </div>
            </header>
        </div>
    </nav>
    <div class="header">
        <h1 style="color:white;font-family:Lucida Sans Unicode;font-size:50px">EVENTSPHERE</h1>
        <p style="text-align:center;color:white;font-family:Times New Roman;font-size:30px"><q>Collaborate Create Conquer</q></p>
    </div>
    <main>
        <div class="hackathon-container" id="results"></div>
    </main>
    <div class="gallery">
        <img src="uploads/imgb (1).jpg" alt="Image 1">
        <img src="uploads/imgc.jpg" alt="Image 2">
        <img src="uploads/imgd.jpg" alt="Image 3">
        <img src="uploads/imge.jpg" alt="Image 4">
    </div>
    <div class="custom-container">
        <div class="row">
            <div class="col left-col">
                <br>
                <h2>Welcome to EventSphere!</h2>
                <p style="font-size:20px;">Get ready to immerse yourself in an exciting event where creativity meets innovation.</p>
                <p style="font-size:20px;">🌟 Join workshops led by industry experts<br>💡 Network with inspiring professionals<br>🏆 Compete for exciting prizes and showcase your talents</p>
                <p style="font-size:20px;">Register now and be a part of an unforgettable experience that connects ideas, people, and opportunities!</p>
            </div>
            <div class="col right-col">
                <div class="slider">
                    <div class="slides">
                        <div class="slide">
                            <img src="slide 4.jpg" alt="Slide 4">
                        </div>
                        <div class="slide active">
                            <img src="slide1.jpeg" alt="Slide 1">
                        </div>
                        <div class="slide">
                            <img src="slide2.jpeg" alt="Slide 2">
                        </div>
                        <div class="slide">
                            <img src="slide3.png" alt="Slide 3">
                        </div>
                        <div class="slide">
                            <img src="slide5.jpeg" alt="Slide 5">
                        </div>
                        <div class="slide">
                            <img src="slide6.jpeg" alt="Slide 6">
                        </div>
                    </div>
                    <button class="prev" onclick="changeSlide(-1)">&#10094;</button>
                    <button class="next" onclick="changeSlide(1)">&#10095;</button>
                </div>
            </div>
        </div>
    </div>
    <main>
        <div class="card-container">
            <section id="quiz" class="card">
                <center>
                    <img src="uploads/image.png" alt="quiz" width="250px" height="200px">
                </center>
                <p style="font-family:Georgia;font-size:19px; text-align: left;">
                    <br>
                    <b>Purpose:</b><br>
                    1. Assess knowledge or skills in a fun and engaging way.<br>
                    2. Encourage participation and critical thinking.<br>
                    <br>
                    <b>Formats:</b><br>
                    1. Multiple-choice questions.<br>
                    3. Fill in the blanks.<br>
                    4. Open-ended questions. <br>
                </p>
            </section>

            <section id="workshop" class="card">
                <center>
                    <img src="uploads/img2.jpg" alt="workshop" width="250px" height="200px">
                </center>
                <p style="font-family:Georgia;font-size:19px; text-align: left;">
                    <br>
                    <b>Purpose:</b><br>
                    1. Offer hands-on learning experiences.<br>
                    2. Encourage active participation and practical application.<br>
                    <br>
                    <b>Structure:</b><br>
                    1. Usually short-term, ranging from a few hours to a few days.<br>
                    2. Consists of a mix of presentations, activities, group discussions, and Q&A.<br>
                </p>
            </section>

            <section id="Hackathon" class="card">
                <center>
                <img src="uploads/img3.jpg" alt="hackathon" width="250px" height="200px">
                </center>
                <p style="font-family:Georgia;font-size:18px; text-align: left;">
                    <br>
                    <b>Structure:</b><br>
                    1. Participants form teams to work on a project.<br>
                    2. Hackathons usually include a kickoff event, mentoring sessions, development time.<br>
                    <br>
                    <b>Types:</b><br>
                    1. Hackathon<br>
                    2. Chemathon<br>
                    3. Ideathon<br>
                    4. Gameathon<br>
                </p>
            </section>

            <section id="Paper presentation" class="card">
                <center>
                    <img src="uploads/ppt.jpg" alt="papers" width="250px" height="190px">
                </center>
                <p style="font-family:Georgia;font-size:18px; text-align: left;">
                    <br>
                    <b>Skills Involved:</b><br>
                    1. Requires effective communication and storytelling to engage the audience.<br>
                    2. Organization of ideas is crucial for delivering a coherent presentation.<br>
                    <br>
                    <b>Varieties of papers:</b><br>
                    1. Research paper<br>
                    2. Case study paper<br>
                    3. Review paper<br>
                    4. Technical paper<br>
                </p>
            </section>
        </div>
    </main>
    <center>
        <video autoplay muted loop width="700" height="480" controls>
            <source src="uploads/VID.mp4" type="video/mp4">
        </video>
    </center>
    <a href="#" class="scroll-to-top">⮙</a>
    
    <footer style="color: white; padding: 20px; text-align: center;">
        <p>Follow us on:</p>
        <div class="social-icons">
            <a href="https://www.linkedin.com" target="_blank">
                <img src="uploads/img9.png" alt="LinkedIn">
            </a>
            <a href="https://leetcode.com" target="_blank">
                <img src="uploads/img7.png" alt="LeetCode">
            </a>
            <a href="https://github.com" target="_blank">
                <img src="uploads/img8.png" alt="GitHub">
            </a>
        </div>
        <p>&copy; 2025 Eventsphere</p>
    </footer>
    <div id="results-container"></div>

    <script>
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');

        function showSlide(index) {
            if (index >= slides.length) {
                currentSlide = 0;
            } else if (index < 0) {
                currentSlide = slides.length - 1;
            } else {
                currentSlide = index;
            }

            const slidesContainer = document.querySelector('.slides');
            slidesContainer.style.transform = `translateX(-${currentSlide * 100}%)`;
        }

        function changeSlide(direction) {
            showSlide(currentSlide + direction);
        }

        showSlide(currentSlide);

        function search() {
            const query = document.getElementById('search-input').value.toLowerCase();
            const results = document.getElementById('results');
            results.innerHTML = '';

            const hackathons = [
                {
                    name: 'HACKTRONIX 1.0',
                    date: 'March 29, 2025',
                    college: 'Showcase your creativity and innovation in this hackathon—build, collaborate, and win exciting prizes!',
                    image: 'uploads/sairam.jpg',
                    collegeLogo: 'uploads/mit_logo.png'
                },
                {
                    name: 'KEC Hackathon',
                    date: 'March 5, 2025',
                    college: 'A hackathon focused on artificial intelligence and machine learning.',
                    image: 'uploads/LOGO.jpeg',
                    collegeLogo: 'uploads/mit_logo.png'
                },
                {
                    name: 'Solvent Hack',
                    date: 'March 8 , 2025',
                    college: 'A hackathon focused on artificial intelligence and machine learning.',
                    image: 'uploads/sns1.png',
                    collegeLogo: 'uploads/mit_logo.png'
                },
                {
                    name: 'HACKXELERATE 25',
                    date: 'Jan 10, 2025',
                    college: 'A hackathon focused on cybersecurity challenges.,',
                    image: 'uploads/kpr.png',
                    collegeLogo: 'uploads/cmu_logo.png'
                },

            ];

            const filteredHackathons = hackathons.filter(hackathon =>
                hackathon.name.toLowerCase().includes(query) ||
                hackathon.college.toLowerCase().includes(query)
            );

            if (filteredHackathons.length === 0) {
                results.innerHTML = '<p>No hackathons found. Try a different search!</p>';
            } else {
                filteredHackathons.forEach(hackathon => {
                    const box = document.createElement('div');
                    box.className = 'hackathon-box';
                    box.innerHTML = `
                        <img src="${hackathon.image}" alt="${hackathon.name}" style="width:70%; border-radius: 10px;">
                        <br>
                        <h5>${hackathon.name}</h5>
                        <p> ${hackathon.college}</p>
                        <br>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#viewMoreModal8">View More</button>
                        <p class="text-muted">Posted on: ${hackathon.date}</p>

                         <div class="modal fade" id="viewMoreModal8" tabindex="-1" aria-labelledby="viewMoreModalLabel8" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered">
                                                           <div class="modal-content">
                                                           <div class="modal-header">
                                                     <h5 class="modal-title" id="viewMoreModalLabel8">TECHNO TALENTS</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                    <div class="modal-body">
                <img src="${hackathon.image}" alt="${hackathon.name}">
                <p>${hackathon.description}</p>
            </div>
                                                   </div>
                                                   </div>
                                          </div>
                     

 `;



                    results.appendChild(box);
                });
            }
        }

        document.getElementById('search-input').addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                search();
            }
        });
    </script>
</body>
</html>


           
