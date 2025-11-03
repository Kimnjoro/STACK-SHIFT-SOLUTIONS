<?php
/**
 * pages/portfolio.php
 * Content for the Portfolio Page, revamped with project categories and detailed cards.
 */
?>

<section class="page-hero">
    <div class="container">
        <h1>Our Portfolio of Work</h1>
        <p>A showcase of our high-impact projects, demonstrating technical excellence and creative problem-solving across various industries.</p>
    </div>
</section>

<section class="portfolio-filters alternate-bg">
    <div class="container" style="text-align: center;">
        <div class="filter-buttons">
            <a href="?page=portfolio" class="btn primary-outline active">All Projects</a>
            <a href="?page=portfolio&cat=web" class="btn secondary-outline">Web Platforms</a>
            <a href="?page=portfolio&cat=mobile" class="btn secondary-outline">Mobile Apps</a>
            <a href="?page=portfolio&cat=cloud" class="btn secondary-outline">Cloud Solutions</a>
            <a href="?page=portfolio&cat=design" class="btn secondary-outline">UX/UI Design</a>
        </div>
    </div>
</section>

<section class="project-showcase">
    <div class="container">

        <div class="card project-item">
            <div class="grid grid-2">
                <div class="project-image-container">
                    <img src="https://picsum.photos/600/400?random=1" alt="E-Commerce Platform" style="width: 100%; border-radius: var(--border-radius);">
                </div>
                <div class="project-details">
                    <h3>SwiftCart E-Commerce</h3>
                    <p class="category-tag">Web Platform & E-Commerce</p>
                    <p>A high-performance custom e-commerce system built to handle over 100,000 daily visitors with seamless checkout and inventory management.</p>
                    <div class="tech-stack-icons">
                        <span class="tech-badge">PHP/Laravel</span>
                        <span class="tech-badge">MySQL</span>
                        <span class="tech-badge">Vue.js</span>
                    </div>
                    <a href="#" class="btn primary-outline" style="margin-top: 15px;">View Case Study &rarr;</a>
                </div>
            </div>
        </div>

        <div class="card project-item">
            <div class="grid grid-2">
                <div class="project-image-container">
                    <img src="https://picsum.photos/600/400?random=2" alt="Financial Mobile App" style="width: 100%; border-radius: var(--border-radius);">
                </div>
                <div class="project-details">
                    <h3>SecurePay Mobile Wallet</h3>
                    <p class="category-tag">Mobile App & Security</p>
                    <p>A cross-platform financial application focused on biometric security, fast transactions, and intuitive budgeting tools for modern banking.</p>
                    <div class="tech-stack-icons">
                        <span class="tech-badge">React Native</span>
                        <span class="tech-badge">Node.js API</span>
                        <span class="tech-badge">AWS Lambda</span>
                    </div>
                    <a href="#" class="btn primary-outline" style="margin-top: 15px;">View Case Study &rarr;</a>
                </div>
            </div>
        </div>

        <div class="card project-item">
            <div class="grid grid-2">
                <div class="project-image-container">
                    <img src="https://picsum.photos/600/400?random=3" alt="Data Analytics Dashboard" style="width: 100%; border-radius: var(--border-radius);">
                </div>
                <div class="project-details">
                    <h3>Insight Engine CRM</h3>
                    <p class="category-tag">Cloud Solutions & Analytics</p>
                    <p>A custom CRM dashboard providing real-time data visualization and complex reporting, significantly reducing manual data processing time.</p>
                    <div class="tech-stack-icons">
                        <span class="tech-badge">Python/Pandas</span>
                        <span class="tech-badge">PostgreSQL</span>
                        <span class="tech-badge">Docker</span>
                    </div>
                    <a href="#" class="btn primary-outline" style="margin-top: 15px;">View Case Study &rarr;</a>
                </div>
            </div>
        </div>

    </div>
</section>

<section class="cta-portfolio alternate-bg">
    <div class="container" style="text-align: center;">
        <h2>Ready to start your next success story?</h2>
        <p>Our portfolio is constantly expanding. Let's make your project the next case study we feature.</p>
        <a href="?page=contact" class="btn primary large-btn">Start Your Project Today <i class="bi bi-chat-left-dots"></i></a>
    </div>
</section>