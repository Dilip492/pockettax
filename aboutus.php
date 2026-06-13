<!DOCTYPE html>
<html lang="en">

<?php
include("head.php")
?>

<body>

    <?php
    include("header.php")
    ?>
    <!-- Hero -->
    <section class="hero-about" data-aos="fade-in" data-aos-duration="1000">
        <div class="tax-about-container">
            <h1 data-aos="fade-up" data-aos-duration="800">About Us</h1>
            <div class="breadcrumb" data-aos="fade-up" data-aos-duration="800" data-aos-delay="150">
                <a href="#">Home</a> <span>/</span> About Us
            </div>
        </div>
    </section>

    <!-- Floating Sidebar Socials -->
    <!-- <div class="social-float">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-tiktok"></i></a>
        <a href="#"><i class="far fa-envelope"></i></a>
    </div> -->
   

    <!-- ABOUT intro section: company history -->
    <!-- ABOUT US -->
    <section class="section-padding" data-aos="fade-up">
        <div class="tax-about-container">
            <div class="about-grid">
                <div class="about-text" data-aos="fade-right">
                    <div class="section-subtitle">ABOUT US</div>
                    <h2 class="section-title">A Brief Company Overview</h2>
                    <div class="gold-line"></div>

                    <p>
                        Pocket tax is a financial consulting and tax advisory firm serving clients across Canada since 2015.
                        Built on integrity, accuracy, and professionalism, we specialize in providing reliable tax and
                        accounting services for both individuals and businesses.
                    </p>

                    <p>
                        What sets us apart is our personalized approach. Every client receives dedicated attention,
                        customized financial guidance, and practical solutions tailored to their unique financial needs.
                    </p>

                    <p>
                        Based in Surrey, British Columbia, Pocket tax has expanded its reach nationwide, helping clients
                        achieve their financial goals with efficiency, transparency, and exceptional service.
                    </p>
                </div>

                <div class="about-img-box" data-aos="fade-left" data-aos-delay="100">
                    <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=800&q=80"
                        alt="Pocket tax Financial Consultation">

                    <div class="consult-card" data-aos="fade-up" data-aos-delay="250">
                        <h3>Need Professional Tax Advice?</h3>
                        <a href="#">
                            Get Started <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW WE WORK -->
    <div class="how-work-wrapper">
        <div class="how-img-side" data-aos="zoom-in-right" data-aos-duration="1000">
            <div class="overlay-text" data-aos="fade-up" data-aos-delay="200">
                Providing Trusted Tax Services Across Canada.
            </div>
        </div>

        <div class="how-content-side" data-aos="fade-left" data-aos-duration="900">
            <div class="section-subtitle">HOW WE WORK</div>

            <h2 class="section-title" style="color: #1e2a32;">
                Simple, Transparent, and Client-Focused
            </h2>

            <p>
                At Pocket tax, we believe accounting should be simple and stress-free.
                Our team works closely with every client to understand their financial goals,
                tax obligations, and business challenges in order to provide customized
                solutions at competitive rates.
            </p>

            <p>
                Through clear communication, hands-on support, and personalized service,
                we deliver a level of care that larger firms often cannot match.
                Our commitment to quality, reliability, and customer satisfaction is reflected
                in the trust our clients place in us and our consistent 5-star Google ratings.
            </p>

            <div class="feature-badges">

                <div class="badge-item" data-aos="flip-left" data-aos-delay="100">
                    <div class="badge-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <span>Trusted Tax Advisors</span>
                </div>

                <div class="badge-item" data-aos="flip-left" data-aos-delay="200">
                    <div class="badge-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <span>Client-Focused Service</span>
                </div>

            </div>

            <a href="#" class="btn-outline-accent" data-aos="zoom-in" data-aos-delay="250">
                Get a Free Consultation <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>

    <!-- OUR MISSION -->
    <section class="section-padding bg-light" data-aos="fade-up">
        <div class="tax-about-container">
            <div class="mission-grid">

                <div class="mission-img" data-aos="fade-right">
                    <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=800&q=80"
                        alt="Pocket tax Mission">

                    <div class="award-tag" data-aos="zoom-in-down" data-aos-delay="150">
                        <i class="fas fa-star"></i>
                        Trusted by Clients Across Canada with Consistent 5-Star Reviews
                    </div>
                </div>

                <div class="mission-text" data-aos="fade-left">
                    <div class="section-subtitle">OUR MISSION</div>

                    <h2 class="section-title">
                        Expertise You Can Trust
                    </h2>

                    <div class="gold-line"></div>

                    <p>
                        Our mission is to provide reliable, ethical, and professional tax
                        services that help individuals and businesses remain compliant while
                        maximizing their financial opportunities.
                    </p>

                    <p>
                        We offer comprehensive tax and accounting solutions, including personal
                        and business tax returns, investment income reporting, rental income
                        management, foreign income declarations, and guidance on available
                        deductions and tax credits.
                    </p>

                    <p>
                        Backed by years of industry experience and up-to-date tax knowledge,
                        our professionals deliver practical advice and personalized strategies
                        designed to support clients across all income levels and financial situations.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA Banner with WhatsApp -->
    <div class="cta-banner" data-aos="zoom-in-up" data-aos-duration="1000">
        <div class="tax-about-container">
            <h2 data-aos="fade-down">Contact us now and get your taxes done!</h2>
            <a href="#" class="btn-wa-big" data-aos="pulse" data-aos-delay="200"><i class="fab fa-whatsapp"></i> WhatsApp</a>
        </div>
    </div>

    <!-- Footer (exactly matching the description from image: quick links, hours, get in touch, peace of mind) -->
    <?php
    include('footer.php')
    ?>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 900,
            once: true,
            offset: 80,
            easing: 'ease-out-quad'
        });
    </script>
</body>

</html>