<?php
// index.php

// Get route from URL (via .htaccess)
$route = isset($_GET['route']) ? $_GET['route'] : '/';

// ROUTES
switch ($route) {
    case '/':
        // echo "<h2>Welcome to Contact Management</h2>";
        // echo "<a href='/contacts/add'>Add Contact</a> | <a href='/contacts/list'>View Contacts</a>";
        include "views/dashboard/dashboard.php"; // your form file

        break;

    case 'contacts/add':
        include "pages/add_contact.php"; // your form file
        break;

    case 'contacts/list':
        include "pages/list_contacts.php"; // your list file
        break;

    default:
        http_response_code(404);
        echo "<h2>404 - Page Not Found</h2>";
        echo "<a href='/'>Go Home</a>";
        break;
}
