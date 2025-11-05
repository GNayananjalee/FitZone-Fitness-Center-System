<html>
    <head>
        <title>Check Appointments </title>
        <style>
            .header{
            background-color: #41bcba;
            padding: 1px;     /* to expand the top padding size */
            text-align: center;
            font-size: 50px;
            font-style: normal;
            font-weight: 100;

        }

        body{
            background-color: #081a1e;
            text-align: center;
        }

        table{
            border-collapse: collapse;
            width: 80%;
            margin: 50px auto;
            background-color: rgb(115, 200, 203);
        }

        table,th,td{
            border: 2px solid black;
            padding: 5px;
        }

        th{
            font-size: 20px;
            color: rgb(18, 18, 18);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        button{
            width: 10%;
            height: 5%;
            background-color: rgb(13, 163, 165);
            margin: 30px 0;
            border-radius: 40px; 
            border:none;
            outline: none;      /* boarders and outlines remove*/
            text-align: center;
            font-size: 18px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        
        }

        .btn .access {
            width: 20%;
            height: 8%;
            background-color: rgb(13, 163, 165);
            margin: 30px 0;
            border-radius: 40px; 
            border:none;
            outline: none;      /* boarders and outlines remove*/
            text-align: center;
            font-size: 18px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        
        }
        footer{
                text-align: center;
                background-color: black;
                text-decoration: solid;             /* for the footer */
                padding: 10px;
                margin-top: 2%;
                margin-bottom: 2%;
                font-size: small;
                
        }


            
        </style>

    </head>
        <body>
            <div class="header">
                <h2 style="font-size: larger; color: aliceblue; font-family: Arial, Helvetica, sans-serif; font-style: oblique;">
                Check Appointments Details</h2>
            </div>
    
            
            
            <Form action="Check_appoint.php">

                <label>Enter Appointment No</label>
                <br><br>
                <input type="text" id="appointmentno" name="appointmentno" placeholder="Enter Appointment No" style="width: 300px; height: 30px;">
                <br><br>

                
                <button type="search">Check details </button>
            </Form>
            <table border='1' cellspasing='5' cellpadding='8' bgcolor='#c7f08d'> 
                <thead>
                    <tr>
                        <th>NIC</th>
                        <th>Email</th>
                        <th>Session Type</th>
                        <th>Session Name</th>
                        <th>Date & Time</th>
                        
                    </tr>
                </thead>
                <tbody>

                
                    <?php
                    $conn = mysqli_connect("localhost","root","","gymmanagementdb");
                    if($conn === false){
                        die("ERROR:Could not connect." .mysqli_connect_error());
                    }
                    $date =" "; // if get the message undefined variable use it as empty variable.
                    $date  = $_REQUEST['date'];
                    $sql = "SELECT * FROM appointment_table";

                    $result = $conn->query($sql);

                    if($result->num_rows>0){
                        while($row = $result->fetch_assoc()){

                            echo "<tr>
                                <td>".$row['NIC']."</td>
                                <td>".$row['Email']."</td>
                                <td>".$row['Session Type']."</td>
                                <td>".$row['Session Name']."</td>
                                <td>".$row['Date_Time']."</td>    
                                </tr>";
                            
                        }
                    }
                    else{
                        echo "<tr><td colspan='3'> No records found</td></tr>";  //easy to check weather it is  working
                    }

                    $conn->close();
                             
                ?>
                    
                </tbody>





            </table>

            <footer>
                <p style="color: aliceblue; font-family: Cambria, Cochin, Georgia, Times, 
                'Times New Roman', serif;font-size: 17px;">For further information, please contact us via <a href="Contacts.php">Contact Us</a></p>
    
                <p style="color: aliceblue; font-family: Cambria, Cochin, Georgia, Times, 
                'Times New Roman', serif;font-size: 15px;">Working Hours:<br>
                    <u>Weekdays</u> 
                        Monday-Friday from 9.00.A.M - 7.00.P.M
                        <br>
                    <u>Weekends</u>
                        Saturday & Sunday from 9.00.A.M - 8.30.P.M
                        
                </p><br>
                <a href="Home page.php" style="font-size:16px">Home</a> <a href="About.php" style="font-size:16px">About Us</a>
                <p style="color: aliceblue;"> © 2024 H.W.G.Nayananjalee. All Rights Reserved.</p>
            </footer>   
            

            
        </body>

</html>