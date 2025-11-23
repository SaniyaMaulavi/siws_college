<?php
$pageTitle = "Courses at SIWS College | UG & PG Programs";
include 'header.php';

$courses = [
    "Undergraduate Programs" => [
        ["B.Sc. Computer Science", "3 years", "10+2 with Science", "Programming, DBMS, Web Tech", "₹45,000/year"],
        ["B.Sc. Information Technology", "3 years", "10+2 with Science", "Networking, Cybersecurity", "₹42,000/year"],
        ["B.Sc. Physics", "3 years", "10+2 with Science", "Classical, Quantum, Nuclear Physics", "₹35,000/year"],
        ["B.Sc. Chemistry", "3 years", "10+2 with Science", "Organic, Inorganic, Physical Chem", "₹35,000/year"],
        ["B.Sc. Mathematics", "3 years", "10+2 with Science", "Algebra, Calculus, Statistics", "₹32,000/year"],
        ["B.Com", "3 years", "10+2 any stream", "Accounting, Business, Economics", "₹38,000/year"],
        ["B.Com (Accounting & Finance)", "3 years", "10+2 any stream", "Advanced Accounting, Taxation", "₹40,000/year"],
        ["B.A. English", "3 years", "10+2 any stream", "Literature, Linguistics, Writing", "₹30,000/year"],
        ["B.A. Economics", "3 years", "10+2 any stream", "Micro, Macro Economics, Statistics", "₹32,000/year"],
        ["B.A. Psychology", "3 years", "10+2 any stream", "Clinical, Cognitive Psychology", "₹35,000/year"],
        ["B.B.A", "3 years", "10+2 any stream", "Management, Marketing, HR", "₹48,000/year"],
        ["B.C.A", "3 years", "10+2 any stream", "Software Development, Programming", "₹44,000/year"]
    ],
    "Postgraduate Programs" => [
        ["M.Sc. Computer Science", "2 years", "B.Sc. CS/IT", "AI, Machine Learning, Big Data", "₹60,000/year"],
        ["M.Sc. Physics", "2 years", "B.Sc. Physics", "Advanced Physics, Research Methods", "₹45,000/year"],
        ["M.Com", "2 years", "B.Com", "Advanced Accounting, Business Law", "₹50,000/year"],
        ["M.A. English", "2 years", "B.A. English", "Literary Theory, Research", "₹40,000/year"],
        ["M.B.A", "2 years", "Any Bachelor's", "Marketing, Finance, Operations", "₹85,000/year"]
    ],
    "Certificate Programs" => [
        ["Web Development", "6 months", "10+2", "HTML, CSS, JavaScript, PHP", "₹15,000"],
        ["Digital Marketing", "6 months", "10+2", "SEO, SEM, Social Media Marketing", "₹12,000"],
        ["Data Science", "1 year", "Graduation", "Python, ML, Data Analysis", "₹25,000"],
        ["Financial Accounting", "6 months", "10+2", "Tally, GST, Advanced Excel", "₹10,000"]
    ]
];
?>

