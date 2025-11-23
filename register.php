<?php
$pageTitle = "Register at SIWS College | Student Registration";
include 'header.php';

// Registration form handling
$errors = [];
$success = false;
$formData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data
    $formData = [
        'fullname' => trim($_POST['fullname'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'course' => trim($_POST['course'] ?? ''),
        'gender' => trim($_POST['gender'] ?? ''),
        'dob' => trim($_POST['dob'] ?? ''),
        'address' => trim($_POST['address'] ?? ''),
        'city' => trim($_POST['city'] ?? ''),
        'pincode' => trim($_POST['pincode'] ?? ''),
        'father_name' => trim($_POST['father_name'] ?? ''),
        'mother_name' => trim($_POST['mother_name'] ?? ''),
        'qualification' => trim($_POST['qualification'] ?? ''),
        'marks' => trim($_POST['marks'] ?? '')
    ];
    
    // Validation
    if (empty($formData['fullname'])) $errors[] = "Full name is required";
    if (empty($formData['email'])) $errors[] = "Email is required";
    elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
    if (empty($formData['phone'])) $errors[] = "Phone number is required";
    elseif (!preg_match('/^[0-9]{10}$/', $formData['phone'])) $errors[] = "Invalid phone number (10 digits required)";
    if (empty($formData['course'])) $errors[] = "Please select a course";
    if (empty($formData['gender'])) $errors[] = "Please select gender";
    if (empty($formData['dob'])) $errors[] = "Date of birth is required";
    if (empty($formData['qualification'])) $errors[] = "Qualification is required";
    if (empty($formData['marks'])) $errors[] = "Marks percentage is required";
    
    if (empty($errors)) {
        $success = true;
        // In real application, you would save to database here
    }
}
?>

<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(135deg, #4ecdc4, #44a08d);">
    <div class="hero-content">
        <h1>Student Registration</h1>
        <p>Begin your journey with SIWS College - Apply for admission today!</p>
    </div>
</section>

<main class="main-content">
    <div style="max-width: 1000px; margin: 0 auto;">
        <!-- Registration Form -->
        <div style="animation: fadeInUp 1s ease;">
            <?php if ($success): ?>
            <div style="
                background: linear-gradient(135deg, #4ecdc4, #44a08d);
                color: white;
                padding: 2rem;
                border-radius: 15px;
                margin-bottom: 2rem;
                text-align: center;
                animation: fadeInUp 0.5s ease;
            ">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🎉</div>
                <h2 style="margin-bottom: 1rem;">Registration Successful!</h2>
                <p style="font-size: 1.1rem; margin-bottom: 1.5rem;">
                    Thank you <strong><?php echo htmlspecialchars($formData['fullname']); ?></strong> for registering with SIWS College.
                </p>
                <div style="background: rgba(255,255,255,0.2); padding: 1.5rem; border-radius: 10px; margin-bottom: 1.5rem;">
                    <strong>Application Details:</strong><br>
                    Course: <?php echo htmlspecialchars($formData['course']); ?><br>
                    Email: <?php echo htmlspecialchars($formData['email']); ?><br>
                    Application ID: SIWS<?php echo rand(100000, 999999); ?>
                </div>
                <p>Our admission team will contact you within 24 hours for further process.</p>
                <div style="margin-top: 2rem;">
                    <a href="index.php" style="
                        display: inline-block;
                        padding: 12px 30px;
                        background: white;
                        color: #4ecdc4;
                        text-decoration: none;
                        border-radius: 25px;
                        font-weight: bold;
                        margin: 0 10px;
                        transition: all 0.3s ease;
                    " onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                        Go to Home
                    </a>
                    <a href="courses.php" style="
                        display: inline-block;
                        padding: 12px 30px;
                        background: transparent;
                        color: white;
                        text-decoration: none;
                        border: 2px solid white;
                        border-radius: 25px;
                        font-weight: bold;
                        margin: 0 10px;
                        transition: all 0.3s ease;
                    " onmouseover="this.style.background='white';this.style.color='#4ecdc4'" onmouseout="this.style.background='transparent';this.style.color='white'">
                        View Courses
                    </a>
                </div>
            </div>
            <?php else: ?>
            
            <?php if (!empty($errors)): ?>
            <div style="
                background: linear-gradient(135deg, #ff6b6b, #ff8e53);
                color: white;
                padding: 1.5rem;
                border-radius: 10px;
                margin-bottom: 2rem;
                animation: fadeInUp 0.5s ease;
            ">
                <strong>❌ Please correct the following errors:</strong>
                <ul style="margin: 0.5rem 0 0 1rem;">
                    <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="" style="
                background: white;
                padding: 2rem;
                border-radius: 20px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            ">
                <h2 style="color: #2c3e50; margin-bottom: 2rem; text-align: center; font-size: 2rem;">Admission Application Form</h2>
                
                <!-- Personal Information -->
                <fieldset style="border: 2px solid #e9ecef; border-radius: 15px; padding: 2rem; margin-bottom: 2rem;">
                    <legend style="font-weight: bold; color: #667eea; padding: 0 1rem; font-size: 1.2rem;">📝 Personal Information</legend>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">Full Name *</label>
                            <input type="text" name="fullname" value="<?php echo htmlspecialchars($formData['fullname'] ?? ''); ?>" 
                                   style="width: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 10px; transition: all 0.3s ease;"
                                   onfocus="this.style.borderColor='#667eea';this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                   onblur="this.style.borderColor='#e9ecef';this.style.boxShadow='none'"
                                   required>
                        </div>
                        
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">Email Address *</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($formData['email'] ?? ''); ?>"
                                   style="width: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 10px; transition: all 0.3s ease;"
                                   onfocus="this.style.borderColor='#667eea';this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                   onblur="this.style.borderColor='#e9ecef';this.style.boxShadow='none'"
                                   required>
                        </div>
                        
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">Phone Number *</label>
                            <input type="tel" name="phone" value="<?php echo htmlspecialchars($formData['phone'] ?? ''); ?>"
                                   style="width: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 10px; transition: all 0.3s ease;"
                                   onfocus="this.style.borderColor='#667eea';this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                   onblur="this.style.borderColor='#e9ecef';this.style.boxShadow='none'"
                                   pattern="[0-9]{10}" title="10 digit phone number"
                                   required>
                        </div>
                        
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">Date of Birth *</label>
                            <input type="date" name="dob" value="<?php echo htmlspecialchars($formData['dob'] ?? ''); ?>"
                                   style="width: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 10px; transition: all 0.3s ease;"
                                   onfocus="this.style.borderColor='#667eea';this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                   onblur="this.style.borderColor='#e9ecef';this.style.boxShadow='none'"
                                   required>
                        </div>
                        
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">Gender *</label>
                            <select name="gender" 
                                    style="width: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 10px; transition: all 0.3s ease;"
                                    onfocus="this.style.borderColor='#667eea';this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                    onblur="this.style.borderColor='#e9ecef';this.style.boxShadow='none'"
                                    required>
                                <option value="">Select Gender</option>
                                <option value="Male" <?php echo ($formData['gender'] ?? '') == 'Male' ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo ($formData['gender'] ?? '') == 'Female' ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo ($formData['gender'] ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                    </div>
                </fieldset>
                
                <!-- Course Selection -->
                <fieldset style="border: 2px solid #e9ecef; border-radius: 15px; padding: 2rem; margin-bottom: 2rem;">
                    <legend style="font-weight: bold; color: #667eea; padding: 0 1rem; font-size: 1.2rem;">🎓 Course Selection</legend>
                    
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">Select Course *</label>
                        <select name="course" 
                                style="width: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 10px; transition: all 0.3s ease;"
                                onfocus="this.style.borderColor='#667eea';this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                onblur="this.style.borderColor='#e9ecef';this.style.boxShadow='none'"
                                required>
                            <option value="">Select Your Preferred Course</option>
                            <optgroup label="Undergraduate Programs">
                                <option value="B.Sc. Computer Science" <?php echo ($formData['course'] ?? '') == 'B.Sc. Computer Science' ? 'selected' : ''; ?>>B.Sc. Computer Science</option>
                                <option value="B.Sc. Information Technology" <?php echo ($formData['course'] ?? '') == 'B.Sc. Information Technology' ? 'selected' : ''; ?>>B.Sc. Information Technology</option>
                                <option value="B.Com" <?php echo ($formData['course'] ?? '') == 'B.Com' ? 'selected' : ''; ?>>B.Com</option>
                                <option value="B.A. English" <?php echo ($formData['course'] ?? '') == 'B.A. English' ? 'selected' : ''; ?>>B.A. English</option>
                                <option value="B.B.A" <?php echo ($formData['course'] ?? '') == 'B.B.A' ? 'selected' : ''; ?>>B.B.A</option>
                            </optgroup>
                            <optgroup label="Postgraduate Programs">
                                <option value="M.Sc. Computer Science" <?php echo ($formData['course'] ?? '') == 'M.Sc. Computer Science' ? 'selected' : ''; ?>>M.Sc. Computer Science</option>
                                <option value="M.Com" <?php echo ($formData['course'] ?? '') == 'M.Com' ? 'selected' : ''; ?>>M.Com</option>
                                <option value="M.B.A" <?php echo ($formData['course'] ?? '') == 'M.B.A' ? 'selected' : ''; ?>>M.B.A</option>
                            </optgroup>
                        </select>
                    </div>
                </fieldset>
                
                <!-- Educational Background -->
                <fieldset style="border: 2px solid #e9ecef; border-radius: 15px; padding: 2rem; margin-bottom: 2rem;">
                    <legend style="font-weight: bold; color: #667eea; padding: 0 1rem; font-size: 1.2rem;">📚 Educational Background</legend>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">Highest Qualification *</label>
                            <select name="qualification" 
                                    style="width: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 10px; transition: all 0.3s ease;"
                                    onfocus="this.style.borderColor='#667eea';this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                    onblur="this.style.borderColor='#e9ecef';this.style.boxShadow='none'"
                                    required>
                                <option value="">Select Qualification</option>
                                <option value="10+2" <?php echo ($formData['qualification'] ?? '') == '10+2' ? 'selected' : ''; ?>>10+2 / Intermediate</option>
                                <option value="Diploma" <?php echo ($formData['qualification'] ?? '') == 'Diploma' ? 'selected' : ''; ?>>Diploma</option>
                                <option value="Bachelor's Degree" <?php echo ($formData['qualification'] ?? '') == 'Bachelor\'s Degree' ? 'selected' : ''; ?>>Bachelor's Degree</option>
                                <option value="Master's Degree" <?php echo ($formData['qualification'] ?? '') == 'Master\'s Degree' ? 'selected' : ''; ?>>Master's Degree</option>
                            </select>
                        </div>
                        
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">Marks Percentage *</label>
                            <input type="number" name="marks" value="<?php echo htmlspecialchars($formData['marks'] ?? ''); ?>"
                                   style="width: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 10px; transition: all 0.3s ease;"
                                   onfocus="this.style.borderColor='#667eea';this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                   onblur="this.style.borderColor='#e9ecef';this.style.boxShadow='none'"
                                   min="0" max="100" step="0.01" placeholder="e.g., 85.50"
                                   required>
                        </div>
                    </div>
                </fieldset>
                
                <!-- Address Information -->
                <fieldset style="border: 2px solid #e9ecef; border-radius: 15px; padding: 2rem; margin-bottom: 2rem;">
                    <legend style="font-weight: bold; color: #667eea; padding: 0 1rem; font-size: 1.2rem;">🏠 Address Information</legend>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">Full Address</label>
                        <textarea name="address" rows="3" 
                                  style="width: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 10px; transition: all 0.3s ease; resize: vertical;"
                                  onfocus="this.style.borderColor='#667eea';this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                  onblur="this.style.borderColor='#e9ecef';this.style.boxShadow='none'"
                                  placeholder="Enter your complete address"><?php echo htmlspecialchars($formData['address'] ?? ''); ?></textarea>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">City</label>
                            <input type="text" name="city" value="<?php echo htmlspecialchars($formData['city'] ?? ''); ?>"
                                   style="width: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 10px; transition: all 0.3s ease;"
                                   onfocus="this.style.borderColor='#667eea';this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                   onblur="this.style.borderColor='#e9ecef';this.style.boxShadow='none'">
                        </div>
                        
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">Pincode</label>
                            <input type="text" name="pincode" value="<?php echo htmlspecialchars($formData['pincode'] ?? ''); ?>"
                                   style="width: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 10px; transition: all 0.3s ease;"
                                   onfocus="this.style.borderColor='#667eea';this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                   onblur="this.style.borderColor='#e9ecef';this.style.boxShadow='none'">
                        </div>
                    </div>
                </fieldset>
                
                <!-- Parent/Guardian Information -->
                <fieldset style="border: 2px solid #e9ecef; border-radius: 15px; padding: 2rem; margin-bottom: 2rem;">
                    <legend style="font-weight: bold; color: #667eea; padding: 0 1rem; font-size: 1.2rem;">👨‍👩‍👧‍👦 Parent/Guardian Information</legend>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">Father's Name</label>
                            <input type="text" name="father_name" value="<?php echo htmlspecialchars($formData['father_name'] ?? ''); ?>"
                                   style="width: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 10px; transition: all 0.3s ease;"
                                   onfocus="this.style.borderColor='#667eea';this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                   onblur="this.style.borderColor='#e9ecef';this.style.boxShadow='none'">
                        </div>
                        
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">Mother's Name</label>
                            <input type="text" name="mother_name" value="<?php echo htmlspecialchars($formData['mother_name'] ?? ''); ?>"
                                   style="width: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 10px; transition: all 0.3s ease;"
                                   onfocus="this.style.borderColor='#667eea';this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                   onblur="this.style.borderColor='#e9ecef';this.style.boxShadow='none'">
                        </div>
                    </div>
                </fieldset>
                
                <!-- Submit Button -->
                <div style="text-align: center;">
                    <button type="submit" style="
                        padding: 15px 50px;
                        background: linear-gradient(135deg, #4ecdc4, #44a08d);
                        color: white;
                        border: none;
                        border-radius: 25px;
                        font-size: 1.2rem;
                        font-weight: bold;
                        cursor: pointer;
                        transition: all 0.3s ease;
                        position: relative;
                        overflow: hidden;
                    " onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 10px 20px rgba(78, 205, 196, 0.4)'"
                       onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                        Submit Application
                    </button>
                    
                    <p style="color: #666; margin-top: 1rem; font-size: 0.9rem;">
                        By submitting this form, you agree to our <a href="#" style="color: #667eea;">Terms and Conditions</a> 
                        and <a href="#" style="color: #667eea;">Privacy Policy</a>
                    </p>
                </div>
            </form>
            <?php endif; ?>
        </div>
        
        <!-- Additional Information -->
        <div style="
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 2rem;
            border-radius: 20px;
            margin-top: 3rem;
            animation: fadeInUp 1s ease 0.5s both;
        ">
            <h3 style="text-align: center; margin-bottom: 1.5rem; font-size: 1.5rem;">📋 Required Documents for Admission</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; text-align: center;">
                <div>
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">📄</div>
                    <div>10th & 12th Marksheets</div>
                </div>
                <div>
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">🆔</div>
                    <div>Aadhaar Card</div>
                </div>
                <div>
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">🏠</div>
                    <div>Domicile Certificate</div>
                </div>
                <div>
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">📸</div>
                    <div>Passport Photos</div>
                </div>
                <div>
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">🎓</div>
                    <div>Transfer Certificate</div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>