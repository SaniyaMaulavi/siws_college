<?php
$pageTitle = "Contact SIWS College | Get in Touch";
include 'header.php';

// Form validation and processing
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Validation
    if (empty($name)) $errors[] = "Name is required";
    if (empty($email)) $errors[] = "Email is required";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
    if (empty($phone)) $errors[] = "Phone number is required";
    if (empty($subject)) $errors[] = "Subject is required";
    if (empty($message)) $errors[] = "Message is required";
    
    if (empty($errors)) {
        $success = true;
        // In real application, you would send email here
    }
}
?>

<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(135deg, #a8edea, #fed6e3);">
    <div class="hero-content">
        <h1>Contact Us</h1>
        <p>Get in touch with us for any queries or information</p>
    </div>
</section>

<main class="main-content">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 3rem;">
        <!-- Contact Form -->
        <div style="animation: slideInLeft 1s ease;">
            <h2 class="section-title" style="text-align: left;">Send us a Message</h2>
            
            <?php if ($success): ?>
            <div style="
                background: linear-gradient(135deg, #4ecdc4, #44a08d);
                color: white;
                padding: 1.5rem;
                border-radius: 10px;
                margin-bottom: 2rem;
                text-align: center;
                animation: fadeInUp 0.5s ease;
            ">
                ✅ Thank you! Your message has been sent successfully. We'll get back to you soon.
            </div>
            <?php endif; ?>
            
            <?php if (!empty($errors)): ?>
            <div style="
                background: linear-gradient(135deg, #ff6b6b, #ff8e53);
                color: white;
                padding: 1.5rem;
                border-radius: 10px;
                margin-bottom: 2rem;
                animation: fadeInUp 0.5s ease;
            ">
                ❌ Please correct the following errors:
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
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">Full Name *</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" 
                           style="width: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 10px; transition: all 0.3s ease;"
                           onfocus="this.style.borderColor='#667eea';this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                           onblur="this.style.borderColor='#e9ecef';this.style.boxShadow='none'"
                           required>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">Email Address *</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                           style="width: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 10px; transition: all 0.3s ease;"
                           onfocus="this.style.borderColor='#667eea';this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                           onblur="this.style.borderColor='#e9ecef';this.style.boxShadow='none'"
                           required>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">Phone Number *</label>
                    <input type="tel" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                           style="width: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 10px; transition: all 0.3s ease;"
                           onfocus="this.style.borderColor='#667eea';this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                           onblur="this.style.borderColor='#e9ecef';this.style.boxShadow='none'"
                           required>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">Subject *</label>
                    <select name="subject" 
                            style="width: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 10px; transition: all 0.3s ease;"
                            onfocus="this.style.borderColor='#667eea';this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                            onblur="this.style.borderColor='#e9ecef';this.style.boxShadow='none'"
                            required>
                        <option value="">Select a subject</option>
                        <option value="Admission Query" <?php echo ($_POST['subject'] ?? '') == 'Admission Query' ? 'selected' : ''; ?>>Admission Query</option>
                        <option value="Course Information" <?php echo ($_POST['subject'] ?? '') == 'Course Information' ? 'selected' : ''; ?>>Course Information</option>
                        <option value="Fee Structure" <?php echo ($_POST['subject'] ?? '') == 'Fee Structure' ? 'selected' : ''; ?>>Fee Structure</option>
                        <option value="Scholarship" <?php echo ($_POST['subject'] ?? '') == 'Scholarship' ? 'selected' : ''; ?>>Scholarship</option>
                        <option value="Faculty Contact" <?php echo ($_POST['subject'] ?? '') == 'Faculty Contact' ? 'selected' : ''; ?>>Faculty Contact</option>
                        <option value="Infrastructure" <?php echo ($_POST['subject'] ?? '') == 'Infrastructure' ? 'selected' : ''; ?>>Infrastructure</option>
                        <option value="Other" <?php echo ($_POST['subject'] ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                
                <div style="margin-bottom: 2rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2c3e50;">Your Message *</label>
                    <textarea name="message" rows="6" 
                              style="width: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 10px; transition: all 0.3s ease; resize: vertical;"
                              onfocus="this.style.borderColor='#667eea';this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                              onblur="this.style.borderColor='#e9ecef';this.style.boxShadow='none'"
                              placeholder="Please describe your query in detail..."
                              required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                </div>
                
                <button type="submit" style="
                    width: 100%;
                    padding: 15px;
                    background: linear-gradient(135deg, #667eea, #764ba2);
                    color: white;
                    border: none;
                    border-radius: 10px;
                    font-size: 1.1rem;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.3s ease;
                    position: relative;
                    overflow: hidden;
                " onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 5px 15px rgba(102, 126, 234, 0.4)'"
                   onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                    Send Message
                </button>
            </form>
        </div>
        
        <!-- Contact Information -->
        <div style="animation: slideInRight 1s ease;">
            <h2 class="section-title" style="text-align: left;">Get in Touch</h2>
            
            <div style="
                background: white;
                padding: 2rem;
                border-radius: 20px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                margin-bottom: 2rem;
            ">
                <h3 style="color: #2c3e50; margin-bottom: 1.5rem; font-size: 1.5rem;">📍 College Address</h3>
                <div style="display: flex; align-items: start; gap: 1rem; margin-bottom: 1.5rem;">
                    <div style="font-size: 2rem;">🏫</div>
                    <div>
                        <strong>SIWS College of Arts, Science & Commerce</strong><br>
                        Plot No. 337, Major R. Parameshwaran Marg,<br>
                        Sewree Wadala Estate,<br>
                        Mumbai, Maharashtra - 400 031<br>
                        <strong>Landmark:</strong> Near Acworth Hospital
                    </div>
                </div>
                
                <h3 style="color: #2c3e50; margin-bottom: 1.5rem; font-size: 1.5rem;">📞 Contact Details</h3>
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                    <div style="font-size: 1.5rem;">📱</div>
                    <div><strong>Phone:</strong> +91 22 1234 5678</div>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                    <div style="font-size: 1.5rem;">📠</div>
                    <div><strong>Fax:</strong> +91 22 1234 5679</div>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                    <div style="font-size: 1.5rem;">📧</div>
                    <div><strong>Email:</strong> info@siwscollege.edu.in</div>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="font-size: 1.5rem;">🌐</div>
                    <div><strong>Website:</strong> www.siwscollege.edu.in</div>
                </div>
            </div>
            
            <!-- Office Hours -->
            <div style="
                background: linear-gradient(135deg, #ff6b6b, #ff8e53);
                color: white;
                padding: 2rem;
                border-radius: 20px;
                margin-bottom: 2rem;
            ">
                <h3 style="margin-bottom: 1rem; font-size: 1.5rem;">🕒 Office Hours</h3>
                <div style="line-height: 2;">
                    <div><strong>Monday - Friday:</strong> 9:00 AM - 5:00 PM</div>
                    <div><strong>Saturday:</strong> 9:00 AM - 1:00 PM</div>
                    <div><strong>Sunday:</strong> Closed</div>
                    <div><strong>Admission Office:</strong> 9:00 AM - 4:00 PM (Mon-Sat)</div>
                </div>
            </div>
            
            <!-- Emergency Contact -->
            <div style="
                background: linear-gradient(135deg, #45b7d1, #96c93d);
                color: white;
                padding: 2rem;
                border-radius: 20px;
            ">
                <h3 style="margin-bottom: 1rem; font-size: 1.5rem;">🚨 Emergency Contact</h3>
                <div style="line-height: 2;">
                    <div><strong>Principal Office:</strong> +91 22 1234 5680</div>
                    <div><strong>Administration:</strong> +91 22 1234 5681</div>
                    <div><strong>Student Helpdesk:</strong> +91 98765 43210</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Map Section -->
    <section style="margin-top: 4rem; animation: fadeInUp 1s ease 0.5s both;">
        <h2 class="section-title">Find Us on Map</h2>
        <div style="
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        ">
            <div style="
                background: linear-gradient(135deg, #e9ecef, #dee2e6);
                height: 300px;
                border-radius: 15px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.2rem;
                color: #666;
                margin-bottom: 1rem;
            ">
                🗺️ Interactive Map Would Appear Here<br>
                <span style="font-size: 0.9rem;">(Google Maps integration in live website)</span>
            </div>
            <p style="color: #666;">
                <strong>Location:</strong> Our campus is located at Plot No. 337, Major R. Parameshwaran Marg, 
                Sewree Wadala Estate, Mumbai - easily accessible by public transport with nearby railway stations and bus stops.
            </p>
        </div>
    </section>
    
    <!-- Transportation Info -->
    <section style="margin-top: 3rem; animation: fadeInUp 1s ease 0.7s both;">
        <h2 class="section-title">How to Reach</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
            <div style="
                background: white;
                padding: 1.5rem;
                border-radius: 15px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                text-align: center;
                transition: transform 0.3s ease;
            " onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">🚇</div>
                <h3 style="color: #2c3e50; margin-bottom: 0.5rem;">Local Train</h3>
                <p style="color: #666;">Nearest Station: Wadala Road (1km)</p>
            </div>
            
            <div style="
                background: white;
                padding: 1.5rem;
                border-radius: 15px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                text-align: center;
                transition: transform 0.3s ease;
            " onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">🚌</div>
                <h3 style="color: #2c3e50; margin-bottom: 0.5rem;">Bus</h3>
                <p style="color: #666;">Bus Routes: 63, 81, 85, 123, 156</p>
            </div>
            
            <div style="
                background: white;
                padding: 1.5rem;
                border-radius: 15px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                text-align: center;
                transition: transform 0.3s ease;
            " onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">🚗</div>
                <h3 style="color: #2c3e50; margin-bottom: 0.5rem;">Car</h3>
                <p style="color: #666;">Ample parking space available</p>
            </div>
            
            <div style="
                background: white;
                padding: 1.5rem;
                border-radius: 15px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                text-align: center;
                transition: transform 0.3s ease;
            " onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">🏥</div>
                <h3 style="color: #2c3e50; margin-bottom: 0.5rem;">Landmark</h3>
                <p style="color: #666;">Near Acworth Hospital</p>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>