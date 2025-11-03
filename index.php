<?php
/**
 * index.php
 * This is the fixed, full-stack page logic for the StackShift App.
 * Now acting as the central controller to include structured files.
 *
 * UPDATED:
 * - Includes separated logic, header, page content, and footer files.
 */

// ------------------------------------------------------------------
// PHP LOGIC & INITIALIZATION
// ------------------------------------------------------------------

// 1. Safely get the current page from the URL, defaulting to 'home'.
$page = $_GET['page'] ?? 'home';

// 2. Define a dynamic page title.
$page_title = 'StackShift | ' . ucfirst($page);

// 3. Include the Application class definition.
require_once __DIR__ . '/includes/class.Application.php';

// 4. Main Execution Block (Create and use the object).
if ($page === 'home') {
    try {
        $app = new Application('1.2');
        if ($app instanceof Application) {
            $app->run();
        } else {
            // Note: This error will appear before the HTML if the class isn't defined.
            // Since we include the class above, this block remains for logic integrity.
            // In the context of the HTML structure, it would normally be displayed in the <body>.
            // For now, it's just raw output:
            // echo "<h2>Fatal Error: Application object creation failed.</h2>";
        }
    } catch (Throwable $e) {
        // Raw output remains for logic integrity:
        // echo "<h2>A critical error occurred!</h2>";
        // echo "<p>Details: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
}

// ------------------------------------------------------------------
// HTML STRUCTURE INCLUDES
// ------------------------------------------------------------------

// Start HTML and include <head> and CSS
require_once __DIR__ . '/includes/head.php';

// Include Navbar/Header
require_once __DIR__ . '/includes/header.php';
?>

<main>
    <?php
    // Conditional content loading (Router)
    $page_file = __DIR__ . '/pages/' . $page . '.php';

    if (file_exists($page_file)) {
        require_once $page_file;
    } else {
        // 404 Not Found Page
        require_once __DIR__ . '/pages/404.php';
    }
    ?>
</main>

<?php
// Include CTA, Footer, and closing tags/scripts
require_once __DIR__ . '/includes/footer.php';
?>