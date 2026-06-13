<!DOCTYPE html>
<html lang="en">

<?php
include('head.php')
?>


<!-- This is home sections style  -->
<style>
    .tax-banner-section {
        position: relative;
        height: 100vh;
        min-height: 900px;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        overflow: hidden;
    }

    .tax-banner-section::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: url('images/home_bann.jpg');
        background-size: cover;
        background-position: center;
        animation:
            taxSliderAnimation 15s infinite,
            taxZoomAnimation 15s infinite;
        z-index: -2;
    }

    .tax-banner-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, .55);
        z-index: -1;
    }

    .tax-banner-wrapper {
        width: 100%;
        max-width: 1200px;
        margin: auto;
        padding: 0 50px;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        text-align: right;
    }

    .tax-banner-subtitle {
        color: #f5a623;
        font-size: 16px;
        letter-spacing: 3px;
        margin-bottom: 20px;
        text-transform: uppercase;
    }

    .tax-banner-title {
        color: #ffffff;
        font-size: 60px;
        font-weight: 800;
        line-height: 1.2;
        max-width: 650px;
    }

    #tax-rotating-text {
        display: block;
        color: #f5a623;
        transition: .4s ease;
    }

    .tax-banner-description {
        color: #ffffff;
        font-size: 16px;
        max-width: 600px;
        margin: 30px 0;
        line-height: 1.8;
    }

    .tax-banner-button {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #f5a623;
        color: #ffffff;
        text-decoration: none;
        padding: 18px 40px;
        border-radius: 12px;
        font-weight: 600;
        transition: .4s;
    }

    .tax-banner-button:hover {
        background: #ffffff;
        color: #0d233f;
    }

    @keyframes taxSliderAnimation {

        0%,
        30% {
            background-image: url('https://taxbyash.com/wp-content/uploads/2023/01/homeb_2.jpg');
        }

        33%,
        63% {
            background-image: url('https://taxbyash.com/wp-content/uploads/2023/01/homeb_1.jpg');
        }

        66%,
        100% {
            background-image: url('https://taxbyash.com/wp-content/uploads/2022/12/home_bann.jpg');
        }
    }

    @keyframes taxZoomAnimation {
        0% {
            transform: scale(1);
        }

        100% {
            transform: scale(1.15);
        }
    }

    @media (max-width:768px) {

        .tax-banner-section {
            min-height: 700px;
        }

        .tax-banner-wrapper {
            text-align: center;
            align-items: center;
            padding: 20px;
        }

        .tax-banner-title {
            font-size: 42px;
        }

        .tax-banner-description {
            font-size: 16px;
        }

        .tax-banner-button {
            padding: 15px 30px;
        }
    }
</style>

