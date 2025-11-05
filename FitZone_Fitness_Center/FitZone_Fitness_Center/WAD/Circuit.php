<!DOCTYPE html>
<html>
<head>
    <title>Circuit page</title>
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
            background-color: rgba(41, 28, 28, 0.415);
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
        <img src="Images/co2.jpg" width="100%" height="120%">
        <div class="text-overlay">
            <h2 style="font-size: 35px;">Join Our Circuit Training Program</h2>
            <p>
                Circuit training is a high-intensity program that alternates between 
                different exercises with minimal rest. This format provides a full-body workout,
                improving both cardiovascular fitness and strength while effectively burning calories.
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
                        <li>Session 1: 11.30 A.M-12.00 P.M</li>
                        <li>Session 2: 1.30 P.M-2.40 P.M</li>
                        <li>Session 3: 4.00 P.M-4.30 P.M</li>
                        <li>Session 4: 5.00 P.M-5.30 P.M</li>
                    </ul>
                    </li>
                    <li>
                    <h4>Weekend sessions:</h4>
                    <ul>
                        <li>Session 1: 9.30 A.M-10.00 A.M</li>
                        <li>Session 2: 11.30 A.M-11.30 A.M</li>
                        <li>Session 3: 6.00 P.M-6.45 P.M</li>
                        <li>Session 4: 8.00 P.M-8.45 P.M</li>

                    </ul>
                </li>
            </ul>
        
            <div class="t1"><h3 style="color: rgb(224, 212, 42);">Circuit Trainers</h3>
                <p>We have high qualified trainers for your requirements.
                    <ul>
                        <li>Trainer:Mr.Sahan Gunarathne</li>
                        <br>
                        <li>Specialization: Functional Fitness, Metabolic Conditioning</li>
                        <br>
                        <li>Mr.Sahan is certified by the International Sports Sciences Association (ISSA)
                             and specializes in designing high-intensity circuit training programs that 
                             combine strength, cardio, and agility. He is passionate about helping clients
                              achieve a well-rounded fitness level and improve their overall athleticism.</li>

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