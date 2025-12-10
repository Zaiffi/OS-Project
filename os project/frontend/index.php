<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>CPU Scheduling Simulator — Professional</title>

    <!-- Bootstrap, Fonts, Icons, AOS -->
    <!-- Bootstrap, Fonts, Icons, AOS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- PRELOADER -->
    <div id="preloader">
        <div class="spinner" aria-hidden></div>
    </div>

    <!-- NAVBAR -->

    <?php session_start(); ?>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3 fixed-top">
        <div class="container d-flex justify-content-between">
            <a class="navbar-brand fw-bold fs-4" href="#"><img src="assets/img/logo.png" alt=""></a>

            <div class="d-flex">
                <?php if (isset($_SESSION['user'])): ?>
                    <!-- Logged in user with default icon and dropdown -->
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle fs-3"></i> <!-- Bootstrap default user icon -->
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown" style="min-width: 150px;">
                            <!-- User name -->
                            <li><strong class="dropdown-item-text"><?php echo $_SESSION['user']['name']; ?></strong></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <!-- Settings -->
                            <li>
                                <a class="dropdown-item d-flex align-items-center border-bottom" href="settings.php">
                                    <i class="bi bi-gear me-2"></i> <!-- Bootstrap settings icon -->
                                    Settings
                                </a>
                            </li>

                            <!-- Logout -->
                            <li>
                                <a class="dropdown-item d-flex align-items-center" href="../backend/LoginRegister/logout.php">
                                    <i class="bi bi-box-arrow-right me-2"></i> <!-- Bootstrap logout icon -->
                                    Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <!-- Guest user -->
                    <button class="btn btn-primary me-2 login" data-bs-toggle="modal" data-bs-target="#loginModal" id="loginBtn">Login</button>
                    <button class="btn btn-primary register" data-bs-toggle="modal" data-bs-target="#registerModal" id="registerBtn">Register</button>
                <?php endif; ?>
            </div>
        </div>
    </nav>


    <!-- HERO -->
    <section id="home" class="hero mt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 col-lg-6" data-aos="fade-right">
                    <div class="hero-card">
                        <h1 class="display-6 fw-bold">
                            Master CPU Scheduling <span style="color:var(--accent)">Visualize</span> &
                            <span style="color:var(--accent)">Simulate</span> Algorithms
                        </h1>
                        <p class="text-muted mutetext">
                            Interactive Gantt charts, step-by-step execution, and real-time metrics
                            (waiting time, turnaround time). Perfect for OS labs and learning.
                        </p>
                        <div class="mt-4">
                            <?php if (isset($_SESSION['user'])): ?>
                                <!-- User logged in → normal links -->
                                <a class="btn btn-primary btn-lg me-2 simulating-btn" href="simulation.php">Start Simulating</a>
                                <a class="btn btn-outline-secondary btn-lg learn-more" href="#features">Learn More</a>
                            <?php else: ?>
                                <!-- User not logged in → trigger login modal only -->
                                <button class="btn btn-primary btn-lg me-2 simulating-btn" data-bs-toggle="modal" data-bs-target="#loginModal">Start Simulating</button>
                                <button class="btn btn-outline-secondary btn-lg learn-more" data-bs-toggle="modal" data-bs-target="#loginModal">Learn More</button>
                            <?php endif; ?>
                        </div>
                        <div class="row mt-4 g-2">
                            <div class="col-4">
                                <div class="p-3 feature-box text-center">
                                    <div class="fw-bold">FCFS</div><small class="text-muted">First-Come</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3 feature-box text-center">
                                    <div class="fw-bold">SJF</div><small class="text-muted">Shortest Job</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3 feature-box text-center">
                                    <div class="fw-bold">RR</div><small class="text-muted">Round Robin</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6 mt-4 mt-lg-0" data-aos="fade-left">
                    <div class="hero-visual">
                        <div class="hero-badge">Education • Simulator</div>
                        <!-- Animated floating cards -->
                        <svg width="100%" height="100%" viewBox="0 0 600 400" preserveAspectRatio="none" style="opacity:0.98;filter:drop-shadow(0 10px 30px rgba(2,6,23,0.08))">
                            <rect x="30" y="40" rx="12" ry="12" width="520" height="320" fill="rgba(255,255,255,0.06)"></rect>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- SERVICES -->
    <section id="services" class="py-5 services">
        <div class="container">
            <h1 class="mb-4 text-center">What We <span class="color-gradient">Simulate</span></h1>
            <div class="row g-4 pt-3">
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="50">
                    <div class="service-card text-center p-4">
                        <div class="icon-circle mx-auto mb-2"><i class="fa-solid fa-list-check fa-lg"
                                style="color:var(--accent)"></i></div>
                        <h5>FCFS</h5>
                        <p class="text-muted">First-come-first-serve scheduling with timeline and metrics.</p>
                    </div>
                </div>

                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="120">
                    <div class="service-card text-center p-4">
                        <div class="icon-circle mx-auto mb-2"><i class="fa-solid fa-bolt fa-lg"
                                style="color:var(--accent)"></i></div>
                        <h5>SJF</h5>
                        <p class="text-muted">Shortest Job First — preemptive & non-preemptive modes supported.</p>
                    </div>
                </div>

                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="190">
                    <div class="service-card text-center p-4">
                        <div class="icon-circle mx-auto mb-2"><i class="fa-solid fa-repeat fa-lg"
                                style="color:var(--accent)"></i></div>
                        <h5>Round Robin</h5>
                        <p class="text-muted">Quantum-based time slicing with animated quantum cursor.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES + GANTT SAMPLE -->
    <section id="features" class="py-5 bg-light features">
        <div class="container">
            <h1 class="mb-3 text-center">Enhanced <span class="color-gradient">Features</span></h1>
            <div class="row g-4 align-items-start mt-3">
                <div class="col-lg-6" data-aos="fade-up">
                    <div class="row g-3">
                        <div class="col-md-6" data-aos="fade-right" data-aos-delay="60">
                            <div class="feature-box">
                                <h6>Live Gantt Animation</h6>
                                <p class="text-muted small">Smooth bars, step controls and timeline scrub.</p>
                            </div>
                        </div>
                        <div class="col-md-6" data-aos="fade-right" data-aos-delay="120">
                            <div class="feature-box">
                                <h6>Algorithm Comparison</h6>
                                <p class="text-muted small">Run two algorithms in parallel and compare metrics.</p>
                            </div>
                        </div>
                        <div class="col-md-6" data-aos="fade-right" data-aos-delay="180">
                            <div class="feature-box">
                                <h6>Export Results</h6>
                                <p class="text-muted small">Download CSV or PNG of Gantt for reports.</p>
                            </div>
                        </div>
                        <div class="col-md-6" data-aos="fade-right" data-aos-delay="240">
                            <div class="feature-box">
                                <h6>Accessibility</h6>
                                <p class="text-muted small">Keyboard controls, high contrast and readable UI.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="80">
                    <h6 class="mb-3">Gantt Chart (live preview)</h6>
                    <div class="gantt">
                        <div class="gantt-row">
                            <div class="proc-name">P1</div>
                            <div class="bar-wrap">
                                <div class="bar p1" style="width:60%">60</div>
                            </div>
                        </div>
                        <div class="gantt-row">
                            <div class="proc-name">P2</div>
                            <div class="bar-wrap">
                                <div class="bar p2" style="width:30%">30</div>
                            </div>
                        </div>
                        <div class="gantt-row">
                            <div class="proc-name">P3</div>
                            <div class="bar-wrap">
                                <div class="bar p3" style="width:45%">45</div>
                            </div>
                        </div>
                        <div class="mt-3 d-flex justify-content-between"><small class="text-muted">Start</small><small
                                class="text-muted">Time →</small></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SIMULATOR CTA -->
    <section id="sim" class="py-5 sim">
        <div class="container text-center" data-aos="zoom-in">
            <h1>Ready to run Simulations?</h1>
            <p class="text-muted">Open the full simulator with FCFS, SJF, Priority & Round Robin implemented.</p>

            <?php if (isset($_SESSION['user'])): ?>
                <!-- User logged in → normal links -->
                <a class="btn btn-primary btn-lg me-2 simulating-btn" href="simulation.php">Open Simulating</a>
            <?php else: ?>
                <!-- User not logged in → trigger login modal only -->
                <button class="btn btn-primary btn-lg me-2 simulating-btn" data-bs-toggle="modal" data-bs-target="#loginModal">Open Simulating</button>
            <?php endif; ?>
        </div>
    </section>

    <!-- TESTIMONIALS (Premium Slider) -->
    <section id="testimonials" class="py-5 bg-white testimonials">
        <div class="container">

            <h1 class="mb-4 text-center"><span class="color-gradient">Reviews</span></h1>

            <div id="testCarousel" class="carousel slide test-slider" data-bs-ride="carousel">
                <div class="carousel-inner">

                    <!-- Slide 1 -->
                    <div class="carousel-item active">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <div class="testimonial-card">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="https://randomuser.me/api/portraits/women/65.jpg"
                                            class="testimonial-avatar" alt="Ayesha">
                                        <div>
                                            <strong>Ayesha</strong>
                                            <div class="text-muted small">BSCS Student</div>
                                        </div>
                                    </div>
                                    <p class="mt-3 mb-2">“The visual steps helped me score top marks in OS lab. The
                                        step-by-step play controls are superb.”</p>
                                    <div class="text-muted small">Rated: ⭐⭐⭐⭐⭐</div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="testimonial-card">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="https://randomuser.me/api/portraits/men/43.jpg"
                                            class="testimonial-avatar" alt="Prof Khan">
                                        <div>
                                            <strong>Prof. Khan</strong>
                                            <div class="text-muted small">OS Instructor</div>
                                        </div>
                                    </div>
                                    <p class="mt-3 mb-2">“Clean UI and excellent for demonstrations in class. Exports
                                        helped students prepare reports.”</p>
                                    <div class="text-muted small">Rated: ⭐⭐⭐⭐✩</div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Slide 2 -->
                    <div class="carousel-item">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <div class="testimonial-card">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="https://randomuser.me/api/portraits/men/32.jpg"
                                            class="testimonial-avatar" alt="Bilal">
                                        <div>
                                            <strong>Bilal</strong>
                                            <div class="text-muted small">Software Engineer</div>
                                        </div>
                                    </div>
                                    <p class="mt-3 mb-2">“Easy to use and great for reports. The Gantt visuals are
                                        presentation-ready.”</p>
                                    <div class="text-muted small">Rated: ⭐⭐⭐⭐✩</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="testimonial-card">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="https://randomuser.me/api/portraits/women/65.jpg"
                                            class="testimonial-avatar" alt="Ayesha">
                                        <div>
                                            <strong>Ayesha</strong>
                                            <div class="text-muted small">BSCS Student</div>
                                        </div>
                                    </div>
                                    <p class="mt-3 mb-2">“The visual steps helped me score top marks in OS lab. The
                                        step-by-step play controls are superb.”</p>
                                    <div class="text-muted small">Rated: ⭐⭐⭐⭐⭐</div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#testCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>

                <button class="carousel-control-next" type="button" data-bs-target="#testCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>

            </div>
        </div>
    </section>

    <!-- FAQ SECTION -->
    <section id="faq" class="py-5 faq">
        <div class="container px-4">
            <h1 class="text-center mb-5 fw-bold "><span class="color-gradient">FAQ's</span></h1>

            <div class="accordion w-100" id="faqAccordion">

                <div class="accordion-item mb-3 shadow-sm rounded-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#f1">
                            What is CPU Scheduling?
                        </button>
                    </h2>
                    <div id="f1" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            CPU Scheduling is an operating system mechanism that decides **which process should run
                            next**
                            on the CPU.
                            Iska main goal hota hai CPU ko maximum utilize karna, waiting time aur response time ko kam
                            karna.
                        </div>
                    </div>
                </div>

                <div class="accordion-item mb-3 shadow-sm rounded-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#f2">
                            How does the FCFS algorithm work?
                        </button>
                    </h2>
                    <div id="f2" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            FCFS (First Come First Serve) algorithm simply executes processes in the **exact order they
                            arrive**.
                            Jo process pehle aata hai, wo pehle CPU par run hota hai — bilkul queue system ki tarah.
                        </div>
                    </div>
                </div>

                <div class="accordion-item mb-3 shadow-sm rounded-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#f3">
                            Where is Round Robin used?
                        </button>
                    </h2>
                    <div id="f3" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Round Robin algorithm mostly **time-sharing systems** me use hota hai, jahan har process ko
                            CPU ka equal time slice milta hai.
                            Isse system responsive rehta hai aur koi process CPU ko fully block nahi kar pata.
                        </div>
                    </div>
                </div>

                <div class="accordion-item mb-3 shadow-sm rounded-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#f4">
                            What is Priority Scheduling?
                        </button>
                    </h2>
                    <div id="f4" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Priority Scheduling me har process ko ek **priority value** di jaati hai,
                            aur CPU hamesha highest-priority process ko pehle execute karta hai.
                            Low-priority processes kabhi-kabhi delay bhi ho sakte hain (starvation issue).
                        </div>
                    </div>
                </div>

                <div class="accordion-item mb-3 shadow-sm rounded-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#f5">
                            What is Burst Time?
                        </button>
                    </h2>
                    <div id="f5" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Burst Time woh total time hota hai jo ek process **CPU par continuously execute** hone ke
                            liye
                            require karta hai.
                            Simple words me: CPU ko process ko complete karne me kitna time lagta hai.
                        </div>
                    </div>
                </div>

                <div class="accordion-item mb-3 shadow-sm rounded-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#f6">
                            What is the formula for Waiting Time?
                        </button>
                    </h2>
                    <div id="f6" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Waiting Time = Turnaround Time − Burst Time
                            Yani jitna time process ne CPU ki actual execution ke ilawa system me wait kiya —
                            exactly woh hi waiting time hota hai.
                        </div>
                    </div>
                </div>

                <div class="accordion-item mb-3 shadow-sm rounded-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#f7">
                            What is Turnaround Time?
                        </button>
                    </h2>
                    <div id="f7" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Turnaround Time process ke **arrival time se lekar completion time** tak ka total duration
                            hota hai.
                            Isme waiting time + execution time dono include hote hain.
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="mt-5 py-5 bg-dark text-white">
        <div class="container">

            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5 class="fw-bold">CPU Scheduling Simulator</h5>
                    <p class="text-white-50 small ps-5">Ek modern educational tool jo CPU algorithms ko visually samjhne
                        me madad karta hai.
                    </p>

                </div>

                <div class="col-md-4 mb-3 small">
                    <h6 class="fw-bold">Quick Links</h6>
                    <p><a href="#features" class=" text-white-50">Features</a></p>
                    <p><a href="#testimonials" class=" text-white-50">Testimonials</a></p>
                    <p><a href="#faq" class="text-white-50">FAQ</a></p>



                </div>

                <div class="col-md-4 mb-3 text-start">
                    <h6 class="fw-bold">More Info</h6>
                    <p class="small mb-1 text-white-50">Support: support@example.com</p>
                    <p class="small mb-1 text-white-50">Version 1.0.0</p>
                    <p class="small text-white-50">© 2025 All Rights Reserved</p>
                </div>
            </div>

        </div>
    </footer>

    <!-- LOGIN MODAL -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><span class="form-color-gradient">Sign in</span></h5><button type="button"
                        class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="../backend/LoginRegister/login.php" method="post" id="loginForm">
                        <div class="mb-3"><label class="form-label">Email</label><input type="email"
                                class="form-control" name="email" placeholder="you@example.com"></div>
                        <div class="mb-3"><label class="form-label">Password</label><input type="password"
                                class="form-control" name="password" placeholder="••••••"></div>
                        <div class="d-flex justify-content-between align-items-center">
                            <button type="submit" name="submit_login" class="submit-btn btn btn-primary loginaccount">
                                <span class="btn-text">Login</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- REGISTER MODAL -->
    <div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3">

                <div class="modal-header border-0">
                    <h5 class="modal-title"><span class="form-color-gradient">Sign Up</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form action="../backend/LoginRegister/register.php" method="POST" id="registerForm">

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="name" placeholder="Your Name">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" placeholder="you@example.com">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" placeholder="••••••">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" name="cpassword" placeholder="••••••">
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <button type="submit" name="submit_register" class="btn btn-primary create-account">Create
                                Account</button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>


    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>

</html>