<body>

    <?php
    include("header.php")
    ?>


    <section class="tax-banner-section">


        <div class="tax-banner-overlay"></div>

        <div class="tax-banner-wrapper">

            <h5 class="tax-banner-subtitle" data-aos="fade-left">
                WE'RE TAX SPECIALIST
            </h5>

            <h1 class="tax-banner-title" data-aos="fade-left" data-aos-delay="200">
                Providing You
                <span id="tax-rotating-text">
                    A Professional Team
                </span>
            </h1>

            <p class="tax-banner-description"
                data-aos="fade-left"
                data-aos-delay="400">

                Canada's leading tax services for personal and business returns.
                We keep it simple, we keep it professional.

            </p>

            <a href="#"
                class="tax-banner-button"
                data-aos="fade-left"
                data-aos-delay="600">

                Get Connected

                <i class="fas fa-arrow-right"></i>

            </a>

        </div>

    </section>



    <!-- MESSAGE FORM + UNIQUE QUALITIES section (exactly as per image) -->
    <div class="section-padding" data-aos="fade-up">
        <div class="container">
            <!-- <div class="form-quality-grid"> -->
            <!-- Left side: SEND A MESSAGE / Request a call back with enhanced animations -->
            <!-- <div class="card-form" data-aos="fade-right" data-aos-duration="1000" data-aos-easing="ease-out-cubic">
                    <h3 data-aos="zoom-in" data-aos-duration="600" data-aos-delay="100">SEND A MESSAGE</h3>
                    <p data-aos="fade-up" data-aos-duration="500" data-aos-delay="200">Request a call back</p>
                    <form>
                        <div class="form-group" data-aos="fade-up" data-aos-duration="500" data-aos-delay="250">
                            <input type="text" placeholder="Name" required>
                        </div>
                        <div class="form-group" data-aos="fade-up" data-aos-duration="500" data-aos-delay="300">
                            <input type="email" placeholder="Email" required>
                        </div>
                        <div class="form-group" data-aos="fade-up" data-aos-duration="500" data-aos-delay="350">
                            <input type="tel" placeholder="Phone">
                        </div>
                        <div class="form-group" data-aos="fade-up" data-aos-duration="500" data-aos-delay="400">
                            <textarea placeholder="Brief Description"></textarea>
                        </div>
                        <div class="captcha-box" data-aos="flip-left" data-aos-duration="700" data-aos-delay="450">
                            <i class="far fa-check-square"></i> I'm not a robot
                        </div>
                        <button type="submit" class="btn-quote" data-aos="pulse" data-aos-duration="800" data-aos-delay="500" data-aos-interaction="once">
                            Get a Quote <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div> -->

            <!-- Right side: Unique Qualities + highlight banner with rich animations -->
            <!-- <div data-aos="fade-left" data-aos-duration="1000" data-aos-easing="ease-out-cubic">
                        <div class="section-subtitle" data-aos="slide-right" data-aos-duration="600" data-aos-delay="100">Unique Qualities of Tax by Ash</div>
                        <div class="qualities-grid">
                            <div class="quality-item" data-aos="flip-up" data-aos-duration="700" data-aos-delay="150">
                                <i class="fas fa-map-marked-alt" data-aos="zoom-in" data-aos-duration="400" data-aos-delay="200"></i>
                                <h4>Serving Canada-wide</h4>
                                <p>Tax filing support across all provinces</p>
                            </div>
                            <div class="quality-item" data-aos="flip-up" data-aos-duration="700" data-aos-delay="250">
                                <i class="fas fa-home" data-aos="zoom-in" data-aos-duration="400" data-aos-delay="300"></i>
                                <h4>Taxes Done at the Comfort of Home!</h4>
                                <p>100% remote & paperless process</p>
                            </div>
                            <div class="quality-item" data-aos="flip-up" data-aos-duration="700" data-aos-delay="350">
                                <i class="fas fa-file-signature" data-aos="zoom-in" data-aos-duration="400" data-aos-delay="400"></i>
                                <h4>E-file certified by CRA</h4>
                                <p>Fast, secure, NETFILE authorized</p>
                            </div>
                            <div class="quality-item" data-aos="flip-up" data-aos-duration="700" data-aos-delay="450">
                                <i class="fas fa-users" data-aos="zoom-in" data-aos-duration="400" data-aos-delay="500"></i>
                                <h4>Over 1000+ Clients</h4>
                                <p>Trusted by individuals and businesses</p>
                            </div>
                        </div>

                    </div> -->
            <div class="form-quality-grid">

                <!-- Qualities Section -->
                <div class="qualities-wrapper">

                    <div class="section-subtitle">
                        Unique Qualities of Tax by Ash
                    </div>

                    <div class="qualities-grid">

                        <div class="quality-item">
                            <i class="fas fa-layer-group"></i>
                            <h4>Serving Canada-wide</h4>
                        </div>

                        <div class="quality-item">
                            <i class="fas fa-home"></i>

                            <a href="checklist.php">
                                <h4>Taxes Done at the Comfort of Home!</h4>
                            </a>
                        </div>

                        <div class="quality-item">
                            <i class="fas fa-award"></i>
                            <h4>E-file certified by CRA</h4>
                        </div>

                        <div class="quality-item">
                            <i class="fas fa-users"></i>
                            <a href="testimonial.php">
                                <h4>Over 1000+ Clients</h4>
                            </a>
                        </div>

                    </div>

                </div>

                <!-- Form -->
                <div class="card-form" data-aos="fade-right" data-aos-duration="1000" data-aos-easing="ease-out-cubic">
                    <h3 data-aos="zoom-in" data-aos-duration="600" data-aos-delay="100">SEND A MESSAGE</h3>
                    <p data-aos="fade-up" data-aos-duration="500" data-aos-delay="200">Request a call back</p>
                    <form>
                        <div class="form-group" data-aos="fade-up" data-aos-duration="500" data-aos-delay="250">
                            <input type="text" placeholder="Name" required>
                        </div>
                        <div class="form-group" data-aos="fade-up" data-aos-duration="500" data-aos-delay="300">
                            <input type="email" placeholder="Email" required>
                        </div>
                        <div class="form-group" data-aos="fade-up" data-aos-duration="500" data-aos-delay="350">
                            <input type="tel" placeholder="Phone">
                        </div>
                        <div class="form-group" data-aos="fade-up" data-aos-duration="500" data-aos-delay="400">
                            <textarea placeholder="Brief Description"></textarea>
                        </div>
                        <div class="captcha-box" data-aos="flip-left" data-aos-duration="700" data-aos-delay="450">
                            <i class="far fa-check-square"></i> I'm not a robot
                        </div>
                        <button type="submit" class="btn-quote" data-aos="pulse" data-aos-duration="800" data-aos-delay="500" data-aos-interaction="once">
                            Get a Quote <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>

            </div>
            <!-- </div> -->
        </div>
    </div>

    <div class="highlight-banner" data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="550">
        <a href="checklist.php">
            <h3 data-aos="fade-right" data-aos-duration="600" data-aos-delay="650">You Earned it, <br> We will Help you Keep it!!</h3>
        </a>
    </div>

    <!-- OUR SERVICES section: exactly what we provide + service list (10 items) -->
    <section class="section-padding" style="background: var(--light-bg);" data-aos="fade-up">
        <div class="container">
            <div class="section-subtitle" style="text-align: center;">OUR SERVICES</div>
            <h2 class="section-title" style="font-size: 36px; font-weight: 800; color: var(--primary-dark);text-align:center">What We Provide</h2>

            <p class="descr-text">
                Getting ready to file for your annual taxes? Let us help you with that! <br><br>
                Experienced in personal and business tax returns, we have the expertise to ensure your taxes are filed with all of the applicable tax credits and deductions. We also value client communications and keep you well-informed, with minimal effort on your end.<br><br>
                Our clients have peace of mind, knowing that their taxes will be filed in a timely and efficient manner to achieve the highest tax savings and maximum returns possible.
            </p>

            <div class="services-grid" data-aos="fade-up" data-aos-delay="120">
                <div class="service-card"><i class="fas fa-user-plus"></i>
                    <a href="newcomer.php">
                        <h4>Newcomer to Canada</h4>
                    </a>

                </div>
                <div class="service-card"><i class="fas fa-graduation-cap"></i>
                    <a href="studenttax.php">
                        <h4>Student tax filing</h4>
                    </a>
                </div>
                <div class="service-card"><i class="fas fa-briefcase"></i>
                    <a href="self-employed.php">
                        <h4>Self-employed</h4>
                    </a>
                </div>
                <div class="service-card"><i class="fas fa-car"></i>
                    <a href="uber.php">
                        <h4>Uber/Skip Tax Returns</h4>
                    </a>
                </div>
                <div class="service-card"><i class="fas fa-truck"></i>
                    <a href="truck.php">
                        <h4>Truck Drivers Tax filing</h4>
                    </a>
                </div>
                <div class="service-card"><i class="fas fa-user-check"></i>
                    <a href="individual.php">
                        <h4>Individual tax returns</h4>
                    </a>
                </div>
                <div class="service-card"><i class="fas fa-store"></i>
                    <a href="smallbusiness.php">
                        <h4>Small Business</h4>
                    </a>
                </div>
                <div class="service-card"><i class="fas fa-book"></i>
                    <a href="bookkeping.php">
                        <h4>Bookkeeping</h4>
                    </a>
                </div>
                <div class="service-card"><i class="fas fa-chart-line"></i>
                    <a href="budgeting.php">
                        <h4>Budgeting</h4>
                    </a>
                </div>
                <div class="service-card"><i class="fas fa-search"></i>
                    <a href="audits.php">
                        <h4>CRA Reviews / Audits</h4>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <section class="stats-section">

        <div class="stats-container">

            <div class="stat-box" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h2>5,000<sup>+</sup></h2>
                <p>Returns Filed</p>
            </div>

            <div class="stat-box" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-icon">
                    <i class="fas fa-user"></i>
                </div>
                <h2>1,500<sup>+</sup></h2>
                <p>Clients Served</p>
            </div>

            <div class="stat-box" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-icon">
                    <i class="fas fa-award"></i>
                </div>
                <h2>5<sup>+</sup></h2>
                <p>Years Experience</p>
            </div>

            <div class="stat-box" data-aos="fade-up" data-aos-delay="400">
                <div class="stat-icon">
                    <i class="fas fa-user-friends"></i>
                </div>
                <h2>10<sup>+</sup></h2>
                <p>Serving Provinces</p>
            </div>

        </div>

    </section>


    <section class="vision-section">

        <div class="vision-container">

            <!-- Left Content -->
            <div class="vision-content" data-aos="fade-right" data-aos-duration="1200">

                <span class="vision-subtitle">
                    COMPANY'S VISION
                </span>

                <h2 class="vision-title">
                    Leading The Best Tax
                    Advisor Team.
                </h2>

                <div class="vision-line"></div>

                <p class="vision-text">
                    Serving our clients with <strong>utmost care</strong>
                    and <strong>efficiency</strong> while keeping
                    confidentiality intact.
                </p>

            </div>

            <!-- Right Content -->
            <div class="vision-features">

                <div class="vision-box"
                    data-aos="fade-left"
                    data-aos-delay="100">
                    <i class="fas fa-check"></i>
                    <span>First-Class Tax Solution</span>
                </div>

                <div class="vision-box"
                    data-aos="fade-left"
                    data-aos-delay="250">
                    <i class="fas fa-check"></i>
                    <span>Tax Consultation for Business</span>
                </div>

                <div class="vision-box"
                    data-aos="fade-left"
                    data-aos-delay="400">
                    <i class="fas fa-check"></i>
                    <span>Best Tax & Financial Planning</span>
                </div>

            </div>

        </div>

    </section>
    <!-- FOOTER (Quick Links, Working Hours, Get In Touch) exactly as described in the image -->


    <?php
    include('footer.php')

    ?>


    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
            offset: 60,
            easing: 'ease-out-quad'
        });

        // Additional entrance effect for hero background particles (optional visual flair)
        document.addEventListener('DOMContentLoaded', function() {
            const heroSection = document.querySelector('.hero-tax');
            if (heroSection) {
                heroSection.style.backgroundSize = 'cover';
                heroSection.style.backgroundPosition = 'center';
            }
        });
    </script>
    <script>
        const taxTextList = [
            "A Professional Team",
            "Serving Across Canada",
            "Paperless Service"
        ];

        let taxCounter = 0;

        const taxTextElement =
            document.getElementById("tax-rotating-text");

        setInterval(() => {

            taxCounter++;

            if (taxCounter >= taxTextList.length) {
                taxCounter = 0;
            }

            taxTextElement.style.opacity = "0";

            setTimeout(() => {

                taxTextElement.innerHTML =
                    taxTextList[taxCounter];

                taxTextElement.style.opacity = "1";

            }, 300);

        }, 2500);
    </script>




    <script>
        // ============================================
        // STATS COUNTER WITH SCROLL TRIGGER
        // Counters start only when user scrolls to the stats section
        // ============================================

        document.addEventListener('DOMContentLoaded', function() {

            // Get the stats section element
            const statsSection = document.querySelector('.stats-section');

            // Flag to track if counters have started
            let countersStarted = false;

            // Store counter elements and their target values
            let counterElements = [];

            // Function to initialize counters (get all stat numbers)
            function initCounters() {
                const counters = document.querySelectorAll('.stat-box h2');

                counters.forEach(counter => {
                    // Get the raw number from text (remove any existing sup or formatting)
                    let rawText = counter.innerText.replace(/[^0-9]/g, '');
                    let target = parseInt(rawText, 10);

                    // Store original target value as data attribute
                    if (!counter.hasAttribute('data-target')) {
                        counter.setAttribute('data-target', target);
                        // Reset display to 0 initially
                        counter.innerHTML = '0<sup>+</sup>';
                    }

                    counterElements.push({
                        element: counter,
                        target: target,
                        current: 0,
                        animated: false
                    });
                });
            }

            // Function to animate a single counter
            function animateCounter(counterObj) {
                if (counterObj.animated) return;

                counterObj.animated = true;
                const target = counterObj.target;
                const element = counterObj.element;
                let current = 0;
                const increment = target / 80; // Smooth animation over ~80 frames
                const duration = 4000; // 2 seconds animation
                const stepTime = duration / 80;

                const updateCounter = () => {
                    current += increment;
                    if (current < target) {
                        element.innerHTML = Math.floor(current).toLocaleString() + '<sup>+</sup>';
                        requestAnimationFrame(updateCounter);
                    } else {
                        element.innerHTML = target.toLocaleString() + '<sup>+</sup>';
                    }
                };

                requestAnimationFrame(updateCounter);
            }

            // Function to start all counters
            function startAllCounters() {
                if (countersStarted) return;

                countersStarted = true;

                counterElements.forEach(counterObj => {
                    animateCounter(counterObj);
                });
            }

            // Initialize counters on page load (but don't start animation yet)
            initCounters();

            // Use Intersection Observer to detect when stats section becomes visible
            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && !countersStarted) {
                        // Section is visible, start counters
                        startAllCounters();
                        // Optional: unobserve after starting to save resources
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.3, // Trigger when 30% of the section is visible
                rootMargin: "0px 0px -50px 0px" // Slight adjustment for better timing
            });

            // Observe the stats section
            if (statsSection) {
                observer.observe(statsSection);
            }

            // Fallback: If Intersection Observer is not supported, start counters after delay
            if (!window.IntersectionObserver) {
                setTimeout(startAllCounters, 500);
            }
        });
    </script>

    <script>
        function openMenu() {
            document.getElementById("mobileMenu").classList.add("active");
        }

        function closeMenu() {
            document.getElementById("mobileMenu").classList.remove("active");
        }
    </script>

</body>

</html>