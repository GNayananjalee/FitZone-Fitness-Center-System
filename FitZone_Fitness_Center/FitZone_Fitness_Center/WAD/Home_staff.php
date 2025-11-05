<?php

session_start();                    //session start here

if (!isset($_SESSION['role'])) {
    header("Location: Login.php");
    exit();
}
elseif($_SESSION['role'] !== "staff" && $_SESSION['role'] !== "admin"){  //if login person is not a admin or staff generate error
    echo '<h1>403 Forbidden </h1><a href="Logout.php">Logout</a>';
    exit();
}


?>
<! doctype html>

<html>
    <head>
        <title>
            Staff Home page
        </title>
        <style>
            .header{
                background-color: rgb(14, 14, 14);
                padding: 0px;
                text-align: center;
                font-size: 40px;
                font-style: oblique;
                font-weight: 100;

            }

            .h4{
                font-size: 20px;
                font-weight: 100;
                color: aquamarine;
                text-align: center;
            }
           
            

            .nav_menu {
                overflow: hidden;
                background-color: #41bcba;     /* for the nav bar */

            }
            

            .nav_menu a:hover{
                
                background-color: rgb(255, 255, 255);       
                color: rgb(0, 0, 0);                /* for the nav bar */

            }

            .nav_menu a{
                float: left;
                display: block;
                color: rgb(255, 255, 255);          /* for the nav bar icons */
                text-align: center;
                font-size: 22px;
                padding: 33px 30px;
                text-decoration: none;

            }
            

            .nav_menu .btn{
                float:right;
                display: block;
                background-color: #41bcba;
                color: rgb(18, 17, 17);          /* for the nav bar icons */
                text-align: center;
                font-size: 22px;
                padding: 25px 25px;
                text-decoration: none;
                font-style: oblique;
                outline-color: rgb(40, 219, 222);
                border: 0px;
            }


            article{
                float: center;
                padding-bottom: 1%;
                padding-top: 1%;
                padding-left: 1%;
                padding-right: 1%;
                background-color:rgb(255, 255, 255);
                text-decoration: solid;
                font-size: 10px;
                margin-top: 2%;
                padding-top: 0%;

            
            }


            
            .p{
                font-size: 40px;
                font-style:arial;
                color: rgb(255, 255, 255);
            
            }

            
            .image-container{
                display: flex;
                justify-content: space-between;             /* for the inline image collection */

            }

            

            .logo-container {
            float: left; 
            margin-right: 10px; 
            }

            .logo {
            max-height: 120px;              /* Adjust the height */
            }

            
            aside{
                width: 99%;
                padding-left: 0px;
                margin-left: 2px;
                float:right;
                background-color: rgb(0, 0, 0);             /* for the inline image collection */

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
            <div class="logo-container">
                <img src="Images/logo1.jpeg" alt="Logo" class="logo" width="150px" height="350px"> 
            </div>
            
            <h2 style="color: rgb(121, 221, 223); font-family: Verdana, Geneva, Tahoma, sans-serif; font-style: normal;font-size: 40px;">
                Welcome to FitZone Fitness Center!
            </h2>
            
            
           
            
            <div class="h4">
                <h4 style="color: rgb(242, 247, 245);">Be fit....Be healthy....</h4>
            </div>
        
            <div class="nav_menu">
                <a href="Index.php">Home</a>
                <a href="Check_gymuserinfo.php">Members' details</a>
                <a href="Add_article.php">+ Articles</a>
                <a href="Check_appoint.php">Check Appointments</a>
                <a href="Check_inquiry.php"> Check Inquaries</a>
            
                <?php
                if (isset($_SESSION["username"])) : ?>
                <span class="btn" style="padding: '17px';">
                    <a href="Logout.php"  style="padding: 6px; float: right; border-color: #f3f7f7; border-style: solid;border-radius: 8px;">Logout</a>
                    <div style="margin: 8px; float: right;"> <?php echo $_SESSION["username"]; ?> </div>
                </span>
                <?php else : ?>
                    <li><a href="Login.php" class="btn">Login</a></li>
                    <li><a href="Register.php" class="btn">Sign Up</a></li>
                <?php endif ?>


            </div>
                


            
    
            <img src="Images/h6.jpg" width="100%" height="100%" alt="Gym pic" style="position: relative;">

            <div style="position: absolute; top: 80%;left: 50%; transform: translate(-50%,-50%);
            text-align: center;"> 
                <p style="font-size: 50px; color: aliceblue; font-family: Arial;font-weight: 200;">
                <i><b>Make your fitness and shape your body </b></i> </p> 
            </div>


            <div style="position: absolute; top: 125%; left: 90%; transform: translate(-50%,-50%);
            text-align: center;">
                <p style="font-size: 23px; font-family: Cambria, Cochin, Georgia, Times,
                'Times New Roman', serif; color: aliceblue;"><i>Follow Us on</i> 
                <img src="/Images/fb.png" width="40px" height="40px"><img src="/Images/inster.png" 
                width="40px" height="40px"></p>
            </div>
                
                
            <br>

        

        

        <article>
            
            <h1 style="font-size: 40px; color: #41bcba;font-family: Cambria, Cochin, Georgia, Times, 
            'Times New Roman', serif;font-weight: 100;">
            Ready to transform your body and mind?</h1>
            <p style="font-size: 20px; font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-style: normal;">
            At our fitness center, we offer a welcoming environment for individuals
            of all fitness levels. Our expert trainers provide personalized guidance and support,
            whether you're a beginner or a seasoned fitness enthusiast. We offer a variety of programs,
            including cardio, yoga, Zumba, and more, to cater to diverse preferences. Our flexible
            training schedules, encompassing both weekdays and weekends, ensure you can fit fitness 
            into your busy lifestyle. Additionally, we provide valuable advice on supplementation, 
            nutrition, and meal planning to help you achieve your fitness goals. Join us today and 
            embark on a journey towards a healthier, happier, and more confident you.</p>

            </article>

            <aside>
            <div class=".image-container">
                <img src="/Images/h2.jpg"  width="24%" height="40%">
                <img src="/Images/h3.jpg"  width="24%" height="40%">
                <img src="/Images/h4.jpeg"  width="24%" height="40%"> 
                <img src="/Images/h5.jpg"  width="24%" height="40%">
            </div>
            </aside>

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
            <p style="color: aliceblue;">© 2024 H.W.G.Nayananjalee. All Rights Reserved.</p>
        </footer>  
    
        </body>
    

    
</html>