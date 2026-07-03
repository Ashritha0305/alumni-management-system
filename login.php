<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    // Check if user exists
    $user_found = false;
    $users = file('users.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($users as $user) {
        list($name, $reg_email, $hashed_password, $image_path) = explode('|', $user);
        // Validate email and password
        if ($email === $reg_email && password_verify($password, $hashed_password)) {
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
            $user_found = true;
            break;
        }
    }

    if ($user_found) {
        header('Location: details.php');
        exit;
    } else {
        echo "Invalid email or password. Please try again.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Login</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Base styles for responsiveness */
        body {
            font-family: Arial, sans-serif;
            background-image: url('https://kssem.edu.in/img/new_slider/slide6.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            z-index: -1;
        }

        .home-link {
            position: absolute;
            top: 10px;
            left: 20px;
            z-index: 1000;
        }

        .home-link .nav-link {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        header {
            background-color: rgba(26, 35, 126, 0.9);
            color: white;
            padding: 1rem 0;
            text-align: center;
            width: 100%;
        }

        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
        }

        .login-container h1 {
            margin-top: 0;
            margin-bottom: 1.5rem;
            color: #1a237e;
        }

        label {
            display: block;
            margin-bottom: 5px;
            text-align: left;
            color: #333;
        }

        input {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button {
            background: #1a237e;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 1rem;
        }

        button:hover {
            background: #0d47a1;
        }

        footer {
            background-color: rgba(26, 35, 126, 0.9);
            color: white;
            text-align: center;
            padding: 1rem 0;
            width: 100%;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .social-links {
            margin-top: 10px;
        }

        .social-links a {
            color: white;
            margin: 0 10px;
            font-size: 1.2rem;
            text-decoration: none;
        }

        /* Responsive adjustments */
        @media screen and (max-width: 768px) {
            .login-container {
                margin: 1rem;
                padding: 1.5rem;
            }

            .home-link {
                top: 5px;
                left: 10px;
            }
        }

        @media screen and (max-width: 480px) {
            .login-container {
                margin: 0.5rem;
                padding: 1rem;
            }

            .home-link {
                top: 5px;
                left: 5px;
            }

            .nav-link {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="home-link">
        <a href="index.html" class="nav-link"><i class="fas fa-home"></i> Back to Home</a>
    </div>
    
    <header>
        <h1>KSIT Alumni Portal</h1>
    </header>

    <main>
        <div class="login-container">
            <h1>Alumni Login</h1>
            <form method="POST" action="login.php">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>

                <button type="submit">Login</button>
            </form>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; 2024 K.S. Institute of Technology. All Rights Reserved.</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-linkedin"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </footer>
</body>
</html>
