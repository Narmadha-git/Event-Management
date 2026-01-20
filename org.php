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
  background-image:url('uploads/imga.jpg');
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
      background-color:rgba(19, 170, 204, 0.1);
      margin: 0;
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
    margin:0;
}

nav ul li {
    display: inline;
    margin: 0 15px;
}

nav ul li a {
    color:rgba(139, 222, 149, 0.1);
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
    height:600px;
}

.card:hover {
    transform: translateY(-7px);
}

footer {
    background-color:#00093E;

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
  bottom: 20px; /* Position at the bottom */
  right: 20px; /* Position on the right */
  background-color: #070707; /* Dark background */
  color: white; /* White arrow */
  border: none;
  border-radius: 50%; /* Rounded button */
  text-align: center;
  width: 50px; /* Button size */
  height: 50px; /* Button size */
  font-size: 24px; /* Arrow size */
  line-height: 50px; /* Center the arrow vertically */
  text-decoration: none; /* Remove underline */
  box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2); /* Subtle shadow */
  cursor: pointer; /* Hand cursor on hover */
}

.scroll-to-top:hover {
  background-color: #555; /* Slightly lighter background on hover */
}
img:hover{
    transform: scale(1.2); /* Slight zoom in effect */
}



.navbar {
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    background-color:rgb(10, 10, 10);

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
    padding: 10px; /* Padding for nav */
    color: white; /* Text color */
    background-color:rgb(187, 214, 242);
    align-items: center; /* Center items vertically */

}

.nav-container {
    display: flex; /* Flexbox for alignment */
    align-items: center; /* Center items vertically */
}

#search-bar {
    margin-left: 20px; /* Space between title and search bar */
    padding: 5px; /* Padding for input */
    border: none; /* Remove border */
    border-radius: 5px; /* Rounded corners */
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
    display: flex; /* Flexbox for results */
    flex-wrap: wrap; /* Wrap results to new line */
    margin-top: 20px; /* Space above results */
}

