<?php
/**
 * Plugin Name: Event Prime Responsive
 * Description: Use separate shortcode for desktop and mobile views in Event Prime plugin.
 * Version: 1.0.0
 * Requires plugins: eventprime-event-calendar-management
 * Author: Moshe Gross
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_shortcode('epr_events', function($atts){
    $event = get_query_var('event');
    if(!$event){
        if(!empty(filter_input(INPUT_GET, 'event'))){
            $event = rtrim(filter_input(INPUT_GET, 'event'),'/\\');
        }
    }
    $atts = array_change_key_case((array) $atts, CASE_LOWER);
    if (isset($_GET['event']) && !empty($_GET['event']) || isset($atts['id']) && !empty($atts['id']) && !isset($atts['view'])) {
        if (!empty($atts['id'])) {
            if (strpos($atts['id'], ',') !== false) {
                $atts['id'] = explode(',', $atts['id']);
                
                $template = 'eventprime-events';
            }
            else
            {
                $event_id = absint($atts['id']);
                $atts['id'] = $event_id;
                $template = 'eventprime-event';
            }
            
        }
        
    }
    else 
    {
        $template = 'eventprime-events';
    }
    
    if(!empty(filter_input(INPUT_GET, 'event'))){
        $event = rtrim(filter_input(INPUT_GET, 'event'),'/\\');
        $atts['id'] = $event;
        $template = 'eventprime-event';
    }
    
    if(is_admin())
    {
        return '';
    }
    
    if (!$content) {
        $content = array();
    }
    ob_start();
    
    do_action('eventprime_before_' . $template, $template, $atts);
    include 'epr_events.php';
    do_action('eventprime_after_' . $template);
    
    $html = ob_get_contents();
    if (ob_get_length()) {
        ob_end_clean();
    }
    return $html;
});

function eprRenerateRandomString($length = 10) {
    $characters = 'abcdefghijklmnopqrstuvwxyz';
    $charactersLength = strlen($characters);
    $randomString = '';

    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[random_int(0, $charactersLength - 1)];
    }

    return $randomString;
}

add_action('wp_head', function(){
    ?>
    <script>
    jQuery(document).ready(function(){
        if(jQuery('.eprmagic').length) em_front_event_object = window["em_front_event_object_" + jQuery('.eprmagic:visible').attr('id')]
    })
    </script>
    <?php
}, 999999);