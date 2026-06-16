<?php
/**
 * AMIWA ITALIA – site configuration
 * Central place for brand info, contact details, images and small helpers.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ----------------------------------------------------------------------
 * Brand / contact details (pulled from the original site)
 * -------------------------------------------------------------------- */
const SITE_NAME     = 'AMIWA ITALIA';
const SITE_TAGLINE  = 'Carrozzine Sportive e Ortopediche su Misura';
const SITE_PHONE    = '+39 349 893 0360';
const SITE_PHONE_RAW = '+393498930360';
const SITE_EMAIL    = 'info@amiwaitalia.com';
const SITE_ADDRESS  = 'Via Grande, 111 – 31030 Castello di Godego (TV), Italia';

const SOCIAL_LINKEDIN  = 'https://linkedin.com';
const SOCIAL_FACEBOOK  = 'https://facebook.com';
const SOCIAL_INSTAGRAM = 'https://instagram.com';

/* Dashboard password – CHANGE THIS before going live */
const DASHBOARD_PASSWORD = 'amiwa2025';

/* Where contact submissions are stored */
const DATA_DIR  = __DIR__ . '/../data';
const DATA_FILE = DATA_DIR . '/submissions.json';

/* ----------------------------------------------------------------------
 * Images – reused from the existing site's media library
 * -------------------------------------------------------------------- */
const IMG = 'https://www-static.amiwaitalia.com/wp-content/uploads/2025/03/';

$IMAGES = [
    'hero'        => IMG . 'e8d17d50-6233-48ff-9281-506d2cc55de4-1.jpg',
    'about'       => IMG . '1-2.jpeg',
    'sportive'    => IMG . 'Unknown-32.jpeg',
    'ortopediche' => IMG . 'IMG_1181-removebg-preview-edited-1.png',
    'accessori'   => IMG . 'Spinergy.jpg',
    'manutenzione'=> IMG . 'Unknown-10-2.jpeg',
    'athlete'     => IMG . 'Unknown-21-1-821x1024.jpeg',
    'logo_mark'   => IMG . 'Unknown-removebg-preview-2.png',
];

/* ----------------------------------------------------------------------
 * Helpers
 * -------------------------------------------------------------------- */
function e(?string $s): string {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

/** Mark the current nav item as active. */
function nav_active(string $page, string $current): string {
    return $page === $current ? ' aria-current="page" class="is-active"' : '';
}
