<?php
/**
 * pages/contact.php
 * Content for the Contact Page, revamped with FAQs.
 */
?>

<section class="page-hero">
    <div class="container">
        <h1>Contact Us</h1>
        <p>Ready to shift your digital strategy? Let's talk.</p>
    </div>
</section>

<section class="contact-section">
    <div class="container">
        <div class="grid grid-2">
            <div class="contact-info">
                <h3>Get In Touch</h3>
                <p>We're here to help and answer any question you might have. We look forward to hearing from you! Fill out the form or reach out directly.</p>
                <p><i class="bi bi-envelope-fill"></i> <strong>Email:</strong> <a href="mailto:info@stackshift.com">info@stackshift.com</a></p>
                <p><i class="bi bi-telephone-fill"></i> <strong>Phone:</strong> +(254)717561274 or +(254)799594621</p>
                <p><i class="bi bi-geo-alt-fill"></i> <strong>Location:</strong> Kiwanja Riverline Estate ,Nairobi</p>
                <a href="?page=portfolio" class="btn secondary" style="margin-top: 20px;">View Our Portfolio <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="contact-form">
                <h3>Send Us a Message</h3>
                <form action="#" method="POST">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" class="form-control" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="faq-section alternate-bg">
    <div class="container">
        <div class="section-title">
            <h2>Common Questions</h2>
            <p>Find quick answers to the most frequent inquiries about our process and services.</p>
        </div>
        <div class="grid grid-2">
            <div class="faq-item">
                <div class="card">
                    <h4>What is your minimum project size?</h4>
                    <p>We typically engage in projects with a minimum scope of 80 development hours, focusing on solutions that require deep technical expertise and strategic input.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="card">
                    <h4>Which technologies do you specialize in?</h4>
                    <p>Our core strengths lie in modern PHP (Laravel/Symfony), React, Vue.js, and robust cloud infrastructure design (AWS/Azure) for maximum scalability.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="card">
                    <h4>How long does the initial consultation take?</h4>
                    <p>The initial discovery call is a complimentary 30-minute session where we quickly assess your needs and determine the best approach for a full project proposal.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="card">
                    <h4>Do you offer post-launch maintenance?</h4>
                    <p>Absolutely. We provide flexible maintenance, monitoring, and dedicated support packages to ensure your application remains secure and performs optimally after launch.</p>
                </div>
            </div>
        </div>
    </div>
</section>