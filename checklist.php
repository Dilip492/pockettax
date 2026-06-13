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
            <h1 data-aos="fade-up" data-aos-duration="800">Checklist</h1>
            <div class="breadcrumb" data-aos="fade-up" data-aos-duration="800" data-aos-delay="150">
                <a href="#">Home</a> <span>/</span>Checklist
            </div>
        </div>
    </section>

    <div id="page">




        <!-- Download button area -->
        <div class="download-area">
            <a href="#" class="btn-download" id="downloadDummyBtn">
                <i class="fas fa-arrow-alt-circle-down"></i> Download Blank PDF Form
            </a>
        </div>

        <!-- Multi-step form container -->
        <div class="form-container">
            <div class="ff-step-header">
                <div class="ff-el-progress-status" id="stepStatus">Step 1 of 5</div>
                <div class="ff-el-progress">
                    <div class="ff-el-progress-bar" id="progressBarFill" style="width: 0%;"></div>
                </div>
            </div>

            <form id="taxChecklistForm">
                <!-- Step 1: preliminary questions -->
                <div class="step active-step" data-step="1">
                    <div class="form-group">
                        <label class="required-star">1. Do you want to file taxes in Canada?</label>
                        <div class="radio-group">
                            <label><input type="radio" name="fileCanada" value="Yes" required> Yes</label>
                            <label><input type="radio" name="fileCanada" value="No"> No</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="required-star">2. Are you married?</label>
                        <div class="radio-group">
                            <label><input type="radio" name="married" value="Yes"> Yes</label>
                            <label><input type="radio" name="married" value="No"> No</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="required-star">3. Were you self-employed (Skip, Uber, Doordash, etc.)?</label>
                        <div class="radio-group">
                            <label><input type="radio" name="selfEmployed" value="Yes"> Yes</label>
                            <label><input type="radio" name="selfEmployed" value="No"> No</label>
                        </div>
                    </div>
                    <div class="flex-btns">
                        <button type="button" class="btn-prev" disabled style="opacity:0.5">Previous</button>
                        <button type="button" class="btn-next">Next <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- Step 2: Personal & Identification (Page 1 - major fields) -->
                <div class="step" data-step="2">
                    <h3 class="section-title">📄 Personal Information</h3>
                    <div class="form-row"><input type="text" name="fullName" placeholder="Full Name" class="form-control"></div>
                    <div class="form-row"><input type="text" name="yearsFiling" placeholder="Years filing taxes for (e.g., 2023,2024)"></div>
                    <div class="form-row"><input type="text" name="reference" placeholder="Reference (optional)"></div>
                    <div class="form-group">
                        <label class="required-star">Have we filed your taxes before?</label>
                        <div class="radio-group"><label><input type="radio" name="filedBefore" value="yes"> Yes</label><label><input type="radio" name="filedBefore" value="no"> No</label></div>
                    </div>
                    <div class="form-group">
                        <label class="required-star">Do you have a CRA account?</label>
                        <div class="radio-group"><label><input type="radio" name="craAccount" value="yes"> Yes</label><label><input type="radio" name="craAccount" value="no"> No</label></div>
                    </div>
                    <div class="form-group"><label>Authorize us (RepID: 68CZ76M, Level 2)</label>
                        <div class="checkbox-group"><label><input type="checkbox" name="authorizeRep" value="Yes"> Yes, I authorize</label></div>
                    </div>
                    <hr>
                    <h4>🆔 Identification</h4>
                    <div class="form-row"><input type="text" name="sin" placeholder="Social Insurance Number (SIN)"></div>
                    <div class="form-row"><input type="email" name="email" placeholder="Email address *" required></div>
                    <div class="form-row"><input type="tel" name="phone" placeholder="Phone number *" required></div>
                    <div class="form-row"><input type="text" name="statusCanada" placeholder="Status in Canada (e.g., PR, Citizen, Work Permit)"></div>
                    <div class="form-row"><input type="text" name="entryDate" placeholder="Date of entry to Canada (dd/mm/yyyy)"></div>
                    <div class="form-row"><textarea name="address" rows="2" placeholder="Current address"></textarea></div>
                    <div class="form-group"><label class="required-star">Did you change province in the tax year?</label>
                        <div class="radio-group"><label><input type="radio" name="changedProvince" value="yes"> Yes</label><label><input type="radio" name="changedProvince" value="no"> No</label></div>
                    </div>
                    <div class="form-row"><textarea name="provinceDetails" placeholder="If yes, provide details"></textarea></div>
                    <div class="form-group"><label class="required-star">Filing taxes for the first time?</label>
                        <div class="radio-group"><label><input type="radio" name="firstTimeFiler" value="yes"> Yes</label><label><input type="radio" name="firstTimeFiler" value="no"> No</label></div>
                    </div>
                    <div class="flex-btns"><button type="button" class="btn-prev">Previous</button><button type="button" class="btn-next">Next</button></div>
                </div>

                <!-- Step 3: Employment / T4 / WFH + Education + Marital section -->
                <div class="step" data-step="3">
                    <h3 class="section-title">💼 Employment & Education</h3>
                    <div class="form-group"><label>T4 slips details (number of jobs, years)</label><textarea name="t4Details" rows="2" placeholder="Mention employer(s) and years"></textarea></div>
                    <div class="form-group"><label>Work from home?</label>
                        <div class="radio-group"><label><input type="radio" name="wfh" value="yes"> Yes</label><label><input type="radio" name="wfh" value="no"> No</label></div>
                    </div>
                    <div class="form-row"><input type="text" name="wfhMonths" placeholder="# of months worked from home"></div>
                    <div class="form-group"><label>Claiming WFH expenses?</label>
                        <div class="radio-group"><label><input type="radio" name="claimWfh" value="yes"> Yes</label><label><input type="radio" name="claimWfh" value="no"> No</label></div>
                    </div>
                    <div class="form-row"><textarea name="wfhDetails" placeholder="If yes, provide expense details (internet, utilities, etc)"></textarea></div>
                    <hr>
                    <h4>🎓 Education details</h4>
                    <div class="form-row"><label>T2202A (Tuition) - upload simulation</label><input type="file" name="t2202a" accept=".pdf,.jpg,.png"></div>
                    <div class="form-row"><label>Prior year T1 (if not filed before)</label><input type="file" name="priorTaxReturn"></div>
                    <hr>
                    <h4>💍 Marital Status</h4>
                    <div class="form-group"><label class="required-star">Are you married?</label>
                        <div class="radio-group"><label><input type="radio" name="marriedStatusStep3" value="yes"> Yes</label><label><input type="radio" name="marriedStatusStep3" value="no"> No</label></div>
                    </div>
                    <!-- conditional married fields appear via JS toggling, but we keep simple -->
                    <div id="spouseFields" style="display: none;">
                        <div class="sub-section">
                            <h5>Spouse Information</h5>
                            <input type="text" name="spouseName" placeholder="Spouse Full Name"><br><br>
                            <input type="text" name="marriageDate" placeholder="Date of Marriage"><br><br>
                            <input type="text" name="spouseIncome" placeholder="Spouse Income (mention per year if multiple)"><br><br>
                            <input type="text" name="spouseStatus" placeholder="Status in Canada"><br>
                        </div>
                        <div class="form-group"><label>Kids/Dependents?</label>
                            <div class="radio-group"><label><input type="radio" name="hasDependents" value="yes"> Yes</label><label><input type="radio" name="hasDependents" value="no"> No</label></div>
                        </div>
                        <div id="dependentsList" style="display: none;"><textarea name="dependentsInfo" rows="2" placeholder="Names, DOB, SIN, relation (one per line)"></textarea></div>
                    </div>
                    <div class="flex-btns"><button type="button" class="btn-prev">Previous</button><button type="button" class="btn-next">Next</button></div>
                </div>

                <!-- Step 4: Ontario/Other credits, Donations, Medical, Crypto, Stocks, RRSP, Self-employment extra -->
                <div class="step" data-step="4">
                    <h3 class="section-title">💰 Deductions & Other Income</h3>
                    <div class="form-group"><label class="required-star">Rent paid (Ontario residents only)</label>
                        <div class="radio-group"><label><input type="radio" name="rentPaid" value="yes"> Yes</label><label><input type="radio" name="rentPaid" value="no"> No</label></div>
                    </div>
                    <div class="form-row"><input type="text" name="rentAmount" placeholder="Rent amount (CAD)"></div>
                    <div class="form-row"><input type="text" name="rentMonths" placeholder="Months paid"></div>
                    <hr>
                    <div class="form-group"><label class="required-star">Donations?</label>
                        <div class="radio-group"><label><input type="radio" name="donation" value="yes"> Yes</label><label><input type="radio" name="donation" value="no"> No</label></div><input type="text" name="donationAmount" placeholder="Amount">
                    </div>
                    <div class="form-group"><label class="required-star">Medical expenses?</label>
                        <div class="radio-group"><label><input type="radio" name="medical" value="yes"> Yes</label><label><input type="radio" name="medical" value="no"> No</label></div><input type="text" name="medicalAmount" placeholder="Amount">
                    </div>
                    <div class="form-group"><label class="required-star">Covid Benefits / EI Benefits received?</label>
                        <div class="radio-group"><label><input type="radio" name="covidBenefits" value="yes"> Yes</label><label><input type="radio" name="covidBenefits" value="no"> No</label></div><input type="text" name="benefitsAmount" placeholder="Amount">
                    </div>
                    <div class="form-group"><label class="required-star">Crypto transactions?</label>
                        <div class="radio-group"><label><input type="radio" name="crypto" value="yes"> Yes</label><label><input type="radio" name="crypto" value="no"> No</label></div><input type="text" name="cryptoAmount" placeholder="Approx proceeds">
                    </div>
                    <div class="form-group"><label class="required-star">Stock investments (capital gains)?</label>
                        <div class="radio-group"><label><input type="radio" name="stocks" value="yes"> Yes</label><label><input type="radio" name="stocks" value="no"> No</label></div><input type="text" name="stocksAmount" placeholder="Capital gains amount">
                    </div>
                    <div class="form-group"><label class="required-star">RRSP contributions?</label>
                        <div class="radio-group"><label><input type="radio" name="rrsp" value="yes"> Yes</label><label><input type="radio" name="rrsp" value="no"> No</label></div><input type="text" name="rrspAmount" placeholder="Amount contributed">
                    </div>

                    <div class="sub-section" id="selfEmployedBlock" style="display: none;">
                        <h4>🚚 Self-Employment Details</h4>
                        <input type="text" name="businessName" placeholder="Company name"><br><br>
                        <input type="text" name="occupation" placeholder="Occupation"><br><br>
                        <input type="text" name="selfMonths" placeholder="# of months"><br><br>
                        <input type="text" name="selfIncome" placeholder="Business income"><br><br>
                        <input type="text" name="phoneExpense" placeholder="Phone expenses"><br>
                        <input type="text" name="insuranceExpense" placeholder="Insurance"><br>
                        <input type="text" name="totalKms" placeholder="Total kms driven"><br>
                        <input type="text" name="businessKms" placeholder="Business kms"><br>
                        <textarea name="otherExpenses" rows="2" placeholder="Other expenses (meals, office etc)"></textarea>
                    </div>
                    <div class="flex-btns"><button type="button" class="btn-prev">Previous</button><button type="button" class="btn-next">Next</button></div>
                </div>

                <!-- Step 5: final notes and submit -->
                <div class="step" data-step="5">
                    <h3 class="section-title">📌 Additional Notes & Final Step</h3>
                    <div class="form-group"><label>Where did you hear about us? *</label><input type="text" name="hearAbout" required></div>
                    <div class="form-group"><label>Any extra information or documents you'd like to share?</label><textarea name="additionalNotes" rows="4" placeholder="Provide any details regarding foreign income, disability, etc."></textarea></div>
                    <div class="form-group"><label>Upload additional supporting files (optional)</label><input type="file" name="extraDocs" multiple></div>
                    <div class="flex-btns"><button type="button" class="btn-prev">Previous</button><button type="submit" class="btn-submit">✓ Submit Checklist</button></div>
                </div>
            </form>
            <div id="formSuccessMessage" style="display:none; background:#e0f2e9; padding:1rem; border-radius:20px; margin-top:1.5rem; text-align:center;"></div>
        </div>


    </div>

    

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

    <script>
        // multi-step logic
        let currentStep = 1;
        const totalSteps = 5;
        const steps = document.querySelectorAll('.step');
        const progressFill = document.getElementById('progressBarFill');
        const stepStatusSpan = document.getElementById('stepStatus');

        function updateProgress() {
            const percent = ((currentStep - 1) / (totalSteps - 1)) * 100;
            progressFill.style.width = `${percent}%`;
            stepStatusSpan.innerText = `Step ${currentStep} of ${totalSteps}`;
        }

        function showStep(step) {
            steps.forEach((el, idx) => {
                if (idx + 1 === step) {
                    el.classList.add('active-step');
                } else {
                    el.classList.remove('active-step');
                }
            });
            currentStep = step;
            updateProgress();
            window.scrollTo({
                top: 200,
                behavior: 'smooth'
            });
        }

        // next / prev listeners
        document.querySelectorAll('.btn-next').forEach(btn => {
            btn.addEventListener('click', (e) => {
                // basic required validation on current visible step (first step basics)
                const activeStepDiv = document.querySelector('.step.active-step');
                const requiredRadios = activeStepDiv.querySelectorAll('input[required], input[type="radio"][required]');
                let valid = true;
                // For step1 we check fileCanada radio group manually (custom)
                if (currentStep === 1) {
                    const fileCanada = document.querySelector('input[name="fileCanada"]:checked');
                    if (!fileCanada) {
                        alert("Please answer: Do you want to file taxes in Canada?");
                        valid = false;
                    }
                }
                if (currentStep === 2) {
                    const email = document.querySelector('input[name="email"]');
                    const phone = document.querySelector('input[name="phone"]');
                    if (!email.value.trim()) {
                        alert("Email is required");
                        valid = false;
                    } else if (!phone.value.trim()) {
                        alert("Phone number is required");
                        valid = false;
                    }
                }
                if (currentStep === 5) {
                    const hear = document.querySelector('input[name="hearAbout"]');
                    if (!hear.value.trim()) {
                        alert("Please tell us where you heard about us");
                        valid = false;
                    }
                }
                if (valid && currentStep < totalSteps) showStep(currentStep + 1);
            });
        });
        document.querySelectorAll('.btn-prev').forEach(btn => {
            btn.addEventListener('click', () => {
                if (currentStep > 1) showStep(currentStep - 1);
            });
        });

        // married fields toggle logic (step3)
        const marriedRadios = document.querySelectorAll('input[name="marriedStatusStep3"]');
        const spouseDiv = document.getElementById('spouseFields');
        const dependentsRadios = document.querySelectorAll('input[name="hasDependents"]');
        const dependentsDiv = document.getElementById('dependentsList');

        function toggleSpouse() {
            const selectedMarried = document.querySelector('input[name="marriedStatusStep3"]:checked');
            if (selectedMarried && selectedMarried.value === 'yes') spouseDiv.style.display = 'block';
            else spouseDiv.style.display = 'none';
        }

        function toggleDependents() {
            const dep = document.querySelector('input[name="hasDependents"]:checked');
            if (dep && dep.value === 'yes') dependentsDiv.style.display = 'block';
            else dependentsDiv.style.display = 'none';
        }
        marriedRadios.forEach(r => r.addEventListener('change', toggleSpouse));
        dependentsRadios.forEach(r => r.addEventListener('change', toggleDependents));
        // self-employed dynamic block step4
        const selfEmpRadios = document.querySelectorAll('input[name="selfEmployed"]');
        const selfBlock = document.getElementById('selfEmployedBlock');

        function toggleSelfEmployed() {
            const selfVal = document.querySelector('input[name="selfEmployed"]:checked');
            if (selfVal && selfVal.value === 'Yes') selfBlock.style.display = 'block';
            else selfBlock.style.display = 'none';
        }
        selfEmpRadios.forEach(r => r.addEventListener('change', toggleSelfEmployed));
        // also update on load based on initial step1 value
        function syncInitialConditions() {
            const marriedStep3 = document.querySelector('input[name="marriedStatusStep3"]:checked');
            if (marriedStep3 && marriedStep3.value === 'yes') spouseDiv.style.display = 'block';
            const depCheck = document.querySelector('input[name="hasDependents"]:checked');
            if (depCheck && depCheck.value === 'yes') dependentsDiv.style.display = 'block';
            const selfEmpInitial = document.querySelector('input[name="selfEmployed"]:checked');
            if (selfEmpInitial && selfEmpInitial.value === 'Yes') selfBlock.style.display = 'block';
        }
        // For step3 also pre-fill if coming from step1 married value? Cross-step sync from step1 'married' to step3 radio
        const step1MarriedRadios = document.querySelectorAll('input[name="married"]');
        const step3MarriedRadiosInputs = document.querySelectorAll('input[name="marriedStatusStep3"]');

        function syncMarriedFromStep1() {
            const selected = document.querySelector('input[name="married"]:checked');
            if (selected && selected.value === 'Yes') {
                step3MarriedRadiosInputs.forEach(r => {
                    if (r.value === 'yes') r.checked = true;
                });
            } else if (selected && selected.value === 'No') {
                step3MarriedRadiosInputs.forEach(r => {
                    if (r.value === 'no') r.checked = true;
                });
            }
            toggleSpouse();
        }
        step1MarriedRadios.forEach(r => r.addEventListener('change', syncMarriedFromStep1));
        // self-employed cross step: also if step1 has Yes, set step4 block visible (already handled but ensure)
        document.querySelectorAll('input[name="selfEmployed"]').forEach(r => r.addEventListener('change', () => {
            if (r.value === 'Yes' && r.checked) selfBlock.style.display = 'block';
            else if (r.value === 'No' && r.checked) selfBlock.style.display = 'none';
        }));
        // Form submit handler
        const form = document.getElementById('taxChecklistForm');
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            // gather summary (mock submission)
            const successDiv = document.getElementById('formSuccessMessage');
            successDiv.style.display = 'block';
            successDiv.innerHTML = '<i class="fas fa-check-circle" style="margin-right:8px;"></i> ✅ Thank you! Your tax checklist has been submitted securely. A representative will contact you within 24 hours.';
            form.reset();
            // reset step to 1 and clear conditional UI
            showStep(1);
            spouseDiv.style.display = 'none';
            selfBlock.style.display = 'none';
            dependentsDiv.style.display = 'none';
            setTimeout(() => {
                successDiv.style.display = 'none';
            }, 6000);
            // scroll to top
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        // download dummy alert
        document.getElementById('downloadDummyBtn').addEventListener('click', (e) => {
            e.preventDefault();
            alert("PDF download simulation: In full version, you would download the official checklist PDF.");
        });
        // initialize conditionals on load
        window.addEventListener('DOMContentLoaded', () => {
            updateProgress();
            syncMarriedFromStep1();
            toggleSelfEmployed();
            syncInitialConditions();
        });
    </script>
</body>

</html>