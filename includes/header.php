<?php
/**
 * header.php
 * Contains the Navbar and the opening <main> tag.
 */

// $page variable is available from index.php
?>
<header class="navbar">
    <div class="container">
        <a href="?page=home" class="logo">StackShift</a>
        <nav class="nav-links">
            <a href="?page=home" class="<?php echo ($page === 'home') ? 'active' : ''; ?>">Home</a>
            <a href="?page=about" class="<?php echo ($page === 'about') ? 'active' : ''; ?>">About</a>
            <a href="?page=services" class="<?php echo ($page === 'services') ? 'active' : ''; ?>">Services</a>
            <a href="?page=portfolio" class="<?php echo ($page === 'portfolio') ? 'active' : ''; ?>">Portfolio</a>
            <a href="?page=contact" class="<?php echo ($page === 'contact') ? 'active' : ''; ?>">Contact</a>
        </nav>
        <button class="hamburger">
            <i class="bi bi-list"></i>
        </button>
    </div>
</header>