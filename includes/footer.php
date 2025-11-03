<?php
/**
 * footer.php
 * Contains the Call to Action section, the footer, and the closing </body> and </html> tags.
 */
?>

<section class="cta-section">
    <div class="container">
        <h2>Ready to Start Your Project?</h2>
        <p>Don't let your competition outpace you. Let's build something exceptional together.</p>
        <a href="?page=contact" class="btn">Start Your Project Today</a>
    </div>
</section>

<footer>
    <div class="container">
           <div class="footer-content">
                <div class="footer-about">
                    <h3>StackShift</h3>
                    <p>Innovative software solutions for modern businesses. Dedicated to quality, performance, and client success.</p>
                </div>
                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="?page=home">Home</a></li>
                        <li><a href="?page=about">About Us</a></li>
                        <li><a href="?page=services">Services</a></li>
                        <li><a href="?page=portfolio">Portfolio</a></li>
                        <li><a href="?page=contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-contact">
                    <h4>Contact Info</h4>
                    <p>Email: <a href="mailto:info@stackshift.com">info@stackshift.com</a></p>
                    <p>Phone: +(254)717561274 or +(254)799594621</p>
                    <p>Location: Kiwanja Riverline Estate ,Nairobi</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© <?php echo date('Y'); ?> StackShift. All rights reserved. | Powered by Innovation.</p>
            </div>
    </div>
</footer>

<script>
    document.querySelector('.hamburger').addEventListener('click', function() {
        document.querySelector('.nav-links').classList.toggle('active');
        const icon = this.querySelector('i');
        icon.classList.toggle('bi-list');
        icon.classList.toggle('bi-x');
    });
</script>
</body>
</html>