<?php
/**
 * Contact.php - Controller trang liên hệ
 */

if (!defined('ROOT_PATH')) {
    header("Location: index.php");
    exit;
}

// Load view
include VIEW_PATH . '/contact.view.php';