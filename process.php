<?php
// process.php - Receives form data, validates it, and displays the result

// Check if the form was submitted using POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get the submitted form data and remove extra spaces
    $full_name = trim($_POST["full_name"]);
    $email     = trim($_POST["email"]);
    $phone     = trim($_POST["phone"]);
    $dob       = trim($_POST["dob"]);
    $gender    = isset($_POST["gender"]) ? trim($_POST["gender"]) : "";
    $course    = trim($_POST["course"]);
    $address   = trim($_POST["address"]);

    // Server-side validation
    $errors = array();

    // Check required fields
    if ($full_name == "") {
        $errors[] = "Full name is required.";
    }

    if ($email == "") {
        $errors[] = "Email address is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Check if email format is valid
        $errors[] = "Please enter a valid email address.";
    }

    if ($phone == "") {
        $errors[] = "Phone number is required.";
    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        // Check if phone number contains exactly 10 digits
        $errors[] = "Phone number must contain exactly 10 digits.";
    }

    if ($dob == "") {
        $errors[] = "Date of birth is required.";
    }

    if ($gender == "") {
        $errors[] = "Gender is required.";
    }

    if ($course == "") {
        $errors[] = "Course is required.";
    }

    if ($address == "") {
        $errors[] = "Address is required.";
    }

} else {
    // If the page is opened directly without submitting the form
    $errors = array();
    $errors[] = "Please submit the registration form first.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h1>Student Registration Form</h1>

        <?php if (!empty($errors)) { ?>
            <!-- Show error messages if validation fails -->
            <div class="error-box">
                <h2>Submission Error</h2>
                <p>Please fix the following errors:</p>
                <ul>
                    <?php foreach ($errors as $error) { ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php } ?>
                </ul>
            </div>

        <?php } else { ?>
            <!-- Show submitted details if validation passes -->
            <div class="result-card">
                <h2>Registration Successful!</h2>
                <p class="success-msg">The following details were submitted:</p>

                <table class="result-table">
                    <tr>
                        <th>Full Name</th>
                        <td><?php echo htmlspecialchars($full_name); ?></td>
                    </tr>
                    <tr>
                        <th>Email Address</th>
                        <td><?php echo htmlspecialchars($email); ?></td>
                    </tr>
                    <tr>
                        <th>Phone Number</th>
                        <td><?php echo htmlspecialchars($phone); ?></td>
                    </tr>
                    <tr>
                        <th>Date of Birth</th>
                        <td><?php echo htmlspecialchars($dob); ?></td>
                    </tr>
                    <tr>
                        <th>Gender</th>
                        <td><?php echo htmlspecialchars($gender); ?></td>
                    </tr>
                    <tr>
                        <th>Course</th>
                        <td><?php echo htmlspecialchars($course); ?></td>
                    </tr>
                    <tr>
                        <th>Address</th>
                        <td><?php echo nl2br(htmlspecialchars($address)); ?></td>
                    </tr>
                </table>
            </div>
        <?php } ?>

        <div class="back-link">
            <a href="index.php" class="btn-back">Go Back to Form</a>
        </div>
    </div>

</body>
</html>