.result-box {
    border: 1px solid #ccc; /* Border for result box */
    border-radius: 5px; /* Rounded corners */
    padding: 10px; /* Padding inside box */
    margin: 10px; /* Space between boxes */
    width: calc(30% - 20px); /* Responsive width */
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
    bottom:0;
    box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
    position: fixed;
}


    .footer p {
        margin: 0; /* Remove default margin */
    }

    .footer .list-inline {
        padding: 0; /* Remove padding */
        list-style: none; /* Remove bullet points */
    }

    .footer .list-inline-item {
        display: inline; /* Display items inline */
        margin: 0 10px; /* Space between items */
    }

    .footer a {
        text-decoration: none; /* Remove underline from links */
        color: #007bff; /* Bootstrap primary color */
    }

    .footer a:hover {
        text-decoration: underline; /* Underline on hover */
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
            width: 100%; /* Responsive image */
            border-radius: 5px;
        }
        .custom-container {
    width: 95%;
    margin: 0 auto;
    padding-top: 20px;
    padding-bottom: 20px;
}
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .post-events-btn {
      position: fixed;
      bottom: 30px;
      right: 30px;
      background-color: #1a3267; /* professional blue */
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
            border-radius: 5px; /* Curved edges */
            padding: 10px 15px; /* Reduced padding for smaller buttons */
            margin-top: 20px;
            background-color: #014289; /* Bootstrap primary color */
            color: white; /* Text color */
            text-decoration: none; /* Remove underline */
            transition: background-color 0.3s; /* Smooth transition */
            font-size: 14px; /* Smaller font size */
        }
        .nav-button:hover {
            background-color: #4576a6;
            color :white; /* Darker shade on hover */
        }
        .navbar-nav .nav-link {
            font-size: 14px; /* Smaller font size for normal links */
            margin-top: 7px;
            margin-bottom: 2px; /* Reduced margin for better alignment */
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
.nav-link
{
    font-size: 16px;
    font-family:Verdana;
    color: rgb(28, 26, 26);
}

</style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg " style="background-color:rgb(227, 236, 247);">
    <img src="uploads/head.png"  style="width:100px; height:70px; margin-left:50px;">
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
    </button>
        </div>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">

                <li class="nav-item active">
                    <a class="nav-link" href="org.php">Home</a>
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
                <li class="nav-item">
                    <a class="nav-button" href="organizers.php">Manage Registrations</a>
                </li>
                <li class="nav-item">
                    <a class="nav-button" href="form.php">Post an Event</a>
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
                <p style ="font-size:20px;">Register now and be a part of an unforgettable experience that connects ideas, people, and opportunities!</p>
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
                <img src="uploads/image.png" alt="quiz" width="250px" height="200px" >
                </center>
                <p style="font-family:Georgia;font-size:19px ; text-align: left;">
<br>
                  <b>Purpose:</b><br>
                  
                  1. Assess knowledge or skills in a fun and engaging way.<br>

               2. Encourage participation and critical thinking.<br>

              
                  <br>
                 <b> Formats:</b><br>
                  
                 1. Multiple-choice questions.<br>
                  
                 
                  
                 3. Fill in the blanks.<br>
                  
                 4. Open-ended questions. <br></p>

            </section>

            <section id="workshop" class="card">
                <center>
                                  <img src="uploads/img2.jpg" alt="workshop" width="250px" height="200px">
                                  </center>
                <p style="font-family:Georgia;font-size:19px ; text-align: left;">
                    <br>
                    <b>Purpose:</b><br>

                   1. Offer hands-on learning experiences.<br>

                  2.  Encourage active participation and practical application.
                    
                    <br><br>
                  
                  <b>Structure:</b><br>
                  
                 1. Usually short-term, ranging from a few hours to a few days.<br>
                  
                 2. Consists of a mix of presentations, activities, group discussions, and Q&A.<br>
                  
                  </p>    
            </section>

            <section id="Hackathon" class="card">
                <center>
                <img src="uploads/img3.jpg" alt="hackathon" width=" 250px" height="200px">
                </center>
             <p style="font-family:Georgia;font-size:18px; text-align: left;">
                <br>
                <b>Structure:</b><br>1. Participants form teams to work on a project.<br>
              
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
                <p style="font-family:Georgia;font-size:18px ; text-align: left;">
                    <br><b>Skills Involved:</b><br>

                 1. Requires effective communication and storytelling to engage the audience.<br>
                  
                 2. Organization of ideas is crucial for delivering a coherent presentation.<br>
                  
                 <br>

                 <b>Varieties of papers:</b><br>
                 1. Research paper<br>
                 2. Case study paper<br>
                 3. Review paper<br>
                 4. Technical paper<br></p>

                </p>

            </section>
        </div>
    </main>
    <center>
        <video autoplay muted loop width="700" height="480" controls>
          <source src="uploads/VID.mp4" type="video/mp4"></center></video>
          <a href="#" class="scroll-to-top">⮙</a>
          
          <footer style=" color: white; padding: 20px; text-align: center;">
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

    <!-- Main Content Area -->



    <script >
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');

function showSlide(index) {
    // Ensure the index wraps around
    if (index >= slides.length) {
        currentSlide = 0;
    } else if (index < 0) {
        currentSlide = slides.length - 1;
    } else {
        currentSlide = index;
    }

    // Move the slides container to show the current slide
    const slidesContainer = document.querySelector('.slides');
    slidesContainer.style.transform = `translateX(-${currentSlide * 100}%)`;
}

// Function to change slides
function changeSlide(direction) {
    showSlide(currentSlide + direction);
}

// Show the first slide initially
showSlide(currentSlide);


        function search() {
            const query = document.getElementById('search-input').value.toLowerCase();
            const results = document.getElementById('results');
            results.innerHTML = '';

            // Sample data for hackathons
            const hackathons = [
                {
                    name: 'HACKRONIX 1.0',
                    date: 'March 15, 2023',
                    college: 'Showcase your creativity and innovation in this hackathon—build, collaborate, and win exciting prizes!',
                    image: 'uploads/quiz1.png',
                    description: 'Join us for an exciting hackathon where you can showcase your skills and creativity.',
                    collegeLogo: 'uploads/mit_logo.png' // Example logo
                },
                {
                    name: 'AI Hackathon',
                    date: 'April 20, 2023',
                    college: 'MIT',
                    image: 'uploads/ai_hackathon.png',
                    description: 'A hackathon focused on artificial intelligence and machine learning.',
                    collegeLogo: 'uploads/mit_logo.png'
                },
                {
                    name: 'CodeFest Hackathon',
                    date: 'May 10, 2023',
                    college: 'Harvard University',
                    image: 'uploads/codefest.png',
                    description: 'A festival of coding with exciting challenges and prizes.',
                    collegeLogo: 'uploads/harvard_logo.png'
                },
                {
                    name: 'CyberHack Hackathon',
                    date: 'June 12, 2023',
                    college: 'Carnegie Mellon University',
                    image: 'uploads/cyberhack.png',
                    description: 'A hackathon focused on cybersecurity challenges.',
                    collegeLogo: 'uploads/cmu_logo.png'
                },
                {
                    name: 'Hack the Future Hackathon',
                    date: 'July 18, 2023',
                    college: 'University of California, Berkeley',
                    image: 'uploads/hack_future.png',
                    description: 'Innovate for a better future in this exciting hackathon.',
                    collegeLogo: 'uploads/ucberkeley_logo.png'
                },
                {
                    name: 'Green Tech Hackathon',
                    date: 'August 22, 2023',
                    college: 'University of Cambridge',
                    image: 'uploads/green_tech.png',
                    description: 'Focus on sustainability and green technologies.',
                    collegeLogo: 'uploads/cambridge_logo.png'
                },
                {
                    name: 'Quantum Leap Hackathon',
                    date: 'September 15, 2023',
                    college: 'ETH Zurich',
                    image: 'uploads/quantum_leap.png',
                    description: 'Explore the future of quantum computing.',
                    collegeLogo: 'uploads/eth_logo.png'
                }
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
                        <img src="${hackathon.image}" alt="${hackathon.name}" style="width:100%; border-radius: 10px;">
                        <h5>${hackathon.name}</h5>
                        <p><strong>Date:</strong> ${hackathon.date}</p>
                        <p><strong>College:</strong> ${hackathon.college}</p>
                        <span class="view-more" onclick="toggleDetails('${hackathon.name}')">View More</span>
                        <div class="details" id="details-${hackathon.name.replace(/\s+/g, '-')}" style="display: none;">
                            <img src="${hackathon.collegeLogo}" alt="${hackathon.college} Logo" style="width:50px; height:auto;">
                            <p>${hackathon.description}</p>
                        </div>
                    `;
                    results.appendChild(box);
                });
            }
        }

        // Function to toggle the visibility of hackathon details
        function toggleDetails(hackathonName) {
            const detailsDiv = document.getElementById(`details-${hackathonName.replace(/\s+/g, '-')}`);
            if (detailsDiv.style.display === "none") {
                detailsDiv.style.display = "block";
            } else {
                detailsDiv.style.display = "none";
            }
        }

        // Optional: allow "Enter" key to trigger search
        document.getElementById('search-input').addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                search();
            }
        });

    </script>
</body>
</html>























