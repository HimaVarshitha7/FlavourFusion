<?php
// Start session
session_start();

// Database connection details
$servername = "localhost";
$username = "root";  
$password = "Himaharini@7";      
$dbname = "231fa04a55";  

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Signup Request
if (isset($_POST['signup'])) {
    $id = $_POST['id'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>
                alert('Invalid email format!');
                window.location.href = '../FrontEnd/signup.php';
              </script>";
        exit();
    }

    // Check if email already exists in the database
    $query_check_email = "SELECT COUNT(*) FROM users WHERE email = ?";
    $stmt_check_email = $conn->prepare($query_check_email);
    $stmt_check_email->bind_param("s", $email);
    $stmt_check_email->execute();
    $stmt_check_email->bind_result($email_count);
    $stmt_check_email->fetch();
    $stmt_check_email->close();

    if ($email_count > 0) {
        echo "<script>
                alert('This email is already registered! Please log in.');
                window.location.href = '../FrontEnd/login.php';
              </script>";
        exit();
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare and execute the signup query
    $query = "INSERT INTO users (email, password) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $email, $hashed_password);



    if ($stmt->execute()) {
        echo "<script>
                alert('Signup Successful!');
                window.location.href='../FrontEnd/login.php';
              </script>";
    } else {
        echo "<script>
                alert('Error: Could not complete signup.');
                window.location.href='../FrontEnd/signup.php';
              </script>";
    }

    $stmt->close();
}

// Handle Login Request
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepare and execute the login query
    $query = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        echo "<script>
                alert('Login successful!');
                window.location.href = '../FrontEnd/index.html';
              </script>";
    } else {
        echo "<script>
                alert('Invalid email or password!');
                window.location.href = '../FrontEnd/login.php';
              </script>";
    }

    $stmt->close();
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup & Login | Flavour Fusion</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            background: url('login_page.jpg') no-repeat center center/cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 700px;
            gap: 20px;
        }
        .form-box {
            width: 50%;
            padding: 20px;
            border-radius: 10px;
            backdrop-filter: blur(10px); /* Adds blur effect */
            background: rgba(255, 255, 255, 0.2); /* Transparent white */
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.3);
            text-align: center;
            transition: transform 0.5s ease-in-out;
        }
        h2 {
            color: #090909;
            margin-bottom: 10px;
        }
        input {
            width: 90%;
            padding: 10px;
            margin: 8px 0;
            border: none;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.5); /* Light transparency */
            color: #000;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #e9e4e1;
            color: rgb(11, 10, 10);
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background: #e65c00;
        }
        .toggle {
            margin-top: 10px;
            color: #0c0c0c;
            cursor: pointer;
            display: block;
            text-decoration: underline;
        }
        .hidden {
            display: none;
        }
    </style>
</head>
<body>

    <div class="container">
        
        <div class="form-box" id="signupBox">
            <h2>Welcome to Flavour Fusion</h2>
            <h3>Sign Up</h3>
            <form id="signupForm" action="" method="POST">
    <input type="hidden" name="signup" value="1">
    <input type="email" name="email" placeholder="Enter Email" required>
<input type="password" name="password" placeholder="Enter Password" required>

                <button type="submit">Sign Up</button>
            </form>
            <span class="toggle" id="toggleToLogin">Already have an account? Login</span>
        </div>

        
        <div class="form-box hidden" id="loginBox">
            <h2>Login</h2>
            <form id="loginForm" action="" method="POST">
            <input type="hidden" name="login" value="1">
            <input type="email" name="email" placeholder="Enter Email" required>
<input type="password" name="password" placeholder="Enter Password" required>

                <button type="submit">Login</button>
            </form>
            <span class="toggle" id="toggleToSignup">Don't have an account? Sign Up</span>
        </div>
    </div>

    <script>
        document.getElementById('toggleToLogin').addEventListener('click', function() {
            document.getElementById('signupBox').classList.add('hidden');
            document.getElementById('loginBox').classList.remove('hidden');
        });

        document.getElementById('toggleToSignup').addEventListener('click', function() {
            document.getElementById('signupBox').classList.remove('hidden');
            document.getElementById('loginBox').classList.add('hidden');
        });

    </script>

</body>
</html>
