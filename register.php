<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $image = $_FILES['image'];

    // Validate passwords
    if ($password !== $confirm_password) {
        echo "Passwords do not match. Please try again.";
        exit;
    }

    // Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Define upload directory
    $uploads_dir = 'uploads/';
    if (!is_dir($uploads_dir)) {
        mkdir($uploads_dir, 0777, true); // Create directory if it doesn't exist
    }

    // Generate unique file name
    $image_name = time() . "_" . basename($image['name']);
    $image_path = $uploads_dir . $image_name;

    // Check file upload
    if ($image['error'] !== UPLOAD_ERR_OK) {
        echo "Error uploading file. Please try again.";
        exit;
    }

    // Validate file type (only allow images)
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($image['type'], $allowed_types)) {
        echo "Invalid file type. Please upload a JPEG, PNG, or GIF image.";
        exit;
    }

    // Move uploaded file
    if (move_uploaded_file($image['tmp_name'], $image_path)) {
        // Save user data
        $data = "$name|$email|$hashed_password|$image_path\n";

        $data_file = 'users.txt';
        if (!is_dir('data')) {
            mkdir('data', 0777, true); // Create data directory if it doesn't exist
        }

        if (file_put_contents($data_file, $data, FILE_APPEND | LOCK_EX)) {
            echo "Registration successful! <a href='login.php'>Go to Login</a>";
        } else {
            echo "Error saving user data. Please try again.";
        }
    } else {
        echo "Error uploading image. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Registration</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Base styles */
        body {
            font-family: Arial, sans-serif;
            background-image: url("https://kssem.edu.in/img/new_slider/slide4.jpg");
            background-repeat: no-repeat;
            margin: 0;
            min-height: 100vh;
            background-size: cover;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        /* Blur effect */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: inherit;
            background-image: url("https://kssem.edu.in/img/new_slider/slide8.jpg");
            background-size: cover;
            filter: blur(3px);
            z-index: -1;
        }

        /* Main content */
        main {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 90%;
            max-width: 500px;
            margin: auto;
            text-align: center;
        }

        /* Form elements */
        form {
            width: 100%;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            text-align: left;
            font-size: 1rem;
        }

        input, textarea {
            width: 100%;
            padding: 0.8rem;
            margin-bottom: 1rem;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button {
            background: #007BFF;
            color: white;
            padding: 1rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 1rem;
        }

        button:hover {
            background: #0056b3;
        }

        /* Responsive breakpoints */
        @media screen and (max-width: 768px) {
            main {
                width: 85%;
                padding: 1.5rem;
                margin: 1rem auto;
            }

            label {
                font-size: 0.9rem;
            }

            input, textarea {
                padding: 0.6rem;
            }
        }

        @media screen and (max-width: 480px) {
            main {
                width: 95%;
                padding: 1rem;
                margin: 0.5rem auto;
            }

            label {
                font-size: 0.85rem;
            }

            input, textarea {
                padding: 0.5rem;
                margin-bottom: 0.8rem;
            }

            button {
                padding: 0.8rem;
            }
        }
        .header-container{
            margin-left:50px;
        }
        

        /* Header specific responsive styles */
        @media screen and (max-width: 768px) {
            .header-container {
                padding: 0.5rem;
                
            
            }

            .logo-title img {
                width: 60px;
                height: 60px;
            }

            .logo-title h1 {
                font-size: 1.2rem;
            }
        }

        @media screen and (max-width: 480px) {
            .logo-title {
                flex-direction: column;
                gap: 10px;
            }

            .logo-title img {
                width: 50px;
                height: 50px;
            }

            .logo-title h1 {
                font-size: 1rem;
            }
        }

        /* Ensure content is centered on all screen sizes */
        @media screen and (min-height: 600px) {
            body {
                justify-content: center;
                align-items: center;
            }
        }

        /* Handle very small screens */
        @media screen and (max-height: 500px) {
            body {
                height: auto;
                min-height: 100vh;
            }

            main {
                margin: 1rem auto;
            }
        }
    </style>
</head>
<body>

        <div class="header-container">
            <div class="header-top">
            </div>
            <div class="nav-container">
                <nav>
                    <a href="index.html" class="nav-link" style="color:black;"><i class="fas fa-home"></i> Home</a>
                </nav>
            </div>
        </div>
    
    <main>
        
        <header>
            <h1>ALUMNI REGISTRATION</h1>
        </header>
        <form method="POST" action="register.php" enctype="multipart/form-data">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <label for="confirm_password">Re-enter Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>

            <label for="image">Profile Image:</label>
            <input type="file" id="image" name="image" accept="image/*" required>

            <button type="submit">Register</button>
        </form>
   
    </main>
</body>
</html>
