    <footer style="
        background: linear-gradient(135deg, #2c3e50, #34495e);
        color: white;
        padding: 3rem 0 1rem;
        margin-top: 4rem;
    ">
        <div style="
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        ">
            <div style="animation: fadeInUp 1s ease;">
                <h3 style="color: #4ecdc4; margin-bottom: 1rem; font-size: 1.5rem;">SIWS College</h3>
                <p style="line-height: 1.6; opacity: 0.8;">
                    Excellence in Education Since 1985. Empowering students through quality education, 
                    innovative teaching methods, and holistic development.
                </p>
            </div>
            
            <div style="animation: fadeInUp 1s ease 0.2s both;">
                <h4 style="color: #4ecdc4; margin-bottom: 1rem;">Quick Links</h4>
                <ul style="list-style: none;">
                    <li style="margin-bottom: 0.5rem;"><a href="index.php" style="color: white; text-decoration: none; transition: color 0.3s; opacity: 0.8;">Home</a></li>
                    <li style="margin-bottom: 0.5rem;"><a href="about.php" style="color: white; text-decoration: none; transition: color 0.3s; opacity: 0.8;">About Us</a></li>
                    <li style="margin-bottom: 0.5rem;"><a href="courses.php" style="color: white; text-decoration: none; transition: color 0.3s; opacity: 0.8;">Courses</a></li>
                    <li style="margin-bottom: 0.5rem;"><a href="contact.php" style="color: white; text-decoration: none; transition: color 0.3s; opacity: 0.8;">Contact</a></li>
                </ul>
            </div>
            
            <div style="animation: fadeInUp 1s ease 0.4s both;">
                <h4 style="color: #4ecdc4; margin-bottom: 1rem;">Contact Info</h4>
                <div style="margin-bottom: 0.5rem; opacity: 0.8;">
                    <strong>Address:</strong><br>
                    123 College Road, Education Zone,<br>
                    Mumbai, Maharashtra 400001
                </div>
                <div style="margin-bottom: 0.5rem; opacity: 0.8;">
                    <strong>Phone:</strong> +91 22 1234 5678
                </div>
                <div style="margin-bottom: 0.5rem; opacity: 0.8;">
                    <strong>Email:</strong> info@siwscollege.edu.in
                </div>
            </div>
            
            <div style="animation: fadeInUp 1s ease 0.6s both;">
                <h4 style="color: #4ecdc4; margin-bottom: 1rem;">Connect With Us</h4>
                <div style="display: flex; gap: 1rem;">
                    <a href="#" style="
                        color: white; 
                        text-decoration: none; 
                        padding: 0.5rem 1rem; 
                        background: rgba(255,255,255,0.1); 
                        border-radius: 5px;
                        transition: all 0.3s;
                    ">Facebook</a>
                    <a href="#" style="
                        color: white; 
                        text-decoration: none; 
                        padding: 0.5rem 1rem; 
                        background: rgba(255,255,255,0.1); 
                        border-radius: 5px;
                        transition: all 0.3s;
                    ">Twitter</a>
                    <a href="#" style="
                        color: white; 
                        text-decoration: none; 
                        padding: 0.5rem 1rem; 
                        background: rgba(255,255,255,0.1); 
                        border-radius: 5px;
                        transition: all 0.3s;
                    ">Instagram</a>
                </div>
            </div>
        </div>
        
        <div style="
            text-align: center;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            opacity: 0.7;
        ">
            <p>&copy; 2024 SIWS College of Arts, Science & Commerce. All rights reserved.</p>
        </div>
    </footer>
    
    <script>
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationPlayState = 'running';
                }
            });
        }, observerOptions);

        // Observe all animated elements
        document.querySelectorAll('[style*="animation"]').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>
</html>