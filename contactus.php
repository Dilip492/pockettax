<!DOCTYPE html>
<html lang="en">
<?php include("head.php") ?>

<!-- Contact Us -->

<body>

    <?php include("header.php") ?>

    <!-- Hero Section -->
  <section class="hero-about" data-aos="fade-in" data-aos-duration="1000">
        <div class="tax-about-container">
            <h1 data-aos="fade-up" data-aos-duration="800">Contact Us</h1>
            <div class="breadcrumb" data-aos="fade-up" data-aos-duration="800" data-aos-delay="150">
                <a href="#">Home</a> <span>/</span> Contact Us
            </div>
        </div>
    </section>

    <!-- Main Contact Content - Enhanced -->
    <div class="tax-contact-section">

        <!-- Contact Form - Enhanced -->
        <div class="tax-form-card" data-aos="fade-right" data-aos-duration="700">
            <h2>Send us a message</h2>

            <div class="tax-form-row">
                <input type="text" placeholder="First Name" />
                <input type="text" placeholder="Last Name" />
            </div>

            <div class="tax-form-row">
                <input type="email" placeholder="Email Address" />
                <input type="text" placeholder="Subject" />
            </div>

            <div class="tax-full-row">
                <textarea placeholder="How can we help you?"></textarea>
            </div>

            <div class="tax-recaptcha-row">
                <input type="checkbox" id="robot" />
                <label for="robot">I'm not a robot</label>
            </div>

            <button class="tax-btn-quote">Get a Quote <i class="fas fa-arrow-right"></i></button>
        </div>

        <!-- Contact Info - Enhanced -->
        <div class="tax-contact-info" data-aos="fade-left" data-aos-duration="700">
            <div class="tax-eyebrow">Get In Touch</div>
            <h2>We'd Love to Hear From You.</h2>
            <div class="tax-gold-divider"></div>

            <div class="tax-info-items">

                <div class="tax-info-item">
                    <div class="tax-info-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div class="tax-info-text">
                        <h4>Call Us</h4>
                        <p>778-865-3124</p>
                    </div>
                </div>

                <div class="tax-info-item">
                    <div class="tax-info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="tax-info-text">
                        <h4>Email Address</h4>
                        <p>taxbyash@gmail.com</p>
                    </div>
                </div>

                <div class="tax-info-item">
                    <div class="tax-info-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="tax-info-text">
                        <h4>Office Location</h4>
                        <p>Unit 201 - 13766 72 Ave, Surrey, BC</p>
                    </div>
                </div>

                <div class="tax-info-item">
                    <div class="tax-info-icon">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <div class="tax-info-text">
                        <h4>WhatsApp</h4>
                        <p>+1 778-865-3124</p>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <!-- Business Hours Section - Enhanced -->
    <div class="tax-hours-section" data-aos="fade-up" data-aos-duration="600">
        <div class="tax-hours-card">
            <div class="tax-hours-text">
                <h3>Working Hours</h3>
                <p>Visit us during business hours or schedule an appointment</p>
            </div>
            <div class="tax-hours-list">
                <div class="tax-hour-item">
                    <div class="day">Monday - Friday</div>
                    <div class="time">9:00 AM – 6:00 PM</div>
                </div>
                <div class="tax-hour-item">
                    <div class="day">Saturday</div>
                    <div class="time">9:00 AM – 5:00 PM</div>
                </div>
                <div class="tax-hour-item">
                    <div class="day">Sunday</div>
                    <div class="time">Closed</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Map Section - New Enhanced -->
    <div class="tax-map-section" data-aos="fade-up" data-aos-duration="700" data-aos-delay="100">
        <div class="tax-map-container">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2617.218117460862!2d-122.85201368443117!3d49.0280429793079!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x5485d37b7f3a8c1d%3A0x4f8e7a6b3c2a1e9f!2s13766%2072%20Ave%2C%20Surrey%2C%20BC%20V3W%209J7!5e0!3m2!1sen!2sca!4v1700000000000!5m2!1sen!2sca" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>

    <?php include("footer.php") ?>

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