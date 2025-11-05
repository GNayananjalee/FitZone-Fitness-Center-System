<!DOCTYPE html>
<html>
<head>
    <title>Meal plans page</title>
    <style>
        .image-container {
            position: relative;
        }

        .text-overlay {
            position: absolute;
            top: 30%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: rgba(41, 28, 28, 0.415);
            color: white;
            padding: 12px; 
            border-radius: 20px;
            width: 80%; 
        }

        .text-overlay .t1{
            position: absolute;
            top: 200%;
            left: 90%;
            transform: translate(-50%, -50%);
            background-color: rgba(41, 28, 28, 0.415);
            color: white;
            padding: 12px; 
            border-radius: 20px;
            width: 95%; 

        }
        .text-overlay .t2{
            position: absolute;
            top: 200%;
            left: 90%;
            transform: translate(-50%, -50%);
            background-color: rgba(41, 28, 28, 0.415);
            color: white;
            padding: 12px; 
            border-radius: 20px;
            width: 95%; 

        }

        aside{
                width: 99%;
                padding-left: 0px;
                margin-left: 2px;
                float:right;
                background-color: rgb(0, 0, 0);             /* for the inline image collection */

        }

        body{
            background-color: ivory;
        }

        th{
            background-color: aliceblue;
            color: black;
            padding: 3px;
            font-size: 25px;
        }

        td{
            background-color: rgb(220, 218, 137);
            color: black;
            padding: 3px;
            font-size: 20px; 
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
        <img src="Images/hr4.jpg" width="100%" height="80%">

        <div class="text-overlay">
            <h2 style="font-size: 80px; text-align: center; color: white;">Meal Plans & Tips </h2>
            <center><h3 style="font-size: 30px; color: chartreuse; font-style: oblique;">Meal Plan for a week</h3></center>
        
        <table border="1">
            <tr>
                <th>Monday</th>
                <th>Tuesday</th>
                <th>Wednesday</th>
                <th>Thursday</th>
                <th>Friday</th>
                <th>Saturday</th>
                <th>Sunday</th>
            </tr>
            <tr>
                <td>Breakfast: Oatmeal with berries and nuts<br>
                    Lunch: Lentil soup with whole-grain bread<br>
                    Dinner: Grilled salmon with roasted broccoli and sweet potato</td>
                <td>Breakfast: Greek yogurt with fruit and granola<br>
                    Lunch: Chicken salad with whole-wheat crackers<br>
                    Dinner: Stir-fry with brown rice and mixed vegetables</td>
                <td>Breakfast: Scrambled eggs with whole-wheat toast and avocado<br>
                    Lunch: Leftover stir-fry<br>
                    Dinner: Lentil pasta with marinara sauce and vegetables</td>
                <td>Breakfast: Smoothie with spinach, berries, and protein powder<br>
                    Lunch: Tuna salad on whole-grain bread<br>
                    Dinner: Chicken and vegetable curry with brown rice</td>
                <td>Breakfast: Overnight oats with chia seeds and fruit<br>
                    Lunch: Leftover chicken and vegetable curry<br>
                    Dinner: Pizza with whole-wheat crust and plenty of vegetables</td>
                <td>Breakfast: Pancakes with fruit and syrup<br>
                    Lunch: Grilled chicken salad<br>
                    Dinner: Steak with roasted asparagus and sweet potato fries</td>
                <td>Breakfast: Breakfast burrito with eggs, beans, and vegetables<br>
                    Lunch: Leftover steak and vegetables<br>
                    Dinner: Homemade pizza</td>
            </tr>
                           
            

            </table>
            <center><h3 style="font-size: 35px; color: chartreuse; font-style: oblique;">Tips for a successful meal planning</h3></center>
        
            <center>
            <p style="font-size: 25px;">Involve the whole family: Get everyone involved in the planning process to ensure everyone's preferences are considered.<br>
            Keep it simple: Start with a few simple meals and gradually add more complexity as you get comfortable.<br>
            Plan around your schedule: Consider your work, social, and family commitments when planning your meals.<br>
            Cook in bulk: Prepare large batches of meals that can be eaten throughout the week or frozen for later.<br>
            Use leftovers: Get creative with leftovers by using them in different dishes.<br>
            Don't be afraid to change things up: If a meal plan isn't working for you, don't be afraid to adjust it.<br>
            Make it fun: Experiment with new recipes and cuisines to keep things interesting.<br>
            Be patient: It may take some time to find a meal plan that works for you and your family.</p>
            </center>
     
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
                <p style="color:aliceblue; font-size:small"> © 2024 H.W.G.Nayananjalee. All Rights Reserved.</p>
            </footer>   

</body>
</html>