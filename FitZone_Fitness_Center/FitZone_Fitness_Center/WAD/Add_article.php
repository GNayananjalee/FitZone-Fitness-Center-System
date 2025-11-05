<!DOCTYPE html>
<html>
<head>
    <title>Add Articles</title>
    <style>
        .header{
                background-color: #41bcba;      /*Heading part-Fitzone Fitness*/
                padding: 1px;
                text-align: center;
                font-size: 35px;
                font-style: normal;
                font-weight: 100;

        }
        
        body {
            font-family: sans-serif;
            margin: 20px;
            background-color: aliceblue;
        }

        h2{
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        textarea {
            width: 100%;
            height: 150px;
        }
        button {
            padding: 10px 15px;
            background-color: #41bcba; 
            color: white;
            border: none;
            cursor: pointer;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            width: 150px;
            height: 40px;
            border-radius: 20px;

            
        }

        footer{
                text-align: center;
                background-color: black;
                text-decoration: solid;             /* for the footer */
                padding: 1px;
                margin-top: 2%;
                margin-bottom: 2%;
                font-size: small;
                
            }

            
    </style>
</head>
<body>
    <div class="header">
    <h1>Articles Manage Section </h1>
    </div>
    <div>
        <h2>Add Article</h2>
        <textarea id="articleInput" placeholder="Enter article content here"></textarea>
        <br><br>
        <button onclick="addArticle()">Add Article</button>         
    </div>

    <div>
        <h2>Read Article</h2>
        <ul id="articleList"></ul>
    </div>

    <script>
        
        function addArticle() {
            const articleInput = document.getElementById('articleInput'); //add article to the list ,once click the button add the article
            const articleList = document.getElementById('articleList');
            const articleContent = articleInput.value;

            if (articleContent.trim() !== '') {
                const listItem = document.createElement('li');
                listItem.innerHTML = articleContent;
                articleList.appendChild(listItem);
                articleInput.value = '';            // Clear the input field
            }
        }
    </script>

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
                <p style="color:aliceblue; font-size:12px"> © 2024 H.W.G.Nayananjalee. All Rights Reserved.</p>
            </footer>  

</body>
</html>