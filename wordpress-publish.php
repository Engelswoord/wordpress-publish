<?php

/**
 * WordPress Publish
 *
 * Plugin Name: WordPress Publish
 * Description: Trigger Cloudflare Pages deployments from WordPress
 * Author:      Ramiro Hammen <ramiro@grrr.nl>
 * Co-author:   Peter <peter@eenengelswoord.nl>
 * Version:     1.1.3
 */

use Grrr\WordpressPublish\Plugin;

if (!defined("ABSPATH")) {
    exit(); // Exit if accessed directly
}

if (is_readable(__DIR__ . "/vendor/autoload.php")) {
    require __DIR__ . "/vendor/autoload.php";
}

define("ENGELSWOORD_WORDPRESS_PUBLISH_PLUGIN_FILE", __FILE__);

$plugin = new Plugin();
$plugin->init();
