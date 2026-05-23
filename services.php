<?php include 'header.php'; ?>

<section class="page-hero premium-page-hero" style="background-image:url('assets/images/about-1.webp');">
    <div class="page-overlay"></div>
    <div class="hero-grid"></div>
    <div class="container page-hero-content" data-reveal>
        <p class="section-tag light">Services</p>
        <h1>Our Services</h1>
        <p>Click any service below to learn more about what we offer.</p>
    </div>
</section>

<section class="section services-section section-dark-blend">
    <div class="container">
        <div class="grid grid-3 stagger-grid">

            <a href="service-ac.php" class="card service-card tilt-card service-link" data-reveal>
                <img src="assets/images/service-ac.webp" alt="Air Conditioner">
                <div class="card-body">
                    <div class="card-icon">01</div>
                    <h3>Different Types of Air Conditioner</h3>
                    <p>Residential and commercial AC solutions for different capacities, budgets and spaces.</p>
                    <span class="service-cta">Learn More →</span>
                </div>
            </a>

            <a href="service-spare.php" class="card service-card tilt-card service-link" data-reveal>
                <img src="assets/images/service-spare.png" alt="Spare Parts">
                <div class="card-body">
                    <div class="card-icon">02</div>
                    <h3>Spare Parts</h3>
                    <p>Spare parts support for replacement, maintenance and smooth operation.</p>
                    <span class="service-cta">Learn More →</span>
                </div>
            </a>

            <a href="service-purifier.php" class="card service-card tilt-card service-link" data-reveal>
                <img src="assets/images/service-purifier.png" alt="Air Purifier">
                <div class="card-body">
                    <div class="card-icon">03</div>
                    <h3>Air Purifier</h3>
                    <p>Cleaner and healthier indoor air quality for different environments.</p>
                    <span class="service-cta">Learn More →</span>
                </div>
            </a>

            <a href="service-coldroom.php" class="card service-card tilt-card service-link" data-reveal>
                <img src="assets/images/service-cold.jpg" alt="Cold Room">
                <div class="card-body">
                    <div class="card-icon">04</div>
                    <h3>Cold Room</h3>
                    <p>Cold room engineering support for preservation and commercial use.</p>
                    <span class="service-cta">Learn More →</span>
                </div>
            </a>

            <a href="service-watertreatment.php" class="card service-card tilt-card service-link" data-reveal>
                <img src="assets/images/hero-2.webp" alt="Water Treatment Chemical">
                <div class="card-body">
                    <div class="card-icon">05</div>
                    <h3>Water Treatment Chemical</h3>
                    <p>Supportive solutions to improve system care and operational performance.</p>
                    <span class="service-cta">Learn More →</span>
                </div>
            </a>

            <a href="service-humidity.php" class="card service-card tilt-card service-link" data-reveal>
                <img src="assets/images/service-dehumidifier.png" alt="Humidifier & Dehumidifier">
                <div class="card-body">
                    <div class="card-icon">06</div>
                    <h3>Humidifier &amp; Dehumidifier</h3>
                    <p>Indoor humidity management for comfort, protection and performance.</p>
                    <span class="service-cta">Learn More →</span>
                </div>
            </a>

        </div>
    </div>
</section>

<style>
.service-link { text-decoration:none; display:block; cursor:pointer; }
.service-link:hover { text-decoration:none; }
.service-cta { display:inline-block; margin-top:14px; font-size:14px; font-weight:700; color:var(--gold-dark); letter-spacing:.04em; }
</style>

<section class="section faq-section">
    <div class="container two-col faq-layout">
        <div data-reveal>
            <p class="section-tag">Service Promise</p>
            <h2>What Clients Usually Expect From Us</h2>
            <p class="lead">Fast communication, clear service scope and dependable support after installation.</p>
        </div>
        <div class="faq-list" data-reveal>
            <div class="faq-item active">
                <button class="faq-question">Do you support both homes and commercial projects?</button>
                <div class="faq-answer"><p>Yes. ISHRA Engineering supports residential, commercial and industrial requirements depending on project need.</p></div>
            </div>
            <div class="faq-item">
                <button class="faq-question">Can clients contact you quickly for urgent issues?</button>
                <div class="faq-answer"><p>Yes. Faster contact channels including WhatsApp, call and direct social links are always available.</p></div>
            </div>
            <div class="faq-item">
                <button class="faq-question">Do you provide maintenance and spare support?</button>
                <div class="faq-answer"><p>Yes. Maintenance, spare parts and related HVAC support are part of the service range.</p></div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
