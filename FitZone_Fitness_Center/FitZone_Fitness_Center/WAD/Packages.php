 <! doctype html>
     <html>

     <head>
         <title>Packages page</title>
         <style>
             .header {
                 background-color: #41bcba;
                 padding: 0px;   /* to expand the top padding size */
                 text-align: center;
                 font-size: 40px;
                 font-style: normal;
                 font-weight: 100;
                 color: white;

             }

             .mycontainer {
                 display: flex;
                 text-align: center;
                 font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                 font-size: 18px;
                 padding-left: 5px;
                 padding-right: 5px;
                 color: aliceblue;
             }

             .mycontainer>div {
                 width: 33%;
                 padding: 2px;
             }

             ul {
                 text-align: left;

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

             footer {
                 text-align: center;
                 background-color: rgba(0, 0, 0, 0.282);
                 text-decoration: solid;                                /* for the footer */
                 padding: 4px;
                 margin-top: 2%;
                 margin-bottom: 2%;
                 font-size: 16px;

             }
         </style>
     </head>

     <body>
         <div class="header">
             <h2 style="font-size: larger; color: aliceblue; font-family: Arial, Helvetica, sans-serif;">
                 Exclusive Packages</h2>
         </div>

         <div class="mycontainer">
             <div style="background-color:black;">
                 <h2 style="color: gold;">Gold</h2>
                 <p>You can purchase our Gold Package to experience
                     high demanded and customized services.Exclusively for FITZONE memebers.</p>

                 <ul class="">
                     <li>High state of art-equipments(Advanced technological equipments)</li>
                     <li>Enagage with digital displays & interactive consoles</li>
                     <li>Free Nutritional counsellings & meal plan advices</li>
                     <li>Free Training session for 1 month </li>
                     <li>Lifetime membership </li>
                     <li>Flexible session allocation</li>
                     <li>40,000LKR</li>

                 </ul>



                 <p><button onclick="message()"><a href="" style="color:rgb(6, 16, 16); font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif">Package Activation</a></button></p>
             </div>

             <div style="background-color: rgba(6, 4, 4, 0.754);">
                 <h2 style="color: silver;">Silver</h2>
                 <p>You can purchase our Silver Package ,Try to get
                     more benificial and customized services.Exclusively for FITZONE memebers.</p>

                 <ul>
                     <li>High state of art-equipments(Advanced technological equipments)</li>
                     <li>Enagage with digital displays & interactive consoles</li>
                     <li>Free Training session for 2 weeks</li>
                     <li>Nutritional counsellings & meal plan advices </li>
                     <li>Flexible session allocation</li>
                     <li>25,000LKR</li>

                 </ul>

                 <p><button onclick="message()"><a href="" style="color:rgb(6, 16, 16); font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif">Package Activation</a></button></p></p>
             </div>

             <div style="background-color: black;">
                 <h2 style="color:brown ;">Bronze</h2>
                 <p>You can purchase our Bronze Package to have
                     more benificial services with the negotiable price.Exclusively for FITZONE memebers.</p>

                 <ul>
                     <li>High state of art-equipments(Advanced technological equipments)</li>
                     <li>Enagage with digital displays & interactive consoles</li>
                     <li>Free Training session for 1 week including both week days and weekends</li>
                     <li>Flexible session allocation</li>
                     <li>10,000LKR</li>

                 </ul>
                 <p><button onclick="message()"><a href="" style="color:rgb(6, 16, 16); font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif">Package Activation</a></button></p></p>
             </div>
             <script>
                    function message(){
                        alert("Package has been activated!");
                    }
                </script>


         </div>
         <footer>
             <p>For further information, please sumbit your inquary through the
                 <a href="Inquiry.php">Inquary</a> section
                 <br>OR <br>
                 contact us via <a href="Contacts.php">Contact Us</a>
             </p>

             <p>Working Hours:<br>
                 <u>Weekdays</u>
                 Monday-Friday from 9.00.A.M - 7.00.P.M
                 <br>
                 <u>Weekends</u>
                 Saturday & Sunday from 9.00.A.M - 8.30.P.M

             </p>
             <a href="Home page.php" style="font-size:16px">Home</a> <a href="About.php" style="font-size:16px">About Us</a>
             <p style="color: black; font-size:small"> © 2024 H.W.G.Nayananjalee. All Rights Reserved.</p>
         </footer>

     </body>

     </html>