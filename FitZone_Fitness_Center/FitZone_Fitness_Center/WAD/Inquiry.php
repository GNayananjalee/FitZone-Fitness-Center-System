<! doctype html>
    <html>
        <head>
            <title>Inquiry</title>
            
        <style>
        .header{
            background-color: #040606;
            
            text-align: center;
            font-size: 40px;
            font-style: oblique;
            font-weight: 100;

        }

        .h4{
            font-size: 20px;
            font-weight: 100;
            color: #41bcba;
            text-align: center;
        }

        body{
            background-color: black;
        }



        *{
            margin: 10px;
            padding: 10px;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;  /* apply for all the content*/
            
        }

        body{
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color:rgb(254, 254, 253) ;

        }

        .wrapper{                  /* wrapper section displays the login area and uder that other elements in here */
            width: 500px;          
            background-color: rgb(5, 19, 21);
            color: aliceblue;
            border-radius: 30px;
            font-style: normal;
            font-size: 20px;
        }

        .wrapper h1{               /* Under wrapper h1 text display */
            font-size: 36px;
            text-align: center;
        }

        .wrapper .input-box{               /* Under wrapper only input box display  */
            width: 100%;
            height: 8%;
            background-color: rgb(255, 255, 255);
            margin: 30px 0;
            border-radius: 10px;                /* radius of round border */
        }

        .input-box .input{              /* Under wrapper input text area displays */
            width: 100%;
            height: 20%;
            background:transparent;
            border: none;
            outline: none;
            border: 0px solid rgb(255, 255, 255);
            border-radius: 0px;
            text-align: left;
            font-size: 15px;
            
        }

        .wrapper.text-area{
            width: 100%;
            height: 100%;
            border: none;
            outline: none;
            border-radius: 0px;
            background:transparent;
            border: 0px solid rgb(255, 255, 255);
            text-align: left;
            font-size: 15px;
            margin: 30px 0;
        }
        

        
        .register_link{
            text-align: center;
            color: black;
            padding-bottom: 2%;
            padding-top: 2%;
        }


        .wrapper .btn{             /* Under wrapper login buton displays */
            width: 100%;
            height: 45px;
            background-color: rgb(13, 163, 165);
            margin: 30px 0;
            border-radius: 40px; 
            border:none;
            outline: none;      /* boarders and outlines remove*/
            text-align: center;
            font-size: 18px;
            
            
        }



        .label {
            
            color: black;
            text-align: left;
            


        }

        footer{
                text-align: center;
                background-color: rgba(176, 162, 162, 0.28);
                text-decoration: solid;             /* for the footer */
                padding: 1px;
                margin-top: 2%;
                margin-bottom: 2%;
                font-size: 16px;
                color:white;
            }


    </style>
        
    </head>
    <body>
        <div class="header">
            
            <h2 style="color: rgb(121, 221, 223); font-family: Verdana, Geneva, Tahoma, sans-serif; font-style: normal;font-size: 30px;">
                Submit Your Inquiry(Online Support Center)
            </h2>
            
         
           
    
        <center>
        <div class="wrapper">
            <form action="" name="myform" method="post" onsubmit="validateform()">
                <h1>Inquiry</h1>
                <p style="text-align: justify;">If you have registered Fitzone Fitness Center account, please
                <a href="Login.php">Login</a>so, we can better assist you.
                Alternatively, enter your email address and submit your enquiry.
                We'll response you within 24 hours.</p>
                

                <label>Email</label>
                <div class="input-box">
                    <input type="email" name="email" class="input">
                    
                </div>

                <label>Inquiry</label>
                <div class="text-area">
                    <textarea  name="comment" rows="10" cols="50" style="border: 0; border-radius: 10px; align-content: center;">

                    </textarea>
                    
                </div>

                <button type="submit" class="btn">Submit</button>

                

            </form>

         </div> </center>
         <footer>
            <p style="color: aliceblue; font-family: Cambria, Cochin, Georgia, Times, 
            'Times New Roman', serif;font-size: 16px;">For further information,contact us via <a href="Contacts.php" style="color: blue;">Contact Us</a></p>

            <p style="color: aliceblue; font-family: Cambria, Cochin, Georgia, Times, 
            'Times New Roman', serif;font-size: 16px;">Working Hours:<br>
                <u>Weekdays</u> 
                    Monday-Friday from 9.00.A.M - 7.00.P.M
                    <br>
                <u>Weekends</u>
                    Saturday & Sunday from 9.00.A.M - 8.30.P.M
                    
            </p>
            <p style="color: aliceblue;"> © 2024 H.W.G.Nayananjalee. All Rights Reserved.</p>
        </footer>  

         <script>
            function validateform(){
                var email=document.myform.email.value;
                var comment=document.myform.comment.value;
                
                     
                    if(email==null || email=="")
                    {
                    alert("Email cannot be blank");
                    return false; 
                    } 

                    else if(comment==null){
                    alert("Inquiry field cannot be blank");
                    return false;
                    }

                var email=document.myform.email.value;
                var comment=document.myform.comment.value;


                    if(email==null || comment==null)
                    {
                    alert("All fields should fill")  
                    return false;
                    }

                    else
                    {
                    alert("You have successfully submitted")  
                    return true;
                    }
            
                    

                    
                    

                }

                    

            
        </script>
  

        </div>

    </body>
</html>

