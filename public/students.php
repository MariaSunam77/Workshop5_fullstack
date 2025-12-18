<?php include '../includes/header.php'; ?>

<p id="std_list">Students List</p>

<?php
$studentsFile = '../includes/students.txt';

//using custom function
function formatName($name) {
    return ucwords(strtolower(trim($name)));
}

function cleanSkills($string) {
    return array_filter(array_map('trim', explode(',', $string)));
}

//Display Student
if (!file_exists($studentsFile)) {
    echo "<p>No students found.</p>";
} else {
    $lines = file($studentsFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    if (!$lines) {
        echo "<p>No students found.</p>";
    } else {
        echo "<ul>";
        foreach ($lines as $line) {
            list($name, $email, $skillsStr) = explode('|', $line);
            $name = formatName($name);
            $skills = cleanSkills($skillsStr);

            echo "<li>";
            echo "<strong>Name:</strong> $name <br>";
            echo "<strong>Email:</strong> $email <br>";
           echo "<strong>Skills:</strong> " . implode(", ", $skills);

            echo "</li><hr>";
        }
        echo "</ul>";
    }
}
?>

<?php include '../includes/footer.php'; ?>
