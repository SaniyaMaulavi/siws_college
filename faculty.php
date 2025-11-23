<?php
$pageTitle = "Faculty at SIWS College | Experienced Educators";
include 'header.php';

$facultyMembers = [
    "Science Department" => [
        ["Dr. Priya Sharma", "HOD - Computer Science", "Ph.D. (Computer Science), M.Tech", "15+ years", "AI, Machine Learning", "priya.sharma@siwscollege.edu.in"],
        ["Prof. Rajesh Kumar", "Professor - Physics", "Ph.D. (Physics), M.Sc.", "20+ years", "Quantum Mechanics", "rajesh.kumar@siwscollege.edu.in"],
        ["Dr. Anjali Mehta", "Associate Professor - Chemistry", "Ph.D. (Chemistry), M.Sc.", "12+ years", "Organic Chemistry", "anjali.mehta@siwscollege.edu.in"],
        ["Prof. Sanjay Patel", "Assistant Professor - Mathematics", "M.Sc. (Mathematics), B.Ed", "8+ years", "Advanced Calculus", "sanjay.patel@siwscollege.edu.in"]
    ],
    "Commerce Department" => [
        ["Dr. Vikram Singh", "HOD - Commerce", "Ph.D. (Commerce), M.Com", "18+ years", "Financial Accounting", "vikram.singh@siwscollege.edu.in"],
        ["Prof. Neha Gupta", "Professor - Business Studies", "MBA, M.Com", "10+ years", "Business Management", "neha.gupta@siwscollege.edu.in"],
        ["Dr. Amit Joshi", "Associate Professor - Economics", "Ph.D. (Economics), M.A.", "14+ years", "Macro Economics", "amit.joshi@siwscollege.edu.in"]
    ],
    "Arts Department" => [
        ["Dr. Sunita Reddy", "HOD - English", "Ph.D. (English Literature), M.A.", "16+ years", "British Literature", "sunita.reddy@siwscollege.edu.in"],
        ["Prof. Arjun Malhotra", "Professor - Psychology", "M.A. (Psychology), M.Phil", "9+ years", "Clinical Psychology", "arjun.malhotra@siwscollege.edu.in"],
        ["Dr. Meera Krishnan", "Associate Professor - Sociology", "Ph.D. (Sociology), M.A.", "11+ years", "Social Theory", "meera.krishnan@siwscollege.edu.in"]
    ],
    "Administration" => [
        ["Dr. Rajesh Kumar Sharma", "Principal", "Ph.D. (Education), M.Ed., M.A.", "25+ years", "Educational Leadership", "principal@siwscollege.edu.in"],
        ["Mrs. Shweta Desai", "Vice Principal", "M.Sc., B.Ed., M.Ed.", "20+ years", "Academic Administration", "viceprincipal@siwscollege.edu.in"]
    ]
];

$departmentColors = [
    "Science Department" => ["#667eea", "#764ba2"],
    "Commerce Department" => ["#ff6b6b", "#ff8e53"], 
    "Arts Department" => ["#45b7d1", "#96c93d"],
    "Administration" => ["#f093fb", "#f5576c"]
];
?>

<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
    <div class="hero-content">
        <h1>Our Faculty</h1>
        <p>Meet our team of dedicated educators and researchers committed to student success</p>
    </div>
</section>

