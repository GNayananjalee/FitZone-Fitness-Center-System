<!DOCTYPE html>
<html>
<head>
    <title>Zumba page</title>
    <style>
        .image-container {
            position: relative;
        }

        .text-overlay {
            position: absolute;
            top: 30%;
            left: 35%;
            transform: translate(-50%, -50%);
            background-color: rgba(11, 39, 103, 0.202);
            color: white;
            padding: 12px; 
            border-radius: 20px;
            width: 60%; 
        }

        .text-overlay .t1{
            position: absolute;
            top: 140%;
            left: 35%;
            transform: translate(-50%, -50%);
            background-color: rgba(210, 121, 143, 0.211);
            color: white;
            padding: 12px; 
            border-radius: 20px;
            width: 60%; 

        }

        button {
            padding: 10px 15px;
            background-color: #41bcba;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            width: 150px;
            height: 40px;
            border-radius: 20px;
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

    <div class="image-container">
        <img src="Images/co5.jpg" width="100%" height="120%">
        <div class="text-overlay">
            <h2 style="font-size: 35px;">Join Our Zumba Program</h2>
            <p>
                Zumba is a high-energy dance fitness program that combines
                Latin rhythms and international music. This fun and engaging 
                program is a fantastic way to burn calories, improve coordination, 
                and boost your mood.
            </p>
            <p>
                We encourage you to consult with one of our certified fitness instructors to discuss your 
                fitness goals and create a personalized program that best suits your needs. 
            </p>
            <h3 style="color: rgb(224, 212, 42);">Program Schedules:</h3>
            <ul>
                <li>
                    <h4>Weekday sessions:</h4>
                    <ul>
                        <li>Session 1: 9.30 A.M-10.15 A.M</li>
                        <li>Session 2: 11.00 A.M-11.45 A.M</li>
                        <li>Session 3: 4.00 P.M-5.00 P.M</li>
                        <li>Session 4: 5.00 P.M-6.00 P.M</li>
                </ul>
                    </li>
                    <li>
                    <h4>Weekend sessions:</h4>
                    <ul>
                        <li>Session 1: 9.30 A.M-10.15 A.M</li>
                        <li>Session 2: 11.00 A.M-11.45 A.M</li>
                        <li>Session 3: 6.00 P.M-7.00 P.M</li>
                        <li>Session 4: 8.00 P.M-9.00 P.M</li>


                    </ul>
                </li>
            </ul>
        
            <div class="t1"><h3 style="color: rgb(224, 212, 42);">Zumba Trainers</h3>
                <p>We have high qualified trainers for your requirements.
                    <ul>
                        <li>Trainer:Mr.Charl Senevirathne</li>
                        <br>
                        <li>Specialization: Zumba, Latin Dance Fitness</li>
                        <br>
                        <li>Ms.Charl s a certified Zumba instructor and has a 
                            passion for bringing the energy and joy of Latin dance to his classes.
                            He creates fun and dynamic Zumba routines that are suitable for all fitness 
                            levels, making it an enjoyable and effective way to burn calories and improve
                            coordination.</li>

                    </ul>
                    <p>You can join our personal sessions or group session as you wish </p>
                    <p style="color: moccasin;">Book your training session NOW!<button><a href="Appointments.php" style="color: #f4f9f9;">Book my session</a></button></p>
                </div>
            
        </div>
    </div>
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
            <p style="color: aliceblue;">© 2024 H.W.G.Nayananjalee. All Rights Reserved.</p>
        </footer>  

</body>
</html>