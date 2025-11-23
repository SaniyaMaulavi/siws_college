<?php
$pageTitle = "SIWS College - Home | Excellence in Education";
include 'header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Welcome to SIWS College</h1>
        <div class="typing-container">
            <div class="typing-text">Excellence in Education Since 1985</div>
        </div>
        <p>Empowering students with quality education, innovative teaching methods, and holistic development for a brighter future.</p>
        <div class="cta-buttons">
            <a href="register.php" class="cta-button primary">Apply Now</a>
            <a href="about.php" class="cta-button">Learn More</a>
            <a href="courses.php" class="cta-button">View Courses</a>
        </div>
    </div>
</section>

<!-- Main Content -->
<main class="main-content">
    <!-- Features Section -->
    <section style="margin-bottom: 4rem; animation: fadeInUp 1s ease;">
        <h2 class="section-title">Why Choose SIWS College?</h2>
        <div style="
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        ">
            <div style="
                background: white;
                padding: 2rem;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                text-align: center;
                transition: transform 0.3s ease;
                animation: fadeInUp 1s ease 0.2s both;
            " onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🎓</div>
                <h3 style="color: #2c3e50; margin-bottom: 1rem;">Quality Education</h3>
                <p>UGC-recognized programs with industry-relevant curriculum and experienced faculty members.</p>
            </div>
            
            <div style="
                background: white;
                padding: 2rem;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                text-align: center;
                transition: transform 0.3s ease;
                animation: fadeInUp 1s ease 0.4s both;
            " onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🏫</div>
                <h3 style="color: #2c3e50; margin-bottom: 1rem;">Modern Infrastructure</h3>
                <p>State-of-the-art laboratories, library with 50,000+ books, and smart classrooms.</p>
            </div>
            
            <div style="
                background: white;
                padding: 2rem;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                text-align: center;
                transition: transform 0.3s ease;
                animation: fadeInUp 1s ease 0.6s both;
            " onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="font-size: 3rem; margin-bottom: 1rem;">📍</div>
                <h3 style="color: #2c3e50; margin-bottom: 1rem;">Placement Opportunities</h3>
                <p>90% placement record with top companies visiting campus every year.</p>
            </div>
        </div>
    </section>

    <!-- Quick Stats -->
    <section style="
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 3rem;
        border-radius: 20px;
        text-align: center;
        margin-bottom: 4rem;
        animation: fadeInUp 1s ease 0.8s both;
    ">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
            <div>
                <div style="font-size: 3rem; font-weight: bold; margin-bottom: 0.5rem;">5000+</div>
                <div>Students</div>
            </div>
            <div>
                <div style="font-size: 3rem; font-weight: bold; margin-bottom: 0.5rem;">200+</div>
                <div>Faculty</div>
            </div>
            <div>
                <div style="font-size: 3rem; font-weight: bold; margin-bottom: 0.5rem;">50+</div>
                <div>Courses</div>
            </div>
            <div>
                <div style="font-size: 3rem; font-weight: bold; margin-bottom: 0.5rem;">38</div>
                <div>Years</div>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>