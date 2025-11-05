<html>
    <head>
        <title>Search staff details </title>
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
                Admin & Staff Details</h2>
            </div>
    
            
            
            <Form action="Check_adminstaffinfo.php">

                <label>Enter the Role</label>
                <br><br>
                <input type="text" id="role" name="role" placeholder="Enter Role" style="width: 200px; height: 30px;">
                <br><br>

                
                <button type="search">Search</button>
            </Form>
            <table border='1' cellspasing='5' cellpadding='8' bgcolor='#c7f08d'> 
                <thead>
                    <tr>
                        <th>EmpID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>User Role</th>
                        <th>Username</th>
                        <th>Password</th>
                        
                    </tr>
                </thead>
                <tbody>

                <div class="btn">
                <button type="submit" class="access"><a href="Check_gymuserinfo.php">Access Gym members' details</a></button>
                </div>
                

                    <?php
                    $conn = mysqli_connect("localhost","root","","gymmanagementdb");
                    if($conn === false){
                        die("ERROR:Could not connect." .mysqli_connect_error());
                    }
                    $role =" "; // if get the message undefined variable use it as empty variable.
                    $role  = $_REQUEST['role'];
                    $sql = "SELECT * FROM user_table WHERE Role='$role'";

                    $result = $conn->query($sql);

                    if($result->num_rows>0){
                        while($row = $result->fetch_assoc()){

                            echo "<tr>
                                <td>".$row['EmpID']."</td>
                                <td>".$row['Name']."</td>
                                <td>".$row['Email']."</td>
                                <td>".$row['Role']."</td>
                                <td>".$row['Username']."</td>
                                <td>".$row['Password']."</td>    
                                </tr>";
                            
                        }
                    }
                    else{
                        echo "<tr><td colspan='3'> No records found</td></tr>";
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