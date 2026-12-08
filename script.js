// ===== jQuery: Highlight input field when the user clicks on it =====
// When a field gets focus, add a highlight class. When it loses focus, remove it.
$(document).ready(function () {
    $("input, select, textarea").focus(function () {
        $(this).addClass("input-highlight");
    });

    $("input, select, textarea").blur(function () {
        $(this).removeClass("input-highlight");
    });
});


// ===== JavaScript: Form validation =====
// This function runs when the form is submitted.
document.getElementById("registrationForm").addEventListener("submit", function (event) {

    // Get form values
    var fullName = document.getElementById("full_name").value.trim();
    var email = document.getElementById("email").value.trim();
    var phone = document.getElementById("phone").value.trim();
    var dob = document.getElementById("dob").value;
    var course = document.getElementById("course").value;
    var address = document.getElementById("address").value.trim();

    // Get gender value (radio button)
    var genderSelected = document.querySelector('input[name="gender"]:checked');
    var gender = "";
    if (genderSelected) {
        gender = genderSelected.value;
    }

    // Clear old error messages
    document.getElementById("nameError").innerHTML = "";
    document.getElementById("emailError").innerHTML = "";
    document.getElementById("phoneError").innerHTML = "";
    document.getElementById("dobError").innerHTML = "";
    document.getElementById("genderError").innerHTML = "";
    document.getElementById("courseError").innerHTML = "";
    document.getElementById("addressError").innerHTML = "";

    var isValid = true;

    // Check Full Name
    if (fullName === "") {
        document.getElementById("nameError").innerHTML = "Full name is required.";
        isValid = false;
    }

    // Check Email (must not be empty and must be valid format)
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email === "") {
        document.getElementById("emailError").innerHTML = "Email address is required.";
        isValid = false;
    } else if (!emailPattern.test(email)) {
        document.getElementById("emailError").innerHTML = "Please enter a valid email address.";
        isValid = false;
    }

    // Check Phone Number (must be exactly 10 digits)
    var phonePattern = /^[0-9]{10}$/;
    if (phone === "") {
        document.getElementById("phoneError").innerHTML = "Phone number is required.";
        isValid = false;
    } else if (!phonePattern.test(phone)) {
        document.getElementById("phoneError").innerHTML = "Phone number must contain exactly 10 digits.";
        isValid = false;
    }

    // Check Date of Birth
    if (dob === "") {
        document.getElementById("dobError").innerHTML = "Date of birth is required.";
        isValid = false;
    }

    // Check Gender
    if (gender === "") {
        document.getElementById("genderError").innerHTML = "Please select your gender.";
        isValid = false;
    }

    // Check Course
    if (course === "") {
        document.getElementById("courseError").innerHTML = "Please select a course.";
        isValid = false;
    }

    // Check Address
    if (address === "") {
        document.getElementById("addressError").innerHTML = "Address is required.";
        isValid = false;
    }

    // If any field is invalid, stop the form from submitting
    if (isValid === false) {
        event.preventDefault();
    }
});