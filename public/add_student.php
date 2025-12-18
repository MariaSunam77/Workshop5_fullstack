<?php include '../includes/header.php' ;?>
<?php
$errors = [];
$name = $email =$skills = "";

//this is json setup
$usersFile = "users.json";

//saving in students.txt file
$studentsFile="../includes/students.txt";

// when json isnt there create empty array
if (!file_exists($usersFile)) {
    file_put_contents($usersFile, "[]");
}

// convert json data to array
$usersData = json_decode(file_get_contents($usersFile), true);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // for name
    if (empty($_POST["name"])) {
        $errors['name'] = "Name is required";
    } else {
        $name = $_POST["name"];
    }

    // for Email
    if (empty($_POST["email"])) {
        $errors['email'] = "Email is required";
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format";
    } else {
        $email = $_POST["email"];
    }

    // for skills 
     if (empty($_POST["skills"])) {
        $errors['skills'] = "Skills is required";
    } else {
        $skills = $_POST["skills"];
    }


    // save user info 
    if (empty($errors)) {
    	try{
    		$skillsArray=explode(",",$skills);
        // Store password as plain text (since you requested visible password)
        $newUser = [
            "name" => $name,
            "email" => $email,
            "skills" => $skillsArray
        ];

        // add the new user to the same list
        $usersData[] = $newUser;

        //save updted array to jaon 
         file_put_contents($usersFile, json_encode($usersData, JSON_PRETTY_PRINT));



        // save updated array back to JSON file
        $saved = file_put_contents($usersFile, json_encode($usersData, JSON_PRETTY_PRINT));

        // ADDITION: save to students.txt
            /*$studentData = "Name: $name | Email: $email | Skills: " . implode(", ", $skillsArray) . PHP_EOL;
            file_put_contents($studentsFile, $studentData, FILE_APPEND);*/

$studentData = "$name|$email|" . implode(",", $skillsArray) . PHP_EOL;
file_put_contents($studentsFile, $studentData, FILE_APPEND);

// Redirect to students list
header("Location: students.php");
exit;

            header("Location: students.php");
            exit;

        } catch (Exception $e) {
            echo "<div style='color:red;'>Error: " . $e->getMessage() . "</div>";
        }
        
    }
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Form</title>
    <style>
        .error { color: red; }
        .field { margin-bottom: 15px; }
    </style>
</head>
<body>



<form class="form_std" method="POST" action="">
    <p id="register">Registration Form</p>
    <div class="field">
        <label>Name:</label><br>
        <input type="text" name="name" value="<?= $name ?>" required>
        <?php if (isset($errors['name'])): ?>
            <span class="error"><?= $errors['name'] ?></span>
        <?php endif; ?>
    </div>

    <div class="field">
        <label>Email:</label><br>
        <input type="email" name="email" value="<?= $email ?>" required>
        <?php if (isset($errors['email'])): ?>
            <span class="error"><?= $errors['email'] ?></span>
        <?php endif; ?>
    </div>

      <div class="field">
        <label>Skills:</label><br>
        <input type="text" name="skills" value="<?= $skills ?>" required>
        <?php if (isset($errors['skills'])): ?>
            <span class="error"><?= $errors['skills'] ?></span>
        <?php endif; ?>
    </div>





    <button class="btn_sub"type="submit">Submit</button>

</form>

</body>
</html>
<?php include '../includes/footer.php';?>
