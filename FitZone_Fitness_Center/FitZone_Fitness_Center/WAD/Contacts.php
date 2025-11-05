<! doctype html>
<html>
    <head>
        <title>Contacts page</title>
        <style>
            h3{
                font-size: 20px;
                text-align: center;
                color: rgb(7, 7, 7); 
            
            }

            

            .image-container {
                position: relative; 
            }

            .text-overlay {             /* to create the overlay of the image */
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);      /* to center the text */
            background-color: rgba(63, 180, 180, 0.568);    /* Semi-transparent green background */
            color: rgb(3, 3, 3);
            padding: 20px;                      /* padding can adjust it with the header and footer */
            border-radius: 20%; 
            }

            button {
            padding: 10px 15px;
            background-color:rgb(0, 0, 0);
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            width: 250px;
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
        

        <img src="/Images/cont2.jpg" width="100%" height="100%">

        <div class="text-overlay">
        <center><img src="/Images/cont1.png" width="20%" height="25%">
            
        <div class="h3">
        <h3>Email : FitZoneFitness@gmail.com</h3>
        <h3>Outlook : FitZFitness@outlook.com</h3>
        <h3>Telephone No : 037-2223300/076-8080345</h3>
        </div>   
        <h4>You can follow us on</br><img src="/Images/fb.png" width="40px" height="40px"><img src="/Images/inster.png" 
            width="40px" height="40px"></h4>
        
        <p style="font-size: 20px; color: rgba(30, 17, 2, 0.927);">For further information , feel free to contact us.
        If you have inquaries,Please connect us via our email or 
        directly send your inquary.<br><br><br>
        <button><a href="Inquiry.php" style="color: #f4f9f9;">Sumbit Your Inquiry</a></button> </p>

        <button><a href="https://forms.gle/JYZdUECn178SbG38A" style="color: #f4f9f9;">Feedback Form</a></button> </p></center>
        
        
        </div>
        <footer>
            

            <p style="color: aliceblue; font-family: Cambria, Cochin, Georgia, Times, 
            'Times New Roman', serif;font-size: 16px;">Working Hours:<br>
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