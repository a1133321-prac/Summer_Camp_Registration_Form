<!DOCTYPE html>
<html>
<head>
    <title>Summer Camp Registration Form</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<div class="main-container">
    <header class="academy-header">
        <h1>Leadership & Discovery Academy</h1>
        <p>Define Your Future</p>
    </header>

    <div style="padding: 20px 40px;">
        <h2>Program Overview</h2>
        <p>Designed for students aged 14–18, this academy integrates academic excellence with leadership practice.</p>

        <h2>Core Pillars</h2>
        <ol>
            <li>Academic Advancement: Seminars in STEM.</li>
            <li>Character Leadership: Modules for teamwork.</li>
        </ol>

        <div style="text-align: center; margin: 20px 0;">
            <img src="./image/SummerCamp.jpg" alt="show error" style="max-width: 100%; border-radius: 8px;">
        </div>

        <div class="registration-form-container">
            <h3>SIGN UP NOW</h3>
            <form action="result.php" method="POST">
                Name: <input type="text" placeholder="Enter your name" name="Name" required>
                ID: <input type="text" placeholder="Enter your school ID" name="ID" required>

                <div style="margin-bottom: 20px;">
                    Gender: 
                    <input type="radio" name="Gender" value="male"> Male
                    <input type="radio" name="Gender" value="female"> Female
                </div>

                Phone: <input type="text" name="phone" required>

                <div style="margin-bottom: 20px;">
                    Skills:
                    <input type="checkbox" name="Skills[]" value="cooking"> Cooking
                    <input type="checkbox" name="Skills[]" value="tenting"> Tenting
                    <input type="checkbox" name="Skills[]" value="running"> Running
                </div>

                Ranking your expecting group to join:
                <div class="grouping-grid">
                    <div class="group-item">
                        Gryffindor 
                        <select name="EG_Gryffindor">
                            <option value="1" selected>1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                        </select>
                    </div>
                    <div class="group-item">
                        Slytherin 
                        <select name="EG_Slytherin">
                            <option value="1" selected>1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                        </select>
                    </div>
                    <div class="group-item">
                        Ravenclaw 
                        <select name="EG_Ravenclaw">
                            <option value="1" selected>1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                        </select>
                    </div>
                    <div class="group-item">
                        Hufflepuff 
                        <select name="EG_Hufflepuff">
                            <option value="1" selected>1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                        </select>
                    </div>
                </div>

                Mail: <input type="email" name="email" required>
                Questions:<br>
                <textarea name="questions" rows="5"></textarea>

                <div class="button-group">
                    <input type="submit" value="Submit">
                    <input type="reset" value="Reset">
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>