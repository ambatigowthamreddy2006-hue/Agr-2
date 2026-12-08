<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration | Campus Connect</title>
    <meta name="theme-color" content="#17324d">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=20261208">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
    <main class="page-shell">
        <section class="registration-card">
            <aside class="intro-panel">
                <div class="brand">
                    <span class="brand-mark">CC</span>
                    <span>Campus Connect</span>
                </div>
                <div class="intro-copy">
                    <span class="eyebrow">New student enrollment</span>
                    <h1>Start your learning journey.</h1>
                    <p>Share a few details and take the first step toward a new academic experience.</p>
                </div>
                <div class="progress-card">
                    <span class="progress-label">Application progress</span>
                    <div class="progress-track"><span></span></div>
                    <strong>Personal details</strong>
                </div>
            </aside>

            <div class="form-panel">
                <header class="form-header">
                    <div class="form-heading-row">
                        <div>
                            <span class="step-pill">Step 1 of 1</span>
                            <h2>Student information</h2>
                        </div>
                        <span class="secure-label" title="Your application is handled securely">
                            <span aria-hidden="true">◉</span> Secure application
                        </span>
                    </div>
                    <p class="required-note">Fields marked with <span class="required">*</span> are required.</p>
                </header>

                <form id="registrationForm" action="process.php" method="POST" novalidate>
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="full_name">Full name <span class="required">*</span></label>
                            <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" autocomplete="name">
                            <small class="error" id="nameError"></small>
                        </div>

                        <div class="form-group">
                            <label for="email">Email address <span class="required">*</span></label>
                            <input type="text" id="email" name="email" placeholder="you@example.com" autocomplete="email">
                            <small class="error" id="emailError"></small>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone number <span class="required">*</span></label>
                            <input type="text" id="phone" name="phone" placeholder="10-digit number" autocomplete="tel" inputmode="numeric">
                            <small class="error" id="phoneError"></small>
                        </div>

                        <div class="form-group">
                            <label for="dob">Date of birth <span class="required">*</span></label>
                            <input type="date" id="dob" name="dob" autocomplete="bday">
                            <small class="error" id="dobError"></small>
                        </div>

                        <div class="form-group">
                            <label for="course">Course <span class="required">*</span></label>
                            <select id="course" name="course">
                                <option value="">Select a course</option>
                                <option value="BCA">BCA</option>
                                <option value="B.Sc Computer Science">B.Sc Computer Science</option>
                                <option value="B.Com">B.Com</option>
                                <option value="BBA">BBA</option>
                                <option value="BA">BA</option>
                            </select>
                            <small class="error" id="courseError"></small>
                        </div>

                        <fieldset class="form-group gender-group full-width">
                            <legend>Gender <span class="required">*</span></legend>
                            <div class="radio-group">
                                <label class="radio-label">
                                    <input type="radio" name="gender" value="Male">
                                    <span>Male</span>
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="gender" value="Female">
                                    <span>Female</span>
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="gender" value="Other">
                                    <span>Other</span>
                                </label>
                            </div>
                            <small class="error" id="genderError"></small>
                        </fieldset>

                        <div class="form-group full-width">
                            <label for="address">Address <span class="required">*</span></label>
                            <textarea id="address" name="address" rows="3" placeholder="Enter your complete address" autocomplete="street-address"></textarea>
                            <small class="error" id="addressError"></small>
                        </div>
                    </div>

                    <div class="form-actions">
                        <p id="formNote" class="form-note"><span>!</span> Please review your details before submitting.</p>
                        <button type="submit" class="btn-submit">Submit registration <span aria-hidden="true">→</span></button>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <script src="script.js?v=20261208"></script>
</body>
</html>