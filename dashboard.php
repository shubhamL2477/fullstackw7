<?php
session_start();

// Check if user is logged in
if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true){
    header('Location: login.php');
    exit();
}

// Get theme from cookie, default to 'light' if not set
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';

// Set colors based on theme
if($theme === 'dark'){
    $bgColor = '#1a1a1a';
    $textColor = '#ffffff';
} else {
    $bgColor = '#ffffff';
    $textColor = '#000000';
}

$message = "Welcome " . $_SESSION['username'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <style>
        body {
            background-color: <?= $bgColor ?>;
            color: <?= $textColor ?>;
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .nav {
            margin: 20px 0;
        }
        .nav a {
            margin-right: 15px;
            color: <?= $textColor ?>;
            text-decoration: none;
            padding: 8px 15px;
            border: 1px solid <?= $textColor ?>;
            border-radius: 4px;
        }
        .nav a:hover {
            background-color: <?= $theme === 'dark' ? '#333' : '#f0f0f0' ?>;
        }
    </style>
</head>
<body>
    <h1><?= $message ?></h1>
    
    <div class="nav">
        <a href="preference.php">Change Theme</a>
        <a href="logout.php">Logout</a>
    </div>
    
    <p>Current Theme: <strong><?= ucfirst($theme) ?> Mode</strong></p>
</body>
</html>