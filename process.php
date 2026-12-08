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
    <link rel="stylesheet" href="style.css?v=20261208">
</head>
<body>
    <main class="page-shell result-shell">
        <section class="container result-card">
            <div class="brand brand-dark">
                <span class="brand-mark">CC</span>
                <span>Campus Connect</span>
            </div>

            <?php if (!empty($errors)) { ?>
                <div class="error-box">
                    <h2>Submission needs attention</h2>
                    <p>Please fix the following details:</p>
                    <ul>
                        <?php foreach ($errors as $error) { ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } else { ?>
                <div class="success-heading">
                    <span class="success-icon" aria-hidden="true">✓</span>
                    <h2>Registration successful!</h2>
                    <p class="success-msg">Your student details have been submitted.</p>
                </div>

                <dl class="result-table">
                    <div><dt>Full name</dt><dd><?php echo htmlspecialchars($full_name); ?></dd></div>
                    <div><dt>Email address</dt><dd><?php echo htmlspecialchars($email); ?></dd></div>
                    <div><dt>Phone number</dt><dd><?php echo htmlspecialchars($phone); ?></dd></div>
                    <div><dt>Date of birth</dt><dd><?php echo htmlspecialchars($dob); ?></dd></div>
                    <div><dt>Gender</dt><dd><?php echo htmlspecialchars($gender); ?></dd></div>
                    <div><dt>Course</dt><dd><?php echo htmlspecialchars($course); ?></dd></div>
                    <div><dt>Address</dt><dd><?php echo nl2br(htmlspecialchars($address)); ?></dd></div>
                </dl>
            <?php } ?>

            <div class="back-link">
                <a href="index.php" class="btn-back"><span aria-hidden="true">←</span> Back to form</a>
            </div>
        </section>
    </main>
</body>
</html>