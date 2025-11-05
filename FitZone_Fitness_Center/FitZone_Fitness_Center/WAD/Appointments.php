<html>

<head>
    <title>Appointments page</title>
    <style>
        .header {
            background-color: #41bcba;
            text-align: center;
            font-size: 40px;
            font-style: oblique;
            font-weight: 100;
            margin-top: 0px;

        }

        .h4 {
            font-size: 20px;
            font-weight: 100;
            color: rgb(242, 249, 249);
            text-align: center;
        }

        body {
            background-color: black;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: white;
        }

        * {
            margin: 0px;
            padding: 10px;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            /* apply for all the content*/

        }

        /*body{
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color:rgb(254, 254, 253) ;

        }*/

        .wrapper {
            /* wrapper section displays the login area and uder that other elements in here */
            width: 600px;
            background-color: rgb(53, 124, 135);
            color: aliceblue;
            border-radius: 30px;
            font-style: normal;
            font-size: 20px;
            margin-top: 10px;
            margin-left: 30%;
        }

        .wrapper h1 {
            /* Under wrapper h1 text display */
            font-size: 36px;
            text-align: center;
        }

        .wrapper .input-box {
            /* Under wrapper only input box display  */
            width: 100%;
            height: 8%;
            background-color: rgb(255, 255, 255);
            margin: 30px 0;
            border-radius: 10px;
            /* radius of round border */
            color: black;
            font-size: 20px;
        }

        .input-box .input {
            /* Under wrapper input checkboxes displays */
            width: 100%;
            height: 20%;
            background: transparent;
            border: none;
            outline: none;
            border: 0px solid rgb(255, 255, 255);
            border-radius: 0px;
            text-align: left;
            font-size: 15px;

        }

        .register_link {
            text-align: center;
            color: white;
            padding-bottom: 2%;
            padding-top: 2%;
        }


        .wrapper .btn {
            /* Under wrapper login button displays */
            width: 35%;
            height: 45px;
            background-color: rgb(13, 163, 165);
            margin: 30px 0;
            border-radius: 40px;
            border: none;
            outline: none;
            /* boarders and outlines remove*/
            text-align: center;
            font-size: 18px;


        }



        .label {

            color: white;
            text-align: left;



        }

        footer {
            text-align: center;
            background-color: rgba(0, 0, 0, 0.282);
            text-decoration: solid;
            /* for the footer */
            padding: 10px;
            margin-top: 2%;
            margin-bottom: 2%;

        }
    </style>

</head>

<body>
    <?php

    // define variables and set to empty values
    $nic = "";
    $email = "";
    $stype = "";
    $sname = "";
    $dt = "";
    $isFormSubmissionSuccess = false;
    $isFormSubmission = $_SERVER["REQUEST_METHOD"] == "POST";
    $errorMsg = "";

    $servername = "localhost";
    $dbusername = "root";
    $dbpassword = "";
    $dbname = "gymmanagementdb";

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $dbusername, $dbpassword);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


        // Create connection
        $conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        if ($isFormSubmission) {
            // Retrieve form data
            $nic = $_POST['id'];
            $email = $_POST['email'];
            $dt = $_POST['dt'];

            // Check if a radio button is selected for Session Type
            if (isset($_POST['stype'])) {
                $stype = $_POST['stype'];
            } else {
                $errorMsg = "Please select a Session Type.";
            }

            // Check if at least one checkbox is selected for Session Name
            $sname_selected = false;
            if (isset($_POST['sname'])) {
                $sname = $_POST['sname']; // Assuming you want to store a comma-separated list of selected names
                $sname_selected = true;
            } else {
                $errorMsg = "Please select at least one Session Name.";
            }

            // Validate and insert data if no errors
            if (empty($errorMsg)) {
                $sql = "INSERT INTO appointment_table (id, email, stype, sname, dt) VALUES ('$nic', '$email', '$stype', '$sname', '$dt')";

                if ($conn->query($sql) === TRUE) {
                    $isFormSubmissionSuccess = true;
                    echo "New record created successfully";
                    header("Location: Index.php");
                    
                } 
            }
        }

        // Close connection
        $conn->close();
    } catch (Exception $e) {
        $errorMsg = "Database error: " . $e->getMessage();
    }
    //$conn = null;

    ?>
    <div class="header">

        <h2 style="color: rgb(9, 11, 11); font-family: Verdana, Geneva, Tahoma, sans-serif; font-style: normal;font-size: 40px;">
            Reserve your session
        </h2>
    </div>

    <div class="wrapper">
        <center>
            <form name="myform" method="post" onsubmit="return validateform()">
                <h1>Online Training Session Reservation</h1>

                <label class="label">NIC</label>
                <div class="input-box">
                    <input type="text" name="id" class="input" placeholder="Enter NIC/Passport no" value="<?php echo $nic ?>" required>
                </div>

                <label class="label">Email</label>
                <div class="input-box">
                    <input type="email" name="email" class="input" placeholder="Enter Email" value="<?php echo $email ?>" required>
                </div>

                <label class="label"> Session Type</label>
                <div class="input-box">
                    <input type="radio" name="stype" value="Personal"><label>Personal session</label>
                    <input type="radio" name="stype" value="group"><label>Group session</label>
                </div>

                <label class="label"> Session name </label>
                <div class="input-box">
                    <input type="radio" name="sname" value="cardio"><label>Cardio</label>
                    <input type="radio" name="sname" value="strength"><label>Strength</label>
                    <input type="radio" name="sname" value="circuit"><label>Circuit</label>
                    <input type="radio" name="sname" value="yoga"><label>Yoga</label>
                    <input type="radio" name="sname" value="zumba"><label>Zumba</label>
                </div>


                <label class="label">Date & Time</label>
                <div class="input-box">
                    <input type="datetime-local" name="dt" class="input" value="<?php echo $dt ?>">
                </div>





                <button type="submit" class="btn">Reserve</button>
                <button type="reset" class="btn">Reset</button>


                <div class="register_link">
                    <p>Already reserved your slot?<a href="Home page.php">Home page</a>
                    </p>


                </div>




            </form>
        </center>

    </div>
    <footer>
        <p style="font-size:16px">For further information, please sumbit your inquary through the
            <a href="Inquiry.php" style="font-size:16px">Inquary</a> section
            <br>OR <br>
            contact us via <a href="Contacts.php">Contact Us</a>
        </p>

        <p style="font-size:16px">Working Hours:<br>
            <u>Weekdays</u>
            Monday-Friday from 9.00.A.M - 7.00.P.M
            <br>
            <u>Weekends</u>
            Saturday & Sunday from 9.00.A.M - 8.30.P.M

        </p>
        <a href="Home page.php" style="font-size:16px">Home</a> <a href="About.php" style="font-size:16px">About Us</a>
        <p style="color: aliceblue; font-size: 10px;"> © 2024 H.W.G.Nayananjalee. All Rights Reserved.</p>
    </footer>

    <script>
        function validateform() {
            var id = document.myform.id.value;
            var email = document.myform.email.value;
            var stype = document.myform.stype.value;
            var sname = document.myform.sname.value;


            if (id == "" || email == "") {
                alert(" Please fill out blanks");
                return false;
            } else if (stype == null || sname == null) {
                alert("Select at least one");
                return false;
            } else {
                alert("You have been successfully reserved you session!")
                return true;
            }


        }
    </script>





</body>

</html>