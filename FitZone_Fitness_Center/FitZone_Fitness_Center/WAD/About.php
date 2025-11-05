<! doctype html>
<html>
    <head>
        <title>About page</title>
        <style>
            .header{
                background-color: #41bcba;
                padding: 1px;     /* to expand the top padding size */
                text-align: center;
                font-size: 40px;
                font-style: normal;
                font-weight: 100;

            }
            .header1{
                background-color: rgb(68, 226, 215); 
                
                text-align: left;
                font-size: 20px;
                font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; 
                font-style: italic;
                font-weight: 100;

            }
            .image-container {
                position: relative; 
            }

            
            .text-overlay {             /* to create the overlay of the image */
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);      /* to center the text */
            background-color: rgba(41, 28, 28, 0.415);    /* Semi-transparent black background */
            color: white;
            padding: 12px;                      /* padding can adjust it with the header and footer */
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
        <div class="header">
            <h2 style="font-size: larger; color: aliceblue; font-family: Arial, Helvetica, sans-serif; font-style: oblique;">
            Our Journey</h2>
        </div>

        <div class="image-container">
        <img src="/Images/a1.jpg" width="100%" height="100%">
        <div class="text-overlay">
            <center>
            <p style="font-size: 20px; color: antiquewhite; font-style: oblique;font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;"> 
                Fitzone Fitness Center: Our Journey to Wellness
                Established in 2024, Fitzone Fitness Center is a premier
                unisex fitness facility dedicated to providing exceptional
                services to gym enthusiasts. Nestled in a resource-rich and 
                friendly environment, we offer a wide range of fitness programs 
                designed to cater to individuals of all fitness levels.</p>
             <p style="font-size: 20px; color: antiquewhite; font-style: oblique;font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">
                Elevate Your Fitness Journey
                Join our dynamic training sessions, informative awareness programs, 
                and engaging classes led by highly qualified and experienced coaches and trainers. 
                Our team of experts is committed to guiding you towards your fitness goals, whether you're a 
                seasoned athlete or just starting your fitness journey. Immerse yourself in a supportive and 
                motivating atmosphere, and experience the transformative power of fitness at Fitzone Fitness 
                Center.</p>

                <p style="font-size: 20px; color: beige;font-style: oblique; font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">create your journey with,</p><br> 
                </center>
                <center><p style="color:#78dbd9; font-size: 40px; font-family: Verdana, Geneva, Tahoma, sans-serif;font-style: normal;"><b>FitZone Fitness Center</b></p></center>
                
        </div></div>
        <footer>
        <p style="color: aliceblue; font-family: Cambria, Cochin, Georgia, Times, 
            'Times New Roman', serif;font-size: 18px;">For further information, please contact us via <a href="Contacts.php">Contact Us</a></p>

            <p style="color: aliceblue; font-family: Cambria, Cochin, Georgia, Times, 
            'Times New Roman', serif;font-size: 16px;">Working Hours:<br>
                <u>Weekdays</u> 
                    Monday-Friday from 9.00.A.M - 7.00.P.M
                    <br>
                <u>Weekends</u>
                    Saturday & Sunday from 9.00.A.M - 8.30.P.M
                    
            </p><br>

            <a href="Home page.php" style="font-size:16px">Home</a> <a href="Membership.php" style="font-size:16px" >Membership</a>
            <p style="color: aliceblue;"> © 2024 H.W.G.Nayananjalee. All Rights Reserved.</p>
            </footer>
            

    </body>
</html>

