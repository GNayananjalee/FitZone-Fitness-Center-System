<?php

session_start();
$isadmin = isset($_SESSION['role']) && $_SESSION['role'] == "admin";


?>


<html>

<head>
    <title>Register page</title>
    <link rel="stylesheet" href="style1.css">

</head>

<body>
    <?php
    
    $id = $name = $email =  $username = $password = $repassword = "";
    $role = "";
    $isFormSubmissionSuccess = false;
    $isFormSubmission = $_SERVER["REQUEST_METHOD"] == "POST";
    $errorMsg = "";  //error msg genrate

    

    function test_input($data)
    {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    if ($isFormSubmission) {

        $id = $_POST["id"];
        $name = $_POST["name"];
        $email = $_POST["email"];
        if (isset($_POST["role"])) {
            $role = $_POST["role"];
        } else {
            $role = "member";
        }
        $username = $_POST["username"];
        $password = $_POST["password"];
        $repassword = $_POST["repassword"];
    }


    
    $servername = "localhost";
    $dbusername = "root";
    $dbpassword = "";
    $dbname = "gymmanagementdb";

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $dbusername, $dbpassword);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $proceedInsert = true;

        // Check if nic already exists
        $stmt = $conn->prepare("SELECT COUNT(*) FROM user_table WHERE NIC = :NIC");
        $stmt->bindParam(':NIC', $id);
        $stmt->execute();
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            $proceedInsert = false;
            $errorMsg = "- User with this NIC already exists. Please choose a different one.";
        }

        // Check if username already exists
        $stmt = $conn->prepare("SELECT COUNT(*) FROM user_table WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            $proceedInsert = false;
            $errorMsg .= "- User with user name " . $username . " already exists. Please choose a different one.";
        }

        if ($proceedInsert) {
            
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert data
            $stmt = $conn->prepare("INSERT INTO user_table (NIC,Name,Email,Role,Username,Password ) VALUES (:NIC,:Name,:Email,:Role, :Username, :Password)");
            $stmt->bindParam(':NIC', $id);
            $stmt->bindParam(':Name', $name);
            $stmt->bindParam(':Email', $email);
            $stmt->bindParam(':Role', $role);
            $stmt->bindParam(':Username', $username);
            $stmt->bindParam(':Password', $hashedPassword); // Store the  password

            $stmt->execute();

            $isFormSubmissionSuccess = true;
            
        }
    } catch (Exception $e) {
        $errorMsg = "Database error: " . $e->getMessage();
    }

    $conn = null; // Close the connection
    ?>

    <?php if ($isFormSubmission && $isFormSubmissionSuccess): ?>
        <div class="wrapper">
            <div>
                <p>Your registation successful. please Login</p>
                <a href="Login.php">Login</a>
            </div>
        </div>
    <?php
        exit();
    endif
    ?>

    <div class="wrapper">

        <form name="myform" method="post" onsubmit="return validateform()">
            <h1>Registration Form</h1>

            <label class="label">NIC Number</label>
            <div class="input-box">
                <input type="text" name="id" class="input" placeholder="Enter NIC/passport number" value="<?php echo $id ?>" required>
            </div>


            <label class="label">Name</label>
            <div class="input-box">
                <input type="text" name="name" class="input" placeholder="Enter Name" value="<?php echo $name ?>" required>
            </div>

            <label class="label">Email</label>
            <div class="input-box">
                <input type="email" name="email" class="input" placeholder="Enter Email" value="<?php echo $email ?>" required>
            </div>


            <?php if ($isadmin): ?>
                
                

                <label for="role">Select Role:</label>
                <select name="role" id="role" onchange="toggleEmployeeId()">

                    <option value="member">Member</option>
                    <option value="staff">Staff</option>
                </select>
                <div id="employeeIdDiv" style="display: none;"> <label for="employeeId">Employee ID:</label>
                    <input type="text" name="employeeId" id="employeeId">
                </div>
                <!-- <label class="label">User Role</label>
                <div class="input-box">
                    <input type="text" name="role" class="input" placeholder="Enter User role" required>
                </div> -->
            <?php endif ?>

            <br>
            <label class="label">Username</label>
            <div class="input-box">
                <input type="text" name="username" class="input" placeholder="Enter Username" value="<?php echo $username ?>" required>
            </div>

            <label class="label">Password</label>
            <div class="input-box">
                <input type="password" name="password" class="input" placeholder="Enter Password" value="<?php echo $password ?>" required>
            </div>

            <label class="label">Re-enter Password</label>
            <div class="input-box">
                <input type="password" name="repassword" class="input" placeholder="Re-enter Password" value="<?php echo $repassword ?>" required>
            </div>

            <?php if ($isFormSubmission): ?>
                <div class="validation-box"><?php echo htmlspecialchars($errorMsg); ?></div>
            <?php endif; ?>

            <div class="buttons-container">
                <button type="submit" class="btn">Register</button>
                <button type="reset" class="btn1">Reset</button>
            </div>

            <div class="register_link">
                <p>Already a memeber?<a href="Login.php">Login</a>
                </p>


            </div>
            <p><a href="Home page.php"></a></p>



        </form>


    </div>

    <script>
        <?php if ($isadmin): ?>



            function toggleEmployeeId() {
                var roleSelect = document.getElementById("role");
                var employeeIdDiv = document.getElementById("employeeIdDiv");

                if (roleSelect.value === "staff") {
                    employeeIdDiv.style.display = "block"; // Show the input
                } else {
                    employeeIdDiv.style.display = "none"; // Hide the input
                }
            }

            // ensure the value is correclty selected
            window.onload = toggleEmployeeId;
        <?php endif ?>

        function validateform() {
            var id = document.myform.id.value;
            var name = document.myform.name.value;
            var password = document.myform.password.value;

            if (id == "" || name == "") {
                alert(" Please fill out blanks");
                return false;
            } else if (password.length < 6) {
                alert("Password must be at least 6 characters long");
                return false;
            }

            var firstpassword = document.myform.password.value;
            var secondpassword = document.myform.repassword.value;

            if (firstpassword == secondpassword) {
                alert("You have successfully registered")
                return true;
            } else {
                alert("Password must be same!")
                return false;
            }


        }
    </script>



</body>

</html>