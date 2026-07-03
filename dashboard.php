<?php
// Read alumni registration data
$users_file = 'users.txt';
$details_file = 'detail.txt';

$users = [];
$details = [];

// Parse registered users
if (file_exists($users_file)) {
    $users_data = file($users_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($users_data as $line) {
        $parts = explode('|', $line);
        // Check if all required fields exist
        if (count($parts) >= 4) {
            list($name, $email, $password, $image_path) = $parts;
            $users[strtolower($email)] = [ // Normalize email as lowercase
                'name' => $name,
                'email' => $email,
                'image' => $image_path,
            ];
        } else {
            // Log malformed line for debugging
            error_log("Malformed user data: $line");
        }
    }
}

// Parse alumni details
if (file_exists($details_file)) {
    $details_data = file($details_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($details_data as $line) {
        $parsed_details = [];
        // Split the line by ' | ' and then by ': ' to get key-value pairs
        $parts = explode(' | ', $line);
        
        foreach ($parts as $part) {
            // Check if the part contains ': ' before splitting
            if (strpos($part, ': ') !== false) {
                list($key, $value) = explode(': ', $part, 2); // Limit to 2 to avoid issues with colons in values
                $parsed_details[trim($key)] = trim($value);
            } else {
                error_log("Malformed detail part: $part");
                continue;
            }
        }
        
        // Only process if we have an email
        if (isset($parsed_details['Email'])) {
            $email_key = strtolower($parsed_details['Email']);
            
            $details[$email_key] = [
                'workplace' => $parsed_details['Workplace'] ?? '',
                'projects' => $parsed_details['Projects'] ?? '',
                'job_post' => $parsed_details['Job Post'] ?? '',
                'suggestions' => $parsed_details['Suggestions'] ?? '',
            ];
        } else {
            error_log("Missing email in detail line: $line");
        }
    }
}

// Combine both datasets
$alumni = [];
foreach ($users as $email => $user_data) {
    $alumni[$email] = array_merge($user_data, $details[$email] ?? []);
}

// Add debug output to check the final arrays
error_log("Users: " . print_r($users, true));
error_log("Details: " . print_r($details, true));
error_log("Combined Alumni: " . print_r($alumni, true));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        header{
            background-color: #1a237e;
        }
        nav{
            margin-right:1000px;
        }
        .container {
            max-width: 2000px;
            max-height: 5000px;
            margin-bottom: 1000px;
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        h1 {
            text-align: center;
        }
        .alumni-card {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fafafa;
        }
        .alumni-card img {
            max-width: 100px;
            max-height: 100px;
            border-radius: 50%;
            margin-right: 20px;
        }
        .alumni-info {
            flex: 1;
        }
        .alumni-info h3 {
            margin: 0;
            color: #007BFF;
        }
        .alumni-info p {
            margin: 5px 0;
            font-size: 14px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Alumni Dashboard</h1>
        <?php if (!empty($alumni)): ?>
            <?php foreach ($alumni as $email => $data): ?>
                <div class="alumni-card">
                    <img src="<?php echo $data['image']; ?>" alt="Profile Image">
                    <div class="alumni-info">
                        <h3><?php echo htmlspecialchars($data['name']); ?></h3>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($data['email']); ?></p>
                        <?php if (!empty($data['workplace'])): ?>
                            <p><strong>Workplace:</strong> <?php echo htmlspecialchars($data['workplace']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($data['projects'])): ?>
                            <p><strong>Projects:</strong> <?php echo nl2br(htmlspecialchars($data['projects'])); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($data['job_post'])): ?>
                            <p><strong>Job Post:</strong> <?php echo htmlspecialchars($data['job_post']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($data['suggestions'])): ?>
                            <p><strong>Suggestions:</strong> <?php echo nl2br(htmlspecialchars($data['suggestions'])); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No alumni data available.</p>
        <?php endif; ?>
    </div>
</body>
</html>