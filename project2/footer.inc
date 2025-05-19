<footer id="foot" class="<?php echo isset($current_page) ? 'footer-' . $current_page : ''; ?>">
    <!-- Contact email -->
    <p>Contact us: <a class="email" href="mailto:contact@austechcm.com.au">contact@atcm.com.au</a></p>
    <!-- Jira link -->
    <p>Link to Jira: <a hreflang="en" target="_blank" title="To the team's Jira project"
            href="https://cmaa8623.atlassian.net/jira/software/projects/SCRUM/summary?atlOrigin=eyJpIjoiY2U0MjgyYWYzYzI4NDhjMGJmNmFlNDEzZjY5OWJhNDIiLCJwIjoiaiJ9">CMAA
            Jira</a></p>
    <!-- GitHub link -->
    <p>Link to GitHub: <a hreflang="en" target="_blank" title="To the team's GitHub repository"
            href="https://github.com/Campbell-L/CMAA-Web-Tech-Project">CMAA GitHub</a></p>
    <!-- Link To Management Login -->
    <p><a hreflang="en" target="_self" title="To management page" href="user_check.php">ATCM Management</a></p>
    <?php
        if ($current_page == "manage"){
            echo "<section id='management_links'>";          
            echo "<p><a hreflang='en' target='_self' title='Logout to Management Login' href='login.php'>Login</a></p>";
            echo "<p><a hreflang='en' target='_self' title='logout to Management Registration' href='register.php'>Register</a></p>";
            echo "</section>";
        }
    ?>
</footer>