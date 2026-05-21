<DOCUMENT filename="display.php">
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $name_output = empty($name) ? "Name is required!" : "Your name is: " . htmlspecialchars($name);
    
    $age = $_POST['age'] ?? '';
    $age_output = empty($age) ? "Age is required!" : "Your age is: " . htmlspecialchars($age);
    
    $gender = $_POST['gender'] ?? '';
    $gender_output = empty($gender) ? "Gender is required!" : "Your gender is: " . htmlspecialchars($gender);
    
    $email = $_POST['email'] ?? '';
    $email_output = empty($email) ? "Email is required!" : "Your email is: " . htmlspecialchars($email);
    
    $course = $_POST['course'] ?? '';
    $course_output = empty($course) ? "Course is required!" : "Your course is: " . htmlspecialchars($course);

    echo '<table border="1" cellpadding="5">';
    echo '<tr><th>Info</th><th>Value/Status</th></tr>';
    echo '<tr><td>Name</td><td>' . $name_output . '</td></tr>';
    echo '<tr><td>Age</td><td>' . $age_output . '</td></tr>';
    echo '<tr><td>Gender</td><td>' . $gender_output . '</td></tr>';
    echo '<tr><td>Email</td><td>' . $email_output . '</td></tr>';
    echo '<tr><td>Course</td><td>' . $course_output . '</td></tr>';
    echo '</table>';
}
?>
</DOCUMENT>