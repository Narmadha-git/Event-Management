<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Decorative Homepage</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to right, #5dbcdf, #7ca7e8);
            color: #333;
            overflow-x: hidden;
        }

        .hero {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background: url('uploads/imgbg1.avif') no-repeat center center/cover;
            color: white;
            text-align: center;
            box-shadow: inset 0 0 100px rgba(0, 0, 0, 0.5);
        }

        .hero h1 {
            font-size: 4rem;
            margin: 0;
            animation: fadeIn 2s ease-in-out;
        }

        .hero p {
            font-size: 1.5rem;
            margin: 20px 0;
            animation: fadeIn 3s ease-in-out;
        }

        .hero button {
            background-color:
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 1rem;
            border-radius: 5px;
            cursor: pointer;
            animation: fadeIn 4s ease-in-out;
        }
        .floating-button {
            background-color:white;
            color: black;
            border: none;
            padding: 15px 20px;
            font-size: 1rem;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
            transition: box-shadow 0.4s ease, transform 0.3s ease;
        }

        .floating-button:hover {
            box-shadow: 0 0 15px #FFD700, 0 0 30px #FFD700;
            transform: scale(1.1);
            background-color: #FFD700;
        }

        .hero button:hover {
            background-color:rgb(157, 198, 248);
            transform: scale(1.1);
        }
       

        

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="hero">
        <h1>WELCOME TO EVENTSPHERE</h1>
        <p><q>The power of collaboration unlocks endless possibilities.</q></p>
        <a href="signin.php">
            <button class="floating-button">Get Started</button>
        </a>
    </div>

</body>
</html>
