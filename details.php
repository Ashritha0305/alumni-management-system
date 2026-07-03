<?php
session_start();

if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $workplace = htmlspecialchars($_POST['workplace']);
    $projects = htmlspecialchars($_POST['projects']);
    $job_post = htmlspecialchars($_POST['job_post']);
    $suggestions = htmlspecialchars($_POST['suggestions']);

    // Save alumni details
    $details = "Email: {$_SESSION['email']} | Workplace: $workplace | Projects: $projects | Job Post: $job_post | Suggestions: $suggestions\n";
    if (file_put_contents('detail.txt', $details, FILE_APPEND)) {
        echo "Details saved successfully!";
    } else {
        echo "Error saving details. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KSIT Alumni Details</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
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

        .details-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 600px;
        }

        .details-container h1 {
            margin-top: 0;
            margin-bottom: 1.5rem;
            color: #1a237e;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            text-align: left;
            color: #333;
            font-weight: 500;
        }

        input, textarea {
            width: 100%;
            padding: 0.8rem;
            margin-bottom: 1rem;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 1rem;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        button {
            background: #1a237e;
            color: white;
            padding: 1rem 1.5rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 1rem;
            font-weight: 500;
            transition: background-color 0.3s;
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
            margin-top: auto;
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

        /* Responsive Design */
        @media screen and (max-width: 768px) {
            main {
                padding: 1rem;
            }

            .details-container {
                padding: 1.5rem;
                margin: 1rem;
            }

            .home-link {
                top: 5px;
                left: 10px;
            }

            input, textarea, button {
                font-size: 0.95rem;
            }
        }

        @media screen and (max-width: 480px) {
            .details-container {
                padding: 1rem;
                margin: 0.5rem;
            }

            .home-link {
                top: 5px;
                left: 5px;
            }

            .nav-link {
                font-size: 0.9rem;
                padding: 6px 12px;
            }

            label {
                font-size: 0.9rem;
            }

            input, textarea {
                padding: 0.6rem;
                margin-bottom: 0.8rem;
            }

            button {
                padding: 0.8rem 1.2rem;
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
        <div class="details-container">
            <h1>Welcome, <?php echo $_SESSION['name']; ?></h1>
            <form method="POST" action="details.php">
                <label for="workplace">Where are you working?</label>
                <input type="text" id="workplace" name="workplace" required>

                <label for="projects">What projects have you completed?</label>
                <textarea id="projects" name="projects" required></textarea>

                <label for="job_post">What is your job post?</label>
                <input type="text" id="job_post" name="job_post" required>

                <label for="suggestions">Suggestions for students:</label>
                <textarea id="suggestions" name="suggestions" required></textarea>

                <button type="submit">Save Details</button>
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