<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(135deg, #45b7d1, #96c93d);">
    <div class="hero-content">
        <h1>Our Courses</h1>
        <p>Discover diverse programs designed to shape your future and unlock your potential</p>
    </div>
</section>

<main class="main-content">
    <!-- Course Categories -->
    <?php
    $categoryColors = [
        "Undergraduate Programs" => ["#667eea", "#764ba2"],
        "Postgraduate Programs" => ["#ff6b6b", "#ff8e53"],
        "Certificate Programs" => ["#45b7d1", "#96c93d"]
    ];
    
    $animationDelays = [0, 0.2, 0.4];
    $categoryIndex = 0;
    
    foreach ($courses as $category => $programs) {
        $color = $categoryColors[$category];
        $delay = $animationDelays[$categoryIndex++];
        
        echo '
        <section style="margin-bottom: 4rem; animation: fadeInUp 1s ease ' . $delay . 's both;">
            <h2 class="section-title" style="background: linear-gradient(135deg, ' . $color[0] . ', ' . $color[1] . ');
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;">' . $category . '</h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem;">';
        
        foreach ($programs as $index => $course) {
            echo '
            <div style="
                background: white;
                border-radius: 20px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                overflow: hidden;
                transition: transform 0.3s ease;
                animation: fadeInUp 1s ease ' . ($delay + $index * 0.1) . 's both;
            " onmouseover="this.style.transform=\'translateY(-10px) rotateY(5deg)\'" onmouseout="this.style.transform=\'translateY(0) rotateY(0)\'">
                <div style="
                    background: linear-gradient(135deg, ' . $color[0] . ', ' . $color[1] . ');
                    color: white;
                    padding: 2rem;
                    text-align: center;
                ">
                    <h3 style="font-size: 1.4rem; margin-bottom: 0.5rem;">' . $course[0] . '</h3>
                    <div style="opacity: 0.9;">Duration: ' . $course[1] . '</div>
                </div>
                
                <div style="padding: 2rem;">
                    <div style="margin-bottom: 1rem;">
                        <strong>🎓 Eligibility:</strong> ' . $course[2] . '
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <strong>📚 Key Subjects:</strong> ' . $course[3] . '
                    </div>
                    <div style="
                        background: linear-gradient(135deg, ' . $color[0] . ', ' . $color[1] . ');
                        color: white;
                        padding: 1rem;
                        border-radius: 10px;
                        text-align: center;
                        font-weight: bold;
                        margin-top: 1rem;
                    ">
                        Fees: ' . $course[4] . '
                    </div>
                    
                    <div style="display: flex; gap: 0.5rem; margin-top: 1.5rem;">
                        <button style="
                            flex: 1;
                            padding: 10px;
                            background: linear-gradient(135deg, ' . $color[0] . ', ' . $color[1] . ');
                            color: white;
                            border: none;
                            border-radius: 8px;
                            cursor: pointer;
                            transition: transform 0.3s ease;
                        " onmouseover="this.style.transform=\'scale(1.05)\'" onmouseout="this.style.transform=\'scale(1)\'">
                            Apply Now
                        </button>
                        <button style="
                            flex: 1;
                            padding: 10px;
                            background: transparent;
                            color: ' . $color[0] . ';
                            border: 2px solid ' . $color[0] . ';
                            border-radius: 8px;
                            cursor: pointer;
                            transition: all 0.3s ease;
                        " onmouseover="this.style.background=\'' . $color[0] . '\';this.style.color=\'white\'" onmouseout="this.style.background=\'transparent\';this.style.color=\'' . $color[0] . '\'">
                            Learn More
                        </button>
                    </div>
                </div>
            </div>';
        }
        
        echo '</div></section>';
    }
    ?>

    <!-- Admission Process -->
    <section style="
        background: linear-gradient(135deg, #2c3e50, #34495e);
        color: white;
        padding: 3rem;
        border-radius: 20px;
        margin-bottom: 4rem;
        animation: fadeInUp 1s ease 0.6s both;
    ">
        <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: 2rem;">Admission Process</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; text-align: center;">
            <div style="animation: fadeInUp 1s ease 0.7s both;">
                <div style="
                    width: 80px;
                    height: 80px;
                    background: rgba(255,255,255,0.2);
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 2rem;
                    margin: 0 auto 1rem;
                ">1️⃣</div>
                <h3>Application</h3>
                <p>Fill online/offline application form</p>
            </div>
            
            <div style="animation: fadeInUp 1s ease 0.8s both;">
                <div style="
                    width: 80px;
                    height: 80px;
                    background: rgba(255,255,255,0.2);
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 2rem;
                    margin: 0 auto 1rem;
                ">2️⃣</div>
                <h3>Document Verification</h3>
                <p>Submit required documents</p>
            </div>
            
            <div style="animation: fadeInUp 1s ease 0.9s both;">
                <div style="
                    width: 80px;
                    height: 80px;
                    background: rgba(255,255,255,0.2);
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 2rem;
                    margin: 0 auto 1rem;
                ">3️⃣</div>
                <h3>Entrance Test</h3>
                <p>Appear for required tests</p>
            </div>
            
            <div style="animation: fadeInUp 1s ease 1s both;">
                <div style="
                    width: 80px;
                    height: 80px;
                    background: rgba(255,255,255,0.2);
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 2rem;
                    margin: 0 auto 1rem;
                ">4️⃣</div>
                <h3>Admission</h3>
                <p>Complete fee payment</p>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 2rem;">
            <a href="register.php" style="
                display: inline-block;
                padding: 15px 30px;
                background: #ff6b6b;
                color: white;
                text-decoration: none;
                border-radius: 25px;
                font-weight: bold;
                transition: all 0.3s ease;
            " onmouseover="this.style.transform='scale(1.05)';this.style.background='#ff5252'" 
               onmouseout="this.style.transform='scale(1)';this.style.background='#ff6b6b'">
                Start Your Application
            </a>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>