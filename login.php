<?php
$pageTitle = "Login to SIWS College | Student Portal";
include 'header.php';

// Login form handling
$errors = [];
$success = false;

// Sample users data (in real application, this would be from database)
$users = [
    'student@siwscollege.edu.in' => [
        'password' => 'student123',
        'name' => 'Aarav Sharma',
        'role' => 'student',
        'course' => 'B.Sc. Computer Science',
        'semester' => '3rd'
    ],
    'faculty@siwscollege.edu.in' => [
        'password' => 'faculty123', 
        'name' => 'Dr. Priya Patel',
        'role' => 'faculty',
        'department' => 'Computer Science'
    ],
    'admin@siwscollege.edu.in' => [
        'password' => 'admin123',
        'name' => 'Admin User',
        'role' => 'admin'
    ]
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = trim($_POST['role'] ?? '');
    
    // Validation
    if (empty($email)) $errors[] = "Email is required";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
    if (empty($password)) $errors[] = "Password is required";
    if (empty($role)) $errors[] = "Please select your role";
    
    if (empty($errors)) {
        // Check if user exists and password matches
        if (isset($users[$email]) && $users[$email]['password'] === $password) {
            $user = $users[$email];
            
            // Check role match
            if ($user['role'] === $role) {
                $success = true;
                // In real application, you would set session here
            } else {
                $errors[] = "Invalid role selection for this email";
            }
        } else {
            $errors[] = "Invalid email or password";
        }
    }
}
?>