<main class="main-content">
    <!-- Faculty by Departments -->
    <?php
    $deptIndex = 0;
    foreach ($facultyMembers as $department => $members) {
        $color = $departmentColors[$department];
        $delay = $deptIndex * 0.2;
        
        echo '
        <section style="margin-bottom: 4rem; animation: fadeInUp 1s ease ' . $delay . 's both;">
            <h2 class="section-title" style="background: linear-gradient(135deg, ' . $color[0] . ', ' . $color[1] . ');
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;">' . $department . '</h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">';
        
        foreach ($members as $index => $faculty) {
            echo '
            <div style="
                background: white;
                border-radius: 20px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                overflow: hidden;
                transition: all 0.4s ease;
                position: relative;
                animation: fadeInUp 1s ease ' . ($delay + $index * 0.1) . 's both;
            " onmouseover="this.style.transform=\'translateY(-15px) scale(1.02)\';this.querySelector(\'.faculty-front\').style.transform=\'rotateY(180deg)\';this.querySelector(\'.faculty-back\').style.transform=\'rotateY(0)\'" 
               onmouseout="this.style.transform=\'translateY(0) scale(1)\';this.querySelector(\'.faculty-front\').style.transform=\'rotateY(0)\';this.querySelector(\'.faculty-back\').style.transform=\'rotateY(-180deg)\'">
                
                <!-- Front Side -->
                <div class="faculty-front" style="
                    padding: 2rem;
                    text-align: center;
                    transition: transform 0.6s ease;
                    transform-style: preserve-3d;
                    backface-visibility: hidden;
                ">
                    <div style="
                        width: 120px;
                        height: 120px;
                        background: linear-gradient(135deg, ' . $color[0] . ', ' . $color[1] . ');
                        border-radius: 50%;
                        margin: 0 auto 1.5rem;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 3rem;
                        color: white;
                        border: 5px solid white;
                        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
                    ">👨‍🏫</div>
                    
                    <h3 style="color: #2c3e50; font-size: 1.4rem; margin-bottom: 0.5rem;">' . $faculty[0] . '</h3>
                    <p style="color: ' . $color[0] . '; font-weight: 600; margin-bottom: 0.5rem;">' . $faculty[1] . '</p>
                    <p style="color: #666; font-size: 0.9rem; margin-bottom: 1rem;">' . $faculty[2] . '</p>
                    
                    <div style="
                        background: linear-gradient(135deg, ' . $color[0] . ', ' . $color[1] . ');
                        color: white;
                        padding: 0.5rem 1rem;
                        border-radius: 20px;
                        font-size: 0.9rem;
                        display: inline-block;
                    ">Experience: ' . $faculty[3] . '</div>
                    
                    <div style="margin-top: 1rem; color: #888; font-size: 0.8rem;">
                        ⬅️ Hover to see more
                    </div>
                </div>
                
                <!-- Back Side -->
                <div class="faculty-back" style="
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background: linear-gradient(135deg, ' . $color[0] . ', ' . $color[1] . ');
                    color: white;
                    padding: 2rem;
                    transform: rotateY(-180deg);
                    transition: transform 0.6s ease;
                    transform-style: preserve-3d;
                    backface-visibility: hidden;
                    display: flex;
                    flex-direction: column;
                    justify-content: center;
                    text-align: center;
                ">
                    <h4 style="margin-bottom: 1rem; font-size: 1.3rem;">Research Interests</h4>
                    <p style="margin-bottom: 1.5rem; line-height: 1.6;">' . $faculty[4] . '</p>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <strong>📧 Email:</strong><br>
                        <a href="mailto:' . $faculty[5] . '" style="color: white; text-decoration: underline;">' . $faculty[5] . '</a>
                    </div>
                    
                    <button style="
                        padding: 10px 20px;
                        background: rgba(255,255,255,0.2);
                        color: white;
                        border: 2px solid white;
                        border-radius: 25px;
                        cursor: pointer;
                        transition: all 0.3s ease;
                        backdrop-filter: blur(10px);
                    " onmouseover="this.style.background=\'white\';this.style.color=\'' . $color[0] . '\'" 
                       onmouseout="this.style.background=\'rgba(255,255,255,0.2)\';this.style.color=\'white\'">
                        Schedule Meeting
                    </button>
                </div>
            </div>';
        }
        
        echo '</div></section>';
        $deptIndex++;
    }
    ?>

    <!-- Faculty Achievements -->
    <section style="
        background: linear-gradient(135deg, #2c3e50, #34495e);
        color: white;
        padding: 3rem;
        border-radius: 20px;
        animation: fadeInUp 1s ease 0.8s both;
    ">
        <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: 2rem;">Faculty Achievements</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
            <div style="text-align: center; animation: fadeInUp 1s ease 0.9s both;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🏆</div>
                <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">25+ Awards</h3>
                <p>National and international teaching excellence awards</p>
            </div>
            
            <div style="text-align: center; animation: fadeInUp 1s ease 1s both;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">📚</div>
                <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">50+ Publications</h3>
                <p>Research papers in reputed national and international journals</p>
            </div>
            
            <div style="text-align: center; animation: fadeInUp 1s ease 1.1s both;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🔬</div>
                <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">15 Projects</h3>
                <p>Government and industry-funded research projects</p>
            </div>
            
            <div style="text-align: center; animation: fadeInUp 1s ease 1.2s both;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🌍</div>
                <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">Global Exposure</h3>
                <p>International conferences and collaborative research</p>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>