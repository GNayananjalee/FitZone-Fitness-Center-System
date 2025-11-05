<html>
    <head>
        <title>Search inquiry details </title>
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
            background-color:rgb(249, 251, 251);
            text-align: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        table{
            border-collapse: collapse;
            width: 80%;
            margin: 50px auto;
            color:white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        table,th,td{
            border: 2px solid white;
            padding: 5px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color:white;
        }

        th{
            font-size: 20px;
            background-color: rgb(0, 0, 0);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color:white;
            
        }
        td{
            background-color: rgba(0, 0, 0, 0.26);
            color:white;
        }

        button{
            width: 20%;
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
            width: 30%;
            height: 6%;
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
                Details of Inquiries</h2>
            </div>
    
            
            
            <Form action="Check_inquiry.php">

                
                <br>
                <input type="text" id="inquiryno" name="inquiryno" placeholder="Enter Inquiry No " style="width: 500px; height: 40px;">
                <br><br>

                
                <button type="search">Search Inquiry</button>
                <div class="btn">
                <button type="search" class="access"><a href="https://accounts.google.com/">
                Make responses</a></button>
                </div>
            
            </Form>
            <table border='1' cellspasing='5' cellpadding='8' bgcolor='#c7f08d'> 
                <thead>
                    <tr>
                        
                        <th>Email</th>
                        <th>Inquiry details</th>
                        
                    </tr>
                </thead>
                <tbody>

                

                    <?php
                    $conn = mysqli_connect("localhost","root","","gymmanagementdb");
                    if($conn === false){
                        die("ERROR:Could not connect." .mysqli_connect_error());
                    }
                    $Email =" "; // if get the message undefined variable use it as empty variable.
                    $Email  = $_REQUEST['email'];
                    $sql = "SELECT * FROM Inquiry_info";

                    $result = $conn->query($sql);

                    if($result->num_rows>0){
                        while($row = $result->fetch_assoc()){

                            echo "<tr>
                                <td>".$row['Email']."</td>
                                <td>".$row['Inquiry_Details']."</td>    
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
                <p style="color:aliceblue; font-size:small"> © 2024 H.W.G.Nayananjalee. All Rights Reserved.</p>
            </footer>  
            
                    
            

            
        </body>

</html>