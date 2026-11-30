<?php

/**
 * Return the configured GA4 measurement ID when it is valid.
 */
function golden_break_get_ga4_measurement_id()
{
    if (!function_exists('get_field')) {
        return '';
    }

    $measurement_id = strtoupper(trim((string) get_field('ga4_measurement_id', 'option')));

    return preg_match('/^G-[A-Z0-9]+$/', $measurement_id) ? $measurement_id : '';
}

/**
 * Load the Google tag in the document head.
 */
function golden_break_enqueue_ga4()
{
    $measurement_id = golden_break_get_ga4_measurement_id();

    if (!$measurement_id) {
        return;
    }

    wp_enqueue_script(
        'golden-break-ga4',
        'https://www.googletagmanager.com/gtag/js?id=' . rawurlencode($measurement_id),
        array(),
        null,
        array(
            'strategy'  => 'async',
            'in_footer' => false,
        )
    );

    $encoded_measurement_id = wp_json_encode($measurement_id);

    wp_add_inline_script(
        'golden-break-ga4',
        "window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', {$encoded_measurement_id});",
        'after'
    );
}
add_action('wp_enqueue_scripts', 'golden_break_enqueue_ga4');

/**
 * Load the Meta Pixel and track page views.
 */
function golden_break_output_meta_pixel()
{
    ?>
    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '1050690721296835');
    fbq('track', 'PageView');
    </script>
    <!-- End Meta Pixel Code -->
    <?php
}
add_action('wp_head', 'golden_break_output_meta_pixel');

/**
 * Output the Meta Pixel fallback for browsers without JavaScript.
 */
function golden_break_output_meta_pixel_noscript()
{
    ?>
    <!-- Meta Pixel Code (noscript) -->
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=1050690721296835&amp;ev=PageView&amp;noscript=1"
    alt=""></noscript>
    <!-- End Meta Pixel Code (noscript) -->
    <?php
}
add_action('wp_body_open', 'golden_break_output_meta_pixel_noscript');

/**
 * Keep the saved value normalized and reject malformed measurement IDs.
 */
function golden_break_format_ga4_measurement_id($value)
{
    return strtoupper(trim((string) $value));
}
add_filter('acf/update_value/name=ga4_measurement_id', 'golden_break_format_ga4_measurement_id');

function golden_break_validate_ga4_measurement_id($valid, $value)
{
    if ($valid !== true || $value === '') {
        return $valid;
    }

    if (!preg_match('/^G-[A-Z0-9]+$/', golden_break_format_ga4_measurement_id($value))) {
        return 'Enter a valid GA4 Measurement ID, for example G-XXXXXXXXXX.';
    }

    return $valid;
}
add_filter('acf/validate_value/name=ga4_measurement_id', 'golden_break_validate_ga4_measurement_id', 10, 2);
