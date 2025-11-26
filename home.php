<!DOCTYPE html>
<html lang="en">
<head>
    <title>Home Page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    
    <?php include 'components/Header.php'; ?>
    <section class="home" id="home">
        <div class="left-content">
            <h1>Hi, I'm  <span>Muskan</span></h1>
            <h3>I'm a <span>Web Developer</span></h3>
            <p> Welcome to My Website . I build websites using HTML and CSS to create clean and responsive designs.</p>
            <div class="social-icons">
                <a href="#"><i class="fa-brands fa-google"></i></a>
                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#"><i class="fa-brands fa-github"></i></a>
                <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
            </div>
        </div>

        <div class="login-box">
            <h2>Login</h2>
            <form id="loginForm" action="process.php" method="POST">
                <label>Username</label>
                <input type="text" id="username" name="username" placeholder="Enter username" required>
                <label>Password</label>
                <input type="password" id="password" name="password"  placeholder="Enter password" required>
                <button type="submit" class="btn" name="signin">Login</button>
            </form>
            <p style="text-align:center;margin-top:1.5rem;font-size:1.3rem">
                <span>Don't have an account?</span>
                <a href="registration.php">
                    <span style="color:#aa68e4;font-weight:600;margin-left:0.5rem">Sign Up</span>
                </a>
            </p>
        </div>
    </section>

    <section id="services">
        <div class="content-box">
            <h2>About</h2>
            <div class="service-grid">
                <div class="card">
                    <i class="fa fa-code"></i>
                    <h3>Web Development</h3>
                    <p>Building responsive websites with modern technologies.</p>
                </div>
                <div class="card">
                    <i class="fa fa-paint-brush"></i>
                    <h3>Web Design</h3>
                    <p>Creating beautiful and intuitive user interfaces.</p>
                </div>
                <div class="card">
                    <i class="fa fa-mobile"></i>
                    <h3>Responsive Design</h3>
                    <p>Ensuring perfect display on all devices.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="education">
        <div class="content-box">
            <h2>My Education</h2>
            <div style="display:flex;justify-content:center;gap:2rem;margin-top:3rem;flex-wrap:wrap">
                <div class="card">
                    <i class="fa fa-graduation-cap"></i>
                    <h3>BCA</h3>
                    <p>2023-2026</p>
                    <p>Vinoba Bhave University</p>
                </div>
                <div class="card">
                    <i class="fa fa-school"></i>
                    <h3>High School</h3>
                    <p>Science Stream</p>
                    <p>Inter College , Domchanch</p>
                </div>
            </div>
        </div>
    </section>

    <section id="contact">
        <div class="content-box">
            <h2>Contact Me</h2>
            <p>Get in touch with me for any project or collaboration!</p>
            <div style="display:flex;justify-content:center;gap:2rem;margin-top:3rem;flex-wrap:wrap">
                <div class="card">
                    <i class="fa fa-envelope"></i>
                    <h3>Email</h3>
                    <p>muskan@example.com</p>
                </div>
                <div class="card">
                    <i class="fa fa-phone"></i>
                    <h3>Phone</h3>
                    <p>+91 1234567890</p>
                </div>
            </div>
        </div>
    </section>
   <?php include 'components/Footer.php'; ?>

    <!-- <script>
        function scrollToSection(sectionId) {
            const section = document.getElementById(sectionId);
            if (section) {
                section.scrollIntoView({ behavior: 'smooth' });
                
                const navLinks = document.querySelectorAll('nav a');
                navLinks.forEach(link => link.classList.remove('active'));
                event.target.classList.add('active');
            }
        }

        // Login form validation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            if (username && password) {
                window.location.href = 'registration.html';
            }
        });

        window.addEventListener('scroll', () => {
            const sections = document.querySelectorAll('section[id]');
            const navLinks = document.querySelectorAll('nav a');
            
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (scrollY >= sectionTop - 200) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('onclick').includes(current)) {
                    link.classList.add('active');
                }
            });
        });
    </script> -->
</body>
</html>
