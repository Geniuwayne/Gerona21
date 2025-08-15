<?php
// Example PHP variable for the landing page
$title = "Welcome to My Website!";
$description = "''Don’t worry about failure; you only have to be right once.''";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <style>
        /* Basic Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        /* Body Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #000; /* Black background */
            color: #fff; /* White text */
            text-align: center;
            margin: 0;
        }

        /* Header Styles */
        header {
            background-color: #222; /* Dark grey background */
            padding: 50px 0;
        }

        header h1 {
            font-size: 3em;
            color: #fff;
        }

        /* Section Styles */
        section {
            padding: 40px 20px;
            background-color: #fff; /* White background for content */
            color: #000; /* Black text */
        }

        section p {
            font-size: 1.2em;
            margin-bottom: 20px;
        }

        section a {
            text-decoration: none;
            color: #000;
            border: 2px solid #000;
            padding: 12px 30px;
            font-size: 1.2em;
            border-radius: 5px;
            transition: background-color 0.3s, color 0.3s;
        }

        section a:hover {
            background-color: #000;
            color: #fff;
        }

        /* Footer Styles */
        footer {
            background-color: #222; /* Dark grey background */
            padding: 20px;
            color: #fff;
            font-size: 0.9em;
        }

        footer p {
            margin: 0;
        }

    </style>
</head>
<body>

    <!-- Header Section -->
    <header>
        <h1><?php echo $title; ?></h1>
    </header>

    <!-- Main Content Section -->
    <section>
        <p><?php echo $description; ?></p>
        
    </section>

    <!-- Footer Section -->
    <footer>
        <p>Geniuwayne Gerona</p>
    </footer>

</body>
</html>
