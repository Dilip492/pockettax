<!DOCTYPE html>
<html lang="en">


<?php
include('head.php')
?>

<body>


  <?php
  include("header.php")
  ?>

  <!-- Hero -->
  <section class="hero-about" data-aos="fade-in" data-aos-duration="1000">
    <div class="tax-about-container">
      <h1 data-aos="fade-up" data-aos-duration="800">Frequently Ask Questions</h1>
      <div class="breadcrumb" data-aos="fade-up" data-aos-duration="800" data-aos-delay="150">
        <a href="#">Home</a> <span>/</span>FAQ
      </div>
    </div>
  </section>


  <!-- ══ FAQ CONTENT ══ -->
  <section class="faq-section">
    <div class="faq-wrap">
      <p class="faq-eyebrow">FAQ</p>
      <h2 class="faq-title">General Question</h2>
      <div class="faq-divider"></div>

      <!-- Q1 -->
      <div class="accordion-item open" id="faq1">
        <div class="accordion-header" onclick="toggleFaq('faq1')">
          <h3>1. Can I file tax returns in Canada on Study/Work Permit?</h3>
          <div class="accordion-icon"><i class="fas fa-chevron-up"></i></div>
        </div>
        <div class="accordion-body">
          <p>Yes, study permit/work permit holders are eligible to file their tax-returns in Canada from the day they receive their permit and receive tax refunds.</p>
        </div>
      </div>

      <!-- Q2 -->
      <div class="accordion-item" id="faq2">
        <div class="accordion-header" onclick="toggleFaq('faq2')">
          <h3>2. Can I file taxes for the first year if I moved to Canada in December?</h3>
          <div class="accordion-icon"><i class="fas fa-chevron-down"></i></div>
        </div>
        <div class="accordion-body">
          <p>Yes, you are eligible to file first year tax returns if you moved to Canada at any time on/before December 31st. You can receive refunds up-to $900.</p>
        </div>
      </div>

      <!-- Q3 -->
      <div class="accordion-item" id="faq3">
        <div class="accordion-header" onclick="toggleFaq('faq3')">
          <h3>3. Can I file taxes with no income in Canada?</h3>
          <div class="accordion-icon"><i class="fas fa-chevron-down"></i></div>
        </div>
        <div class="accordion-body">
          <p>Yes, with $0 income you are still eligible to file tax returns in Canada and get refunds of up to $700 from the Government of Canada.</p>
        </div>
      </div>

      <!-- Q4 -->
      <div class="accordion-item" id="faq4">
        <div class="accordion-header" onclick="toggleFaq('faq4')">
          <h3>4. What expenses can I claim working as an uber/skip the dishes driver?</h3>
          <div class="accordion-icon"><i class="fas fa-chevron-down"></i></div>
        </div>
        <div class="accordion-body">
          <ol>
            <li><strong>List of most common tax-deductible expenses:</strong></li>
          </ol>
          <ul>
            <li>Gas, Oil, Washer Fluid, Brake Fluid, and other maintenance expenses</li>
            <li>Tires (balancing/installation)</li>
            <li>Repairs and oil change expense</li>
            <li>Lease payment</li>
            <li>Car washes</li>
            <li>App Fees (service fee, booking fee and other)</li>
            <li>Supplies</li>
            <li>Phone expenses</li>
          </ul>
        </div>
      </div>

      <!-- Q5 -->
      <div class="accordion-item" id="faq5">
        <div class="accordion-header" onclick="toggleFaq('faq5')">
          <h3>5. What is GST Credit?</h3>
          <div class="accordion-icon"><i class="fas fa-chevron-down"></i></div>
        </div>
        <div class="accordion-body">
          <p>The goods and services tax/harmonized sales tax (GST/HST) credit is a tax-free quarterly payment that helps individuals and families with low and modest incomes offset the GST or HST that they pay.</p>
          <p>For the 2021 base year (payment period from July 2022 to June 2023), you could get up to:</p>
          <ul class="amount-list">
            <li>$467 if you are single</li>
            <li>$612 if you are married or have a common-law partner</li>
            <li>$161 for each child under the age of 19</li>
          </ul>
        </div>
      </div>

      <!-- Q6 -->
      <div class="accordion-item" id="faq6">
        <div class="accordion-header" onclick="toggleFaq('faq6')">
          <h3>6. Welcome Canada?</h3>
          <div class="accordion-icon"><i class="fas fa-chevron-down"></i></div>
        </div>
        <div class="accordion-body">
          <p>Welcome to Canada Benefit or Landing benefit in Canada is the benefit for the people who move to Canada in December, or have not worked in the year that they moved to Canada in.</p>
          <p>They still receive a GST/HST Refund and Provincial Tax Refund which totals up-to $900 in refunds.</p>
          <p>So without working, or just by moving to Canada in December people receive up-to $900 from the Government of Canada, which people tend to call Welcome to Canada.</p>
        </div>
      </div>

    </div>
  </section>

  <section class="tax-contact-cta-section">
    <div class="tax-contact-overlay"></div>

    <div class="tax-contact-container">
      <div class="tax-contact-content">

        <h2 class="tax-contact-title" data-aos="fade-up">
          Contact us now and get your taxes done!
        </h2>

        <a href="https://wa.me/7788653124"
          class="tax-contact-whatsapp-btn"
          data-aos="zoom-in"
          data-aos-delay="200">
          <i class="fab fa-whatsapp"></i>
          WhatsApp
        </a>

      </div>
    </div>
  </section>

  <!-- ══ FOOTER ══ -->
  <?php
  include("footer.php")
  ?>

  <script>
    function toggleFaq(id) {
      const item = document.getElementById(id);
      const isOpen = item.classList.contains('open');
      // Close all
      document.querySelectorAll('.accordion-item').forEach(el => {
        el.classList.remove('open');
        el.querySelector('.accordion-icon i').className = 'fas fa-chevron-down';
      });
      // Open clicked if it was closed
      if (!isOpen) {
        item.classList.add('open');
        item.querySelector('.accordion-icon i').className = 'fas fa-chevron-up';
      }
    }
  </script>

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