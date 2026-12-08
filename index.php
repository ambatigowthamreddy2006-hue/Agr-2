<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
    <link rel="stylesheet" href="style.css">
    <!-- jQuery CDN (required for the jQuery feature in script.js) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

    <div class="container">
        <h1>Student Registration Form</h1>
        <p class="subtitle">Please fill in your details to register.</p>

        <!-- Registration form: sends data to process.php using POST -->
        <form id="registrationForm" action="process.php" method="POST" novalidate>

            <!-- Full Name -->
            <div class="form-group">
                <label for="full_name">Full Name <span class="required">*</span></label>
                <input type="text" id="full_name" name="full_name" placeholder="Enter your full name">
                <small class="error" id="nameError"></small>
            </div>

            <!-- Email Address -->
            <div class="form-group">
                <label for="email">Email Address <span class="required">*</span></label>
                <input type="text" id="email" name="email" placeholder="Enter your email address">
                <small class="error" id="emailError"></small>
            </div>

            <!-- Phone Number -->
            <div class="form-group">
                <label for="phone">Phone Number <span class="required">*</span></label>
                <input type="text" id="phone" name="phone" placeholder="Enter 10-digit phone number">
                <small class="error" id="phoneError"></small>
            </div>

            <!-- Date of Birth -->
            <div class="form-group">
                <label for="dob">Date of Birth <span class="required">*</span></label>
                <input type="date" id="dob" name="dob">
                <small class="error" id="dobError"></small>
            </div>

            <!-- Gender (Radio Buttons) -->
            <div class="form-group">
                <label>Gender <span class="required">*</span></label>
                <div class="radio-group">
                    <label class="radio-label">
                        <input type="radio" name="gender" value="Male"> Male
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="gender" value="Female"> Female
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="gender" value="Other"> Other
                    </label>
                </div>
                <small class="error" id="genderError"></small>
            </div>

            <!-- Course (Dropdown) -->
            <div class="form-group">
                <label for="course">Course <span class="required">*</span></label>
                <select id="course" name="course">
                    <option value="">-- Select a Course --</option>
                    <option value="BCA">BCA</option>
                    <option value="B.Sc Computer Science">B.Sc Computer Science</option>
                    <option value="B.Com">B.Com</option>
                    <option value="BBA">BBA</option>
                    <option value="BA">BA</option>
                </select>
                <small class="error" id="courseError"></small>
            </div>

            <!-- Address (Textarea) -->
            <div class="form-group">
                <label for="address">Address <span class="required">*</span></label>
                <textarea id="address" name="address" rows="4" placeholder="Enter your address"></textarea>
                <small class="error" id="addressError"></small>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn-submit">Submit Registration</button>
        </form>

        <!-- Small message shown/hidden using jQuery -->
        <p id="formNote" class="form-note">* All fields are mandatory. Please check your details before submitting.</p>
    </div>

    <script src="script.js"></script>
</body>
</html>