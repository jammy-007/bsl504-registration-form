<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Student Registration Portal | Brindavan College of Engineering</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <div class="brand-badge">BRCE</div>
            <div class="header-text">
                <h1>Brindavan College of Engineering</h1>
                <p>Department of Computer Science &amp; Engineering &bull; VTU Web Technology Lab (BSL504)</p>
            </div>
        </div>
    </header>

    <main class="container main-content">
        <section class="card form-card" aria-labelledby="form-heading">
            <div class="card-header">
                <div>
                    <span class="eyebrow">Academic Year 2026&ndash;27</span>
                    <h2 id="form-heading">Online Student Application &amp; Registration Form</h2>
                    <p class="subtitle">Complete all required fields (<span class="req">*</span>) to register for the technical specialization track.</p>
                </div>
                <button type="button" id="fillSampleBtn" class="btn btn-secondary btn-sm">Fill Sample Data</button>
            </div>

            <!-- Live Completion Progress Bar -->
            <div class="progress-wrapper" aria-label="Form completion progress">
                <div class="progress-meta">
                    <span>Form Completion</span>
                    <strong id="progressText">0%</strong>
                </div>
                <div class="progress-track">
                    <div id="progressBar" class="progress-fill" style="width: 0%;"></div>
                </div>
            </div>

            <form id="registrationForm" action="submit.php" method="POST" novalidate>
                <!-- Section 1: Personal Details -->
                <fieldset class="form-section">
                    <legend>1. Personal Information</legend>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="full_name">Full Name <span class="req">*</span></label>
                            <input type="text" id="full_name" name="full_name" placeholder="e.g., Aaron D" autocomplete="name" required>
                            <small class="error-msg" id="err_full_name"></small>
                        </div>

                        <div class="form-group">
                            <label for="usn">USN / Student ID <span class="req">*</span></label>
                            <input type="text" id="usn" name="usn" placeholder="e.g., 1BO24CS001" maxlength="12" required>
                            <small class="error-msg" id="err_usn"></small>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address <span class="req">*</span></label>
                            <input type="email" id="email" name="email" placeholder="e.g., aaron.d@brindavancollege.edu.in" autocomplete="email" required>
                            <small class="error-msg" id="err_email"></small>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number (10 Digits) <span class="req">*</span></label>
                            <input type="tel" id="phone" name="phone" placeholder="e.g., 9876543210" maxlength="10" autocomplete="tel" required>
                            <small class="error-msg" id="err_phone"></small>
                        </div>

                        <div class="form-group">
                            <label for="dob">Date of Birth <span class="req">*</span></label>
                            <input type="date" id="dob" name="dob" required>
                            <small class="error-msg" id="err_dob"></small>
                        </div>

                        <div class="form-group" id="group_gender">
                            <span class="field-label">Gender <span class="req">*</span></span>
                            <div class="choice-row">
                                <label class="choice-pill">
                                    <input type="radio" name="gender" value="Male" required>
                                    <span>Male</span>
                                </label>
                                <label class="choice-pill">
                                    <input type="radio" name="gender" value="Female">
                                    <span>Female</span>
                                </label>
                                <label class="choice-pill">
                                    <input type="radio" name="gender" value="Other">
                                    <span>Other</span>
                                </label>
                            </div>
                            <small class="error-msg" id="err_gender"></small>
                        </div>
                    </div>
                </fieldset>

                <!-- Section 2: Academic & Track Details -->
                <fieldset class="form-section">
                    <legend>2. Academic &amp; Course Details</legend>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="department">Department / Branch <span class="req">*</span></label>
                            <select id="department" name="department" required>
                                <option value="">-- Select Department --</option>
                                <option value="Computer Science &amp; Engineering">Computer Science &amp; Engineering</option>
                                <option value="Information Science &amp; Engineering">Information Science &amp; Engineering</option>
                                <option value="Artificial Intelligence &amp; Machine Learning">Artificial Intelligence &amp; Machine Learning</option>
                                <option value="Electronics &amp; Communication Engineering">Electronics &amp; Communication Engineering</option>
                                <option value="Mechanical Engineering">Mechanical Engineering</option>
                            </select>
                            <small class="error-msg" id="err_department"></small>
                        </div>

                        <div class="form-group">
                            <label for="semester">Semester <span class="req">*</span></label>
                            <select id="semester" name="semester" required>
                                <option value="">-- Select Semester --</option>
                                <option value="1st Semester">1st Semester</option>
                                <option value="2nd Semester">2nd Semester</option>
                                <option value="3rd Semester">3rd Semester</option>
                                <option value="4th Semester">4th Semester</option>
                                <option value="5th Semester">5th Semester</option>
                                <option value="6th Semester">6th Semester</option>
                                <option value="7th Semester">7th Semester</option>
                                <option value="8th Semester">8th Semester</option>
                            </select>
                            <small class="error-msg" id="err_semester"></small>
                        </div>

                        <div class="form-group full-width">
                            <label for="course_track">Course / Track Applied For <span class="req">*</span></label>
                            <select id="course_track" name="course_track" required>
                                <option value="">-- Choose a Specialization Track --</option>
                                <option value="Full Stack Web Development">Full Stack Web Development</option>
                                <option value="Cloud Computing">Cloud Computing</option>
                                <option value="AI &amp; ML">AI &amp; ML</option>
                                <option value="Cybersecurity">Cybersecurity</option>
                                <option value="Data Science &amp; Analytics">Data Science &amp; Analytics</option>
                            </select>
                            <small class="error-msg" id="err_course_track"></small>
                        </div>

                        <div class="form-group full-width" id="group_skills">
                            <span class="field-label">Technical Skills (Select at least one) <span class="req">*</span></span>
                            <div class="choice-grid">
                                <label class="choice-pill">
                                    <input type="checkbox" name="skills[]" value="HTML/CSS">
                                    <span>HTML/CSS</span>
                                </label>
                                <label class="choice-pill">
                                    <input type="checkbox" name="skills[]" value="JavaScript/jQuery">
                                    <span>JavaScript/jQuery</span>
                                </label>
                                <label class="choice-pill">
                                    <input type="checkbox" name="skills[]" value="PHP">
                                    <span>PHP</span>
                                </label>
                                <label class="choice-pill">
                                    <input type="checkbox" name="skills[]" value="Python">
                                    <span>Python</span>
                                </label>
                                <label class="choice-pill">
                                    <input type="checkbox" name="skills[]" value="SQL">
                                    <span>SQL</span>
                                </label>
                                <label class="choice-pill">
                                    <input type="checkbox" name="skills[]" value="Git">
                                    <span>Git</span>
                                </label>
                            </div>
                            <small class="error-msg" id="err_skills"></small>
                        </div>
                    </div>
                </fieldset>

                <!-- Section 3: Contact Address & Declaration -->
                <fieldset class="form-section">
                    <legend>3. Address &amp; Declaration</legend>
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="address">Residential Address <span class="req">*</span></label>
                            <textarea id="address" name="address" rows="3" placeholder="Enter your complete residential address with city and PIN code" required></textarea>
                            <small class="error-msg" id="err_address"></small>
                        </div>

                        <div class="form-group full-width" id="group_declaration">
                            <label class="declaration-box">
                                <input type="checkbox" id="declaration" name="declaration" value="Agreed" required>
                                <span>I hereby declare that all the information provided above is true and accurate to the best of my knowledge.</span>
                            </label>
                            <small class="error-msg" id="err_declaration"></small>
                        </div>
                    </div>
                </fieldset>

                <div class="form-actions">
                    <button type="reset" id="resetBtn" class="btn btn-outline">Reset Form</button>
                    <button type="submit" id="submitBtn" class="btn btn-primary">Submit Application</button>
                </div>
            </form>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>&copy; 2026 Brindavan College of Engineering &mdash; Dept. of CSE (VTU BSL504 Web Technology Lab)</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="js/script.js"></script>
</body>
</html>
