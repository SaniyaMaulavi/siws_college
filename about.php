<?php
$pageTitle = "About SIWS College | History & Vision";
include 'header.php';
?>

<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(135deg, #ff6b6b, #4ecdc4);">
    <div class="hero-content">
        <h1>About SIWS College</h1>
        <p>Pioneering education excellence since 1985 with a legacy of nurturing leaders and innovators</p>
    </div>
</section>

<main class="main-content">
    <!-- College History -->
    <section style="margin-bottom: 4rem; animation: fadeInUp 1s ease;">
        <h2 class="section-title">Our Glorious History</h2>
        <div style="
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            line-height: 1.8;
        ">
            <p style="font-size: 1.1rem; margin-bottom: 2rem; text-align: center;">
                <strong>Established:</strong> 15th June 1985 | <strong>Founder:</strong> Late Shri. S.I.W. Sharma
            </p>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                <div style="animation: fadeInUp 1s ease 0.2s both;">
                    <h3 style="color: #ff6b6b; margin-bottom: 1rem;">🎯 Our Beginning</h3>
                    <p>Started with just 200 students and 15 faculty members, SIWS College has grown into one of Mumbai's premier educational institutions offering diverse programs in Arts, Science, and Commerce.</p>
                </div>
                
                <div style="animation: fadeInUp 1s ease 0.4s both;">
                    <h3 style="color: #4ecdc4; margin-bottom: 1rem;">🚀 Growth Journey</h3>
                    <p>From a single building to a sprawling 10-acre campus, we've consistently expanded our infrastructure and academic offerings to meet evolving educational needs.</p>
                </div>
                
                <div style="animation: fadeInUp 1s ease 0.6s both;">
                    <h3 style="color: #45b7d1; margin-bottom: 1rem;">🏆 Achievements</h3>
                    <p>NAAC 'A' Grade accreditation, ISO 9001:2015 certification, and numerous awards for academic excellence and innovation in teaching methodologies.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission -->
    <section style="margin-bottom: 4rem;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem;">
            <!-- Vision -->
            <div style="
                background: linear-gradient(135deg, #667eea, #764ba2);
                color: white;
                padding: 3rem;
                border-radius: 20px;
                animation: slideInLeft 1s ease;
            ">
                <h2 style="font-size: 2rem; margin-bottom: 1.5rem; text-align: center;">Our Vision</h2>
                <p style="font-size: 1.1rem; text-align: center; line-height: 1.8;">
                    "To be a center of excellence in education that nurtures innovative thinkers, 
                    ethical leaders, and socially responsible citizens who can contribute meaningfully 
                    to global sustainable development."
                </p>
            </div>
            
            <!-- Mission -->
            <div style="
                background: linear-gradient(135deg, #ff6b6b, #4ecdc4);
                color: white;
                padding: 3rem;
                border-radius: 20px;
                animation: slideInRight 1s ease;
            ">
                <h2 style="font-size: 2rem; margin-bottom: 1.5rem; text-align: center;">Our Mission</h2>
                <p style="font-size: 1.1rem; text-align: center; line-height: 1.8;">
                    "To provide affordable quality education while equipping students with knowledge, 
                    skills, and values through innovative teaching, research, and community engagement 
                    in a conducive learning environment."
                </p>
            </div>
        </div>
    </section>

    <!-- Leadership -->
    <section style="margin-bottom: 4rem; animation: fadeInUp 1s ease 0.8s both;">
        <h2 class="section-title">Leadership</h2>
        <div style="
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        ">
            <div style="
                width: 150px;
                height: 150px;
                background: linear-gradient(135deg, #667eea, #764ba2);
                border-radius: 50%;
                margin: 0 auto 2rem;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 3rem;
                color: white;
                animation: float 3s ease-in-out infinite;
            ">👨‍🏫</div>
            
            <h3 style="color: #2c3e50; font-size: 1.8rem; margin-bottom: 1rem;">
                Dr. Rajesh Kumar Sharma
            </h3>
            <p style="color: #666; font-size: 1.2rem; margin-bottom: 1rem;">Principal</p>
            <p style="line-height: 1.7;">
                "With over 25 years of experience in academia, Dr. Sharma has been leading SIWS College 
                towards new heights of excellence. His vision for holistic education and student-centric 
                approach has transformed countless lives."
            </p>
            
            <div style="
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 1rem;
                margin-top: 2rem;
                text-align: left;
            ">
                <div><strong>📅 Tenure:</strong> Since 2015</div>
                <div><strong>🎓 Qualification:</strong> Ph.D. in Education, M.Ed., M.A. (English)</div>
                <div><strong>🏆 Awards:</strong> Best Principal Award 2020, Education Excellence Award 2022</div>
            </div>
        </div>
    </section>

    <!-- Infrastructure -->
    <section style="animation: fadeInUp 1s ease 1s both;">
        <h2 class="section-title">Campus Infrastructure</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
            <?php
            $facilities = [
                ["🏛️", "Academic Blocks", "4 multi-story buildings with 100+ classrooms"],
                ["💻", "Computer Labs", "8 labs with 500+ computers, high-speed internet"],
                ["📚", "Central Library", "50,000+ books, 100+ journals, digital section"],
                ["🔬", "Science Labs", "Physics, Chemistry, Biology labs with modern equipment"],
                ["🏟️", "Sports Complex", "Cricket ground, basketball court, indoor games"],
                ["🍽️", "Cafeteria", "Hyginic food court with 500 seating capacity"],
                ["🎭", "Auditorium", "800-seat capacity with modern audio-visual systems"],
                ["🚌", "Transport", "College bus service covering major routes"]
            ];
            
            foreach ($facilities as $index => $facility) {
                echo '
                <div style="
                    background: white;
                    padding: 2rem;
                    border-radius: 15px;
                    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                    text-align: center;
                    transition: transform 0.3s ease;
                    animation: fadeInUp 1s ease ' . ($index * 0.1 + 1.2) . 's both;
                " onmouseover="this.style.transform=\'translateY(-5px)\'" onmouseout="this.style.transform=\'translateY(0)\'">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">' . $facility[0] . '</div>
                    <h4 style="color: #2c3e50; margin-bottom: 0.5rem;">' . $facility[1] . '</h4>
                    <p style="color: #666; font-size: 0.9rem;">' . $facility[2] . '</p>
                </div>';
            }
            ?>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>