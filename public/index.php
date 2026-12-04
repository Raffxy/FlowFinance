<?php

/**
 * FlowFinance - Public Entry Point
 */

// Autoload core, helpers, models
define('ROOT_PATH', dirname(__DIR__));

// Load core files
require_once ROOT_PATH . '/core/Database.php';
require_once ROOT_PATH . '/core/Model.php';
require_once ROOT_PATH . '/core/Controller.php';
require_once ROOT_PATH . '/core/Router.php';
require_once ROOT_PATH . '/core/App.php';

// Load helpers
require_once ROOT_PATH . '/app/helpers/Session.php';
require_once ROOT_PATH . '/app/helpers/Format.php';
require_once ROOT_PATH . '/app/helpers/Validator.php';

// Bootstrap app
$app    = new App();
$router = $app->getRouter();

// Load routes
require_once ROOT_PATH . '/routes/web.php';

// Run
$app->run();
