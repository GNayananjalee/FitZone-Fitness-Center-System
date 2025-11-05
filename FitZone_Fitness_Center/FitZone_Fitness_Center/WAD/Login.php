<?php



$username = $password = "";
$isFormSubmissionSuccess = false;
$isFormSubmission = $_SERVER["REQUEST_METHOD"] == "POST";
$validationMsg = "";


function setDefaultValue(&$variable, $defaultValue)
{
    if (empty($variable)) {
        $variable = $defaultValue;
    }
}

if ($isFormSubmission) {
    $username = $_POST["username"];
    $password = $_POST["password"];



    $servername = "localhost";
    $username_db = "root";
    $password_db = "";
    $dbname = "gymmanagementdb";
    
    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username_db, $password_db);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        
        echo "username".$username;
        $stmt = $conn->prepare("SELECT NIC, Username,Role,Name,Email FROM user_table WHERE Username = :username"); // Select all fields EXCEPT password
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC); // Fetch data

        if ($user) { // Check if a user was found
            
            $stmt = $conn->prepare("SELECT password FROM user_table WHERE Username = :username");
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            $hashed_password = $stmt->fetchColumn();


            if (password_verify($password, $hashed_password)) {
                //If Password is correct, set session variables
                session_start();
                $_SESSION['nic'] = $user['NIC'];
                $_SESSION['username'] = $user['Username'];
                $_SESSION['role'] = $user['Role'];
                $_SESSION['name'] = $user['Name'];
                $_SESSION['email'] = $user['Email'];

                
            } else {
                $validationMsg = "Incorrect user name or password";
            }
        } else {
            $validationMsg = "Incorrect user name * or password";
        }
    } catch (PDOException $e) {
        $validationMsg = "Database error: " . $e->getMessage();
    }

    $conn = null; // Close the connection

} 
if (session_status() === PHP_SESSION_ACTIVE) {
    
    if ($_SESSION['role'] == "admin") {
        header("Location: Home_admin.php");
        exit();
    } elseif ($_SESSION['role'] == "staff") {
        header("Location: Home_staff.php");
        exit();
    } else {
        header("Location: Index.php");
        exit();
    }
} 


?>

<html>

<head>
    <title>Login page</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="wrapper">

        <form name="myform" method="post" onsubmit="return validateform()">     
            <h1>Login</h1>
            <div class="input-box">
                <input type="text" name="username" class="input" placeholder="Username" required>


            </div>

            <div class="input-box">
                <input type="password" name="password" class="input" placeholder="Password" required>

            </div>

            <div class="remember_forgot">
                <a href="#">Forget Password?</a>
            </div>

            <button type="submit" class="btn">Login</button>
            <?php if ($isFormSubmission): ?>
                <div class="validation-box"><?php echo htmlspecialchars($validationMsg); ?></div>
            <?php endif; ?>


            <div class="register_link">
                <p>Don't have an account?<a href="Register.php">Register</a></p>
            </div>

        </form>
        <script>
            function validateform() {
                var username = document.myform.username.value;
                var password = document.myform.password.value;

                if (username == null || username == "") {
                    alert("Userame can not be blank");
                    return false;
                } else if (password.length < 6) {
                    alert("Password must be at least 6 characters long");
                    return false;
                } else {
                    return true;
                }




            }
        </script>

    </div>

</body>

</html>