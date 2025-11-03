<?php
/**
 * pages/about.php
 * Content for the About Page, revamped with Architecture and Timeline.
 */
?>

<section class="page-hero">
    <div class="container">
        <h1>About StackShift</h1>
        <p>Learn about our mission, values, and the talented team behind our success.</p>
    </div>
</section>

<section class="about-content">
    <div class="container">
           <div class="grid grid-2" style="align-items: center;">
            <div>
                <h2>Our Mission</h2>
                <p>At StackShift, our mission is to empower businesses by crafting exceptional digital experiences. We believe that technology should be a powerful tool for growth, and we are dedicated to building solutions that are not only innovative but also intuitive, reliable, and scalable.</p>
                <p>We strive to create lasting partnerships with our clients, guiding them through the complexities of digital transformation with expertise and a commitment to their success.</p>
            </div>
            <div>
                <img src="https://picsum.photos/600/400?random=10" alt="Our Team Collaborating" style="width: 100%; border-radius: var(--border-radius);">
            </div>
        </div>
    </div>
</section>

<section class="architecture-section alternate-bg">
    <div class="container">
        <div class="section-title">
            <h2>Our Architecture: PHP & Beyond</h2>
            <p>Our backend logic is built on robust, well-structured PHP, ensuring speed, maintainability, and security for your application's foundation.</p>
            <p><strong>Tech Stack Overview:</strong> Our ecosystem thrives on a modern blend of PHP for backend logic, MySQL and PostgreSQL for data integrity, and lightweight frontend technologies including HTML5, CSS3, and vanilla JavaScript for seamless user experiences. Every layer of our stack is tuned for performance, scalability, and developer happiness.</p>
        </div>
        <div class="grid grid-3">
            <div class="card">
                <div class="icon"><i class="bi bi-server"></i></div>
                <h3>PHP Backend Logic</h3>
                <p>Leveraging PHP (v8+) and Object-Oriented Programming to handle business logic efficiently, keeping the core fast and clean.</p>
            </div>
            <div class="card">
                <div class="icon"><i class="bi bi-database"></i></div>
                <h3>Database Optimization</h3>
                <p>Focused use of MySQL/PostgreSQL with strong indexing and query optimization for minimal latency and high transaction throughput.</p>
            </div>
            <div class="card">
                <div class="icon"><i class="bi bi-braces-angle"></i></div>
                <h3>Frontend Speed</h3>
                <p>Minimalist, modular HTML, CSS, and vanilla JS where possible to minimize payload size and maximize initial page load speed.</p>
            </div>
        </div>
    </div>
</section>

<section class="team-section">
    <div class="container">
        <div class="section-title">
            <h2>Meet Our Team</h2>
            <p>We are a group of passionate designers, developers, and strategists.</p>
            <p><strong>Creative Description:</strong> The StackShift team is where innovation meets artistry — a collective of curious minds who code with precision, design with soul, and think beyond boundaries. Together, we transform complex ideas into digital experiences that inspire and empower.</p>
        </div>
        <div class="grid grid-2">
            <div class="card team-member">
                <img src="assets\kim pp.jpg" alt="Kim" style="border-radius: 50%; margin-bottom: 15px; width: 150px; height: 150px; object-fit: cover;">
                <h4>Kimani Njoroge</h4>
                <span>Co-Founder & Developer</span>
            </div>
            <div class="card team-member">
                <img src="assets\mwangi.jpg" alt="Mwangi" style="border-radius: 50%; margin-bottom: 15px; width: 150px; height: 150px; object-fit: cover;">
                <h4>Samuel Mwangi</h4>
                <span>Co-Founder & Developer</span>
            </div>
        </div>
    </div>
</section>
