<!DOCTYPE html>
<html lang="en">
<?php include("head.php") ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Newcomer to Canada Tax – Pocket Tax</title>
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
</head>

<body>

    <?php include("header.php") ?>

    <!-- Hero Section -->
    <section class="hero-about" data-aos="fade-in" data-aos-duration="1000">
        <div class="tax-about-container">
            <h1 data-aos="fade-up" data-aos-duration="800">Newcomer to Canada Tax</h1>
            <div class="breadcrumb" data-aos="fade-up" data-aos-duration="800" data-aos-delay="150">
                <a href="index.php">Home</a> <span>/</span> <span>Newcomer to Canada Tax</span>
            </div>
        </div>
    </section>

    <!-- Service Detail Page - Enhanced -->
    <section class="service-detail-page">

        <!-- Floating Social -->
       

        <div class="service-main-container">

            <!-- LEFT CONTENT AREA -->
            <div class="service-content-area" data-aos="fade-up" data-aos-duration="700">
                <div class="service-feature-image">
                    <img src="https://taxbyash.com/wp-content/uploads/2022/12/student-1024x684.jpg" alt="Tax consultant helping newcomer" onerror="this.src='https://placehold.co/1200x600?text=Tax+Services'">
                </div>

                <h2 class="service-main-title">
                    First time filing income taxes in Canada? We can help
                </h2>

                <div class="service-fact-box">
                    <h3>📌 DID YOU KNOW?</h3>
                    <p>The Child Tax Benefit & GST/HST Credit could put money back in your pocket — even with zero income!</p>
                </div>

                <div class="service-text-content">
                    <h3>Why should you file an income tax return?</h3>
                    <ul>
                        <li>You get a refund of up to $900 (or more) with $0 income.</li>
                        <li>Moved to Canada before Dec 31st? You can get refunds without any income.</li>
                        <li>Receive benefits for qualifying dependents (Canada Child Benefit).</li>
                        <li>Any withheld taxes will be returned to you.</li>
                        <li>Start building your RRSP contribution limit for future savings.</li>
                    </ul>
                </div>
            </div>

            <!-- SIDEBAR - RIGHT -->
            <aside class="service-sidebar">
                <!-- Tax Services Menu -->
                <div class="service-widget" data-aos="fade-left" data-aos-duration="600">
                    <h3>📋 Tax Services</h3>
                    <ul>
                        <li><a href="newcomer.php">Newcomer to Canada</a></li>
                        <li><a href="studenttax.php">Students Tax Filing</a></li>
                        <li><a href="self-employed.php">Self-employment</a></li>
                        <li><a href="uber.php">Uber/Skip Tax Returns</a></li>
                        <li><a href="truck.php">Truck Drivers Tax Filing</a></li>
                        <li><a href="individual.php">Individual Tax Return</a></li>
                        <li><a href="smallbusiness.php">Corporation/Small-Business</a></li>
                        <li><a href="bookkeping.php">Bookkeeping</a></li>
                        <li><a href="budgeting.php">Budgeting</a></li>
                        <li><a href="audits.php">CRA Reviews/Audits</a></li>
                    </ul>
                </div>

                <!-- Contact Box -->
                <div class="service-contact-box" data-aos="fade-left" data-aos-duration="600" data-aos-delay="100">
                    <h3>📞 Have Any Question?</h3>
                    <p>Contact us now and get your taxes done!</p>
                    <div class="contact-item">
                        <i class="fas fa-phone-alt"></i>
                        <span>778-865-3124</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>pockettax@gmail.com</span>
                    </div>
                </div>

                <!-- Empty / Promo Widget -->
                <div class="service-empty-widget" data-aos="fade-left" data-aos-duration="600" data-aos-delay="150">
                    <!-- Content via CSS pseudo-element -->
                </div>

                <!-- Follow Us Widget -->
                <div class="service-widget" data-aos="fade-left" data-aos-duration="600" data-aos-delay="200">
                    <h3>📱 Follow Us On</h3>
                    <div class="service-follow-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <!-- <a href="#"><i class="fab fa-tiktok"></i></a> -->
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </aside>

        </div>

        <!-- Floating WhatsApp Button -->
        <a href="#" class="service-whatsapp-btn" target="_blank">
            <i class="fab fa-whatsapp"></i>
        </a>

    </section>

      <!-- CTA Banner with WhatsApp -->
    <div class="cta-banner" data-aos="zoom-in-up" data-aos-duration="1000">
        <div class="tax-about-container">
            <h2 data-aos="fade-down">Contact us now and get your taxes done!</h2>
            <a href="#" class="btn-wa-big" data-aos="pulse" data-aos-delay="200"><i class="fab fa-whatsapp"></i> WhatsApp</a>
        </div>
    </div>

    <?php include("footer.php") ?>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 900,
            once: true,
            offset: 60,
            easing: 'ease-out-cubic'
        });

        window.addEventListener('load', function() {
            AOS.refresh();
        });
    </script>
</body>

</html>