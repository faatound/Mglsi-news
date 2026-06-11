<?php
/**
 * MGLSI News - Front Controller
 */

require_once __DIR__ . '/controllers/Controller.php';

// Instantiate the controller and run the main action
$controller = new Controller();
$controller->index();
