<! doctype html>
<?php
session_start();
?>
<html>
    <head>
        <title>
            Home page
        </title>
        <style>
            .header{
                background-color: rgb(14, 14, 14);      /*Heading part-Fitzone Fitness*/
                padding: 0px;
                text-align: center;
                font-size: 40px;
                font-style: oblique;
                font-weight: 100;

            }

            .h4{
                font-size: 20px;                /*Font decors*/
                font-weight: 100;
                color: aquamarine;
                text-align: center;
            }
           
            ul {                            /*Dropdown menu */
                list-style-type: none;
                margin: 0;
                padding: 7px;
                overflow: hidden;
                background-color:  #41bcba;
                font-size: 22px;
            }

            ul a:hover{
                    background-color: rgb(255, 255, 255);       
                    color: rgb(0, 0, 0);  
            }

            li {
                float: left;
            }

            li a, .dropbtn {
                display: inline-block;
                color: rgb(255, 255, 255);
                text-align: center;
                padding: 20px 20px;
                text-decoration: none;
            }

            li a:hover, .dropdown:hover .dropbtn {
                background-color: rgb(255, 255, 255);
            }

            li.dropdown {
                display: inline-block;
            }

            .dropdown-content {
                display: none;
                position: absolute;
                background-color:rgb(255, 255, 255);
                min-width: 160px;
                box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
                z-index: 1;
            }

            .dropdown-content a {
                color: rgba(1, 5, 5, 0.934);
                padding: 20px 20px;
                text-decoration: none;
                display: block;
                text-align: left;
            }

            .dropdown-content a:hover {background-color: #41bcba;}

            .dropdown:hover .dropdown-content {
                display: block;
            }
            
            ul .btn{
                float:right;
                display: block;
                background-color: #41bcba;
                color: rgb(18, 17, 17);          /* for the nav bar icons */
                text-align: center;
                font-size: 22px;
                margin: left 50px;
                padding: 20px 20px;
                text-decoration: none;
                font-style: oblique;
                outline-color: rgb(40, 219, 222);
                border: 0px;
                padding-left: 30px;
                padding-right: 30px;

            }

            ul .btn1{
                padding-left:40px;
                padding-right: 40px;
                color: black;
                margin: right 5px;
                margin:left 20px;
            }




            article{
                float: center;
                padding-bottom: 1%;
                padding-top: 1%;
                padding-left: 1%;
                padding-right: 1%;
                background-color: #f3f7f7;
                text-decoration: solid;
                font-size: 10px;
                margin-top: 2%;
                padding-top: 0%;

            
            }


            
            .p{
                font-size: 40px;
                font-style:arial;
                color: rgb(252, 249, 249);
            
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
            max-height: 130px;
            margin-top:20px;              /* Adjust the height */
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
                <img src="Images/logo1.jpeg" alt="Logo" class="logo" width="160px" height="350px"> 
            </div>
            
            <h2 style="color: rgb(121, 221, 223); font-family: Verdana, Geneva, Tahoma, sans-serif; font-style: normal;font-size: 60px;">
                FitZone Fitness Center
            </h2>
            
           
            
                <div class="h4">
                <h4 style="color: rgb(242, 247, 245);">Be fit....Be healthy....</h4>
                </div>
        
                <ul>
                <li><a href="Index.php" >Home</a></li>
                <li><a href="About.php" target="" class="dropbtn">About Us</a></li>
                <li class="dropdown"><a href="javascript:void(0)" class="dropbtn">Programs</a>
                    <div class="dropdown-content">
                        <a href="Cardio.php">Cardio</a>
                        <a href="Strength.php">Strength Training</a>
                        <a href="Circuit.php">Circuit Training</a>
                        <a href="Yoga.php">Yoga</a>
                        <a href="Zumba.php">Zumba</a>
       
                    
                <li class="dropdown"><a href="javascript:void(0)" class="dropbtn">Bookings</a>
                <div class="dropdown-content">
                        <a href="Packages.php">Packages</a>
                        <a href="Appointments.php">Session Reservations</a>
                       
                        
                    </div>
                <li><a href="Membership.php" >Membership</a></li> 
                
                <li class="dropdown"><a href="javascript:void(0)" class="dropbtn" >Articles & Tips</a>
                <div class="dropdown-content">
                        <a href="Success_story.php">Success Stories</a>
                        <a href="Workout.php">Workout Routines</a>
                        <a href="Healthy.php">Healthy Recipies</a>
                        <a href="Meals.php">Meal Plans & Tips</a>
                        
                </div>
                
                <li><a href="Contacts.php" >Contact Us</a></li>

                </li>
                </li>
           
                <?php
                if (isset($_SESSION["username"])) : ?>
                    <span class="btn" style="padding: '17px';">
                        <a href="Logout.php"  style="padding: 6px; float: right; border-color: #f3f7f7; border-style: solid;border-radius: 8px; margin-top:0px;">Logout</a>
                        <div style="margin: 8px; float: right;"> <?php echo $_SESSION["username"]; ?> </div>
                    </span>
                    <?php else : ?>
                        <li style="float:right"><a href="Login.php" class="btn">Login</a></li>
                        <li style="float:right"><a href="Register.php" class="btn">Sign Up</a></li>
                    <?php endif ?>

                </ul>
                </div>
           

                
    
            <img src="/Images/h1.jpg" width="100%" height="100%" alt="Gym pic" style="position: relative;">

            <div style="position: absolute; top: 90%;left: 50%; transform: translate(-50%,-50%);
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
            
            <center><h1 style="font-size: 40px; color: #41bcba;font-family: Cambria, Cochin, Georgia, Times, 
            'Times New Roman', serif;font-weight: 100; font-style: oblique;">
            Ready to transform your body and mind?</h1></center>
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

            
            <div class="footer-bar"><p style="color: aliceblue;">@Copy 2024 Created by: H.W.G.Nayananjalee</p>
            </div>
            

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
            <p style="color: aliceblue;"> © 2024 H.W.G.Nayananjalee. All Rights Reserved.</p>
        </footer>   
    
        </body>
    

    
</html>