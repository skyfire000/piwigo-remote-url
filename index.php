<?php
// Security check
if (!defined('PHPWG_ROOT_PATH')) {
    die('Hacking attempt!');
}

// Redirect to Piwigo homepage
redirect(get_gallery_home_url());
?>