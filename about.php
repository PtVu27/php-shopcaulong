<?php
/**
 * About.php - Controller trang giới thiệu
 */

if (!defined('ROOT_PATH')) {
    header("Location: index.php");
    exit;
}

// Load view
include VIEW_PATH . '/about.view.php';