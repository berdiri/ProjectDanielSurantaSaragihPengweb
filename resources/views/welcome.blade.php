<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akademik | Manajemen Mata Kuliah</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
            background: none;
            overflow: hidden; /* Prevent scrollbars during animation */
        }

        video#background-video {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1; /* Place the video behind other content */
        }

        .welcome-container {
            text-align: center;
            animation: slideIn 1s ease-in-out;
        }

        .welcome-icon {
            background-image: url('/images/LogoAkademik.png'); /* Path to your icon image */
            background-size: cover; /* Ensure the image covers the entire area */
            background-repeat: no-repeat;
            background-position: center;
            width: 12vw; /* Adjusted size for responsiveness */
            height: 12vw;
            margin: 0 auto;
            cursor: pointer;
            border-radius: 50%; /* Make the image circular */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Add a subtle shadow */
            animation: float 4s infinite ease-in-out, bounce 2s infinite;
        }

        .welcome-text {
            margin-top: 20px;
            font-size: 1.5rem; /* Adjusted font size */
            color: #fff; /* Changed text color to white */
            font-family: 'Poppins', sans-serif; /* Added a stylish font */
            font-weight: 600; /* Slightly bold for emphasis */
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5); /* Added shadow for a cool effect */
        }

        .user-info {
            margin-top: 10px;
            font-size: 1rem; /* Adjusted font size */
            color: #fff; /* Changed text color to white */
            font-family: 'Poppins', sans-serif; /* Matching font for consistency */
            font-weight: 500;
            text-align: center; /* Center align the text */
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5); /* Added shadow for a cool effect */
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-15px);
            }
            60% {
                transform: translateY(-7px);
            }
        }

        @keyframes slideIn {
            from {
                transform: translateY(-100%); /* Start from above */
            }
            to {
                transform: translateY(0); /* End at the original position */
            }
        }

        @keyframes moveRight {
            from {
                transform: translateX(0);
            }
            to {
                transform: translateX(50px);
            }
        }

        @keyframes smoothBounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-15px);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
            }
            to {
                opacity: 0;
            }
        }

        .welcome-icon:hover {
            transform: scale(1.3) rotate(-15deg);
        }

        .welcome-icon.clicked, .welcome-text.clicked, .user-info.clicked {
            animation: fadeOut 1s forwards; /* Fade out animation for all elements */
        }
    </style>
</head>
<body>
    <video id="background-video" autoplay loop muted>
        <source src="/videos/Mata.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>

    <div class="welcome-container">
        <div class="welcome-icon" onclick="redirectToLogin()"></div>
        <div class="welcome-text">Klik gambar untuk mengakses sistem akademik</div>
        <div class="user-info">
            Nama: Daniel Suranta Saragih<br>
            Npm: 24441028<br>
            Kelas: 3SI-A
        </div>
    </div>

    <script>
        function redirectToLogin() {
            const logo = document.querySelector('.welcome-icon');
            const text = document.querySelector('.welcome-text');
            const userInfo = document.querySelector('.user-info');

            // Add the fade-out animation class to all elements
            logo.classList.add('clicked');
            text.classList.add('clicked');
            userInfo.classList.add('clicked');

            setTimeout(() => {
                window.location.href = '/login'; // Redirect after animation
            }, 1000); // Match the animation duration
        }
    </script>
</body>
</html>