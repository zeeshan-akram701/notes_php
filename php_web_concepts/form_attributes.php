<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="post">
        <label for="name">name:</label><br>
        <input type="text" name="name"><br>
        <label for="name">email:</label><br>
        <input type="email" name="email"><br>
        <label for="name">gender:</label>
        <br>male
        <input type="radio" name="gender" value="male">female
        <input type="radio" name="gender" value="female">
        <input type="submit" name="submit">    
    </form>

    <?php
    $name=$email=$gender="";
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $name=$_POST["name"];
        $email=$_POST["email"];
        $gender=$_POST["gender"];
    }
    echo "<h2>your values are :</h2>";
        echo "<br>";
    echo $name;
    echo "<br>";
    echo $email;
    echo "<br>";
    echo $gender;


    ?>
</body>
</html>