<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(135deg, #667eea, #764ba2);">
    <div class="hero-content">
        <h1>Welcome Back</h1>
        <p>Access your SIWS College account and manage your academic journey</p>
    </div>
</section>

<main class="main-content">
    <div style="max-width: 500px; margin: 0 auto;">
        <!-- Login Form -->
        <div style="animation: fadeInUp 1s ease;">
            <?php if ($success): ?>
            <?php
                $user = $users[$_POST['email']];
                $welcomeMessage = "Welcome back, " . $user['name'] . "!";
                if ($user['role'] === 'student') {
                    $welcomeMessage .= " You are logged in as a " . $user['semester'] . " semester student in " . $user['course'];
                } elseif ($user['role'] === 'faculty') {
                    $welcomeMessage .= " You are logged in as faculty member in " . $user['department'] . " department";
                } else {
                    $welcomeMessage .= " You are logged in as administrator";
                }
            ?>
            <div style="
                background: linear-gradient(135deg, #4ecdc4, #44a08d);
                color: white;
                padding: 3rem;
                border-radius: 20px;
                text-align: center;
                animation: fadeInUp 0.5s ease;
            ">
                <div style="font-size: 4rem; margin-bottom: 1rem;">🎉</div>
                <h2 style="margin-bottom: 1rem;">Login Successful!</h2>
                <p style="font-size: 1.1rem; margin-bottom: 2rem; line-height: 1.6;">
                    <?php echo $welcomeMessage; ?>
                </p>
                
                <div style="background: rgba(255,255,255,0.2); padding: 1.5rem; border-radius: 15px; margin-bottom: 2rem;">
                    <h3 style="margin-bottom: 1rem;">Quick Actions</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 1rem;">
                        <?php if ($user['role'] === 'student'): ?>
                        <div style="text-align: center;">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">📚</div>
                            <div>My Courses</div>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">📊</div>
                            <div>Grades</div>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">💳</div>
                            <div>Fees</div>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">📅</div>
                            <div>Schedule</div>
                        </div>
                        <?php elseif ($user['role'] === 'faculty'): ?>
                        <div style="text-align: center;">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">👨‍🏫</div>
                            <div>My Classes</div>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">📝</div>
                            <div>Attendance</div>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">📈</div>
                            <div>Grades</div>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">🔬</div>
                            <div>Research</div>
                        </div>
                        <?php else: ?>
                        <div style="text-align: center;">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">👥</div>
                            <div>Students</div>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">🏫</div>
                            <div>Faculty</div>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">📊</div>
                            <div>Reports</div>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">⚙️</div>
                            <div>Settings</div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <a href="index.php" style="
                        display: inline-block;
                        padding: 12px 30px;
                        background: white;
                        color: #4ecdc4;
                        text-decoration: none;
                        border-radius: 25px;
                        font-weight: bold;
                        transition: all 0.3s ease;
                    " onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                        Go to Dashboard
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
                        transition: all 0.3s ease;
                    " onmouseover="this.style.background='white';this.style.color='#4ecdc4'" onmouseout="this.style.background='transparent';this.style.color='white'">
                        Browse Courses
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
                <strong>❌ Login Failed:</strong>
                <ul style="margin: 0.5rem 0 0 1rem;">
                    <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
            
            <!-- Demo Accounts Info -->
            <div style="
                background: linear-gradient(135deg, #ffd89b, #19547b);
                color: white;
                padding: 1.5rem;
                border-radius: 15px;
                margin-bottom: 2rem;
                animation: fadeInUp 0.5s ease 0.2s both;
            ">
                <h3 style="margin-bottom: 1rem; text-align: center;">🔐 Demo Accounts</h3>
                <div style="font-size: 0.9rem; line-height: 1.6;">
                    <strong>Student:</strong> student@siwscollege.edu.in / student123<br>
                    <strong>Faculty:</strong> faculty@siwscollege.edu.in / faculty123<br>
                    <strong>Admin:</strong> admin@siwscollege.edu.in / admin123
                </div>
            </div>
            
            <form method="POST" action="" style="
                background: white;
                padding: 2.5rem;
                border-radius: 20px;
                box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            ">
                <h2 style="color: #2c3e50; margin-bottom: 2rem; text-align: center; font-size: 2rem;">Login to Your Account</h2>
                
                <!-- Role Selection -->
                <div style="margin-bottom: 2rem;">
                    <label style="display: block; margin-bottom: 1rem; font-weight: 600; color: #2c3e50; text-align: center;">Select Your Role *</label>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
                        <label style="
                            display: flex;
                            flex-direction: column;
                            align-items: center;
                            padding: 1.5rem 1rem;
                            border: 2px solid #e9ecef;
                            border-radius: 15px;
                            cursor: pointer;
                            transition: all 0.3s ease;
                            text-align: center;
                        " onmouseover="this.style.borderColor='#667eea';this.style.transform='translateY(-5px)'" 
                           onmouseout="this.style.borderColor='#e9ecef';this.style.transform='translateY(0)'">
                            <input type="radio" name="role" value="student" style="display: none;" 
                                   <?php echo ($_POST['role'] ?? '') == 'student' ? 'checked' : ''; ?>>
                            <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🎓</div>
                            <div style="font-weight: 600;">Student</div>
                            <div style="font-size: 0.8rem; color: #666; margin-top: 0.5rem;">Access courses, grades & fees</div>
                        </label>
                        
                        <label style="
                            display: flex;
                            flex-direction: column;
                            align-items: center;
                            padding: 1.5rem 1rem;
                            border: 2px solid #e9ecef;
                            border-radius: 15px;
                            cursor: pointer;
                            transition: all 0.3s ease;
                            text-align: center;
                        " onmouseover="this.style.borderColor='#667eea';this.style.transform='translateY(-5px)'" 
                           onmouseout="this.style.borderColor='#e9ecef';this.style.transform='translateY(0)'">
                            <input type="radio" name="role" value="faculty" style="display: none;"
                                   <?php echo ($_POST['role'] ?? '') == 'faculty' ? 'checked' : ''; ?>>
                            <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">👨‍🏫</div>
                            <div style="font-weight: 600;">Faculty</div>
                            <div style="font-size: 0.8rem; color: #666; margin-top: 0.5rem;">Manage classes & grades</div>
                        </label>
                        
                        <label style="
                            display: flex;
                            flex-direction: column;
                            align-items: center;
                            padding: 1.5rem 1rem;
                            border: 2px solid #e9ecef;
                            border-radius: 15px;
                            cursor: pointer;
                            transition: all 0.3s ease;
                            text-align: center;
                        " onmouseover="this.style.borderColor='#667eea';this.style.transform='translateY(-5px)'" 
                           onmouseout="this.style.borderColor='#e9ecef';this.style.transform='translateY(0)'">
                            <input type="radio" name="role" value="admin" style="display: none;"
                                   <?php echo ($_POST['role'] ?? '') == 'admin' ? 'checked' : ''; ?>>
                            <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">⚙️</div>
                            <div style="font-weight: 600;">Admin</div>
                            <div style="font-size: 0.8rem; color: #666; margin-top: 0.5rem;">Manage college operations</div>
                        </label>
                    </div>
                </div>
                
                <!-- Email -->
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">Email Address *</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                           style="width: 100%; padding: 15px; border: 2px solid #e9ecef; border-radius: 10px; transition: all 0.3s ease; font-size: 1rem;"
                           onfocus="this.style.borderColor='#667eea';this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                           onblur="this.style.borderColor='#e9ecef';this.style.boxShadow='none'"
                           placeholder="Enter your college email"
                           required>
                </div>
                
                <!-- Password -->
                <div style="margin-bottom: 2rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">Password *</label>
                    <input type="password" name="password" 
                           style="width: 100%; padding: 15px; border: 2px solid #e9ecef; border-radius: 10px; transition: all 0.3s ease; font-size: 1rem;"
                           onfocus="this.style.borderColor='#667eea';this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                           onblur="this.style.borderColor='#e9ecef';this.style.boxShadow='none'"
                           placeholder="Enter your password"
                           required>
                </div>
                
                <!-- Remember Me & Forgot Password -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="remember" style="transform: scale(1.2);">
                        <span style="color: #666;">Remember me</span>
                    </label>
                    <a href="#" style="color: #667eea; text-decoration: none; font-weight: 500; transition: color 0.3s ease;"
                       onmouseover="this.style.color='#764ba2'" onmouseout="this.style.color='#667eea'">
                        Forgot Password?
                    </a>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" style="
                    width: 100%;
                    padding: 15px;
                    background: linear-gradient(135deg, #667eea, #764ba2);
                    color: white;
                    border: none;
                    border-radius: 10px;
                    font-size: 1.1rem;
                    font-weight: bold;
                    cursor: pointer;
                    transition: all 0.3s ease;
                    position: relative;
                    overflow: hidden;
                " onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 20px rgba(102, 126, 234, 0.4)'"
                   onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                    Sign In to Account
                </button>
                
                <!-- Register Link -->
                <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #e9ecef;">
                    <p style="color: #666;">
                        Don't have an account? 
                        <a href="register.php" style="color: #667eea; text-decoration: none; font-weight: 600; transition: color 0.3s ease;"
                           onmouseover="this.style.color='#764ba2'" onmouseout="this.style.color='#667eea'">
                            Apply for Admission
                        </a>
                    </p>
                </div>
            </form>
            <?php endif; ?>
        </div>
        
        <!-- Security Features -->
        <div style="
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 2rem;
            border-radius: 20px;
            margin-top: 3rem;
            animation: fadeInUp 1s ease 0.5s both;
        ">
            <h3 style="text-align: center; margin-bottom: 1.5rem; font-size: 1.3rem;">🔒 Secure Login Features</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; text-align: center;">
                <div>
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">🛡️</div>
                    <div style="font-size: 0.9rem;">SSL Encrypted</div>
                </div>
                <div>
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">📧</div>
                    <div style="font-size: 0.9rem;">Email Verification</div>
                </div>
                <div>
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">🔐</div>
                    <div style="font-size: 0.9rem;">Secure Passwords</div>
                </div>
                <div>
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">👁️</div>
                    <div style="font-size: 0.9rem;">Activity Monitoring</div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>