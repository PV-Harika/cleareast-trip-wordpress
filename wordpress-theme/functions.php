<?php
/**
 * ClearEast Trip Theme Functions
 * Custom WordPress theme for ClearEast Trip
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Theme Setup
function cleareast_trip_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'cleareast-trip'),
        'footer' => __('Footer Menu', 'cleareast-trip'),
    ));
}
add_action('after_setup_theme', 'cleareast_trip_setup');

// Enqueue scripts and styles
function cleareast_trip_scripts() {
    // Enqueue main stylesheet
    wp_enqueue_style('cleareast-trip-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Enqueue custom JavaScript
    wp_enqueue_script('cleareast-trip-script', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true);
    
    // Localize script for AJAX
    wp_localize_script('cleareast-trip-script', 'cleareast_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('cleareast_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'cleareast_trip_scripts');

// Register widget areas
function cleareast_trip_widgets_init() {
    register_sidebar(array(
        'name' => __('Footer Widget Area', 'cleareast-trip'),
        'id' => 'footer-widget',
        'description' => __('Add widgets here to appear in footer', 'cleareast-trip'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
}
add_action('widgets_init', 'cleareast_trip_widgets_init');

// Custom Post Types
function cleareast_trip_post_types() {
    // Destinations Post Type
    register_post_type('destinations', array(
        'labels' => array(
            'name' => 'Destinations',
            'singular_name' => 'Destination',
            'add_new' => 'Add New Destination',
            'add_new_item' => 'Add New Destination',
            'edit_item' => 'Edit Destination',
            'new_item' => 'New Destination',
            'view_item' => 'View Destination',
            'search_items' => 'Search Destinations',
            'not_found' => 'No destinations found',
            'not_found_in_trash' => 'No destinations found in trash',
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon' => 'dashicons-location',
        'rewrite' => array('slug' => 'destinations'),
    ));
    
    // Testimonials Post Type
    register_post_type('testimonials', array(
        'labels' => array(
            'name' => 'Testimonials',
            'singular_name' => 'Testimonial',
            'add_new' => 'Add New Testimonial',
            'add_new_item' => 'Add New Testimonial',
            'edit_item' => 'Edit Testimonial',
            'new_item' => 'New Testimonial',
            'view_item' => 'View Testimonial',
            'search_items' => 'Search Testimonials',
            'not_found' => 'No testimonials found',
            'not_found_in_trash' => 'No testimonials found in trash',
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-format-quote',
        'rewrite' => array('slug' => 'testimonials'),
    ));
}
add_action('init', 'cleareast_trip_post_types');

// Custom Meta Boxes
function cleareast_trip_meta_boxes() {
    add_meta_box(
        'destination_details',
        'Destination Details',
        'cleareast_trip_destination_meta_callback',
        'destinations',
        'normal',
        'high'
    );
    
    add_meta_box(
        'testimonial_details',
        'Testimonial Details',
        'cleareast_trip_testimonial_meta_callback',
        'testimonials',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'cleareast_trip_meta_boxes');

// Destination Meta Callback
function cleareast_trip_destination_meta_callback($post) {
    wp_nonce_field('cleareast_trip_save_meta', 'cleareast_trip_meta_nonce');
    
    $location = get_post_meta($post->ID, '_destination_location', true);
    $duration = get_post_meta($post->ID, '_destination_duration', true);
    $price_range = get_post_meta($post->ID, '_destination_price_range', true);
    $highlights = get_post_meta($post->ID, '_destination_highlights', true);
    
    echo '<table class="form-table">';
    echo '<tr><th><label for="destination_location">Location</label></th>';
    echo '<td><input type="text" id="destination_location" name="destination_location" value="' . esc_attr($location) . '" class="regular-text" /></td></tr>';
    
    echo '<tr><th><label for="destination_duration">Duration</label></th>';
    echo '<td><input type="text" id="destination_duration" name="destination_duration" value="' . esc_attr($duration) . '" class="regular-text" /></td></tr>';
    
    echo '<tr><th><label for="destination_price_range">Price Range</label></th>';
    echo '<td><input type="text" id="destination_price_range" name="destination_price_range" value="' . esc_attr($price_range) . '" class="regular-text" /></td></tr>';
    
    echo '<tr><th><label for="destination_highlights">Highlights</label></th>';
    echo '<td><textarea id="destination_highlights" name="destination_highlights" rows="4" class="large-text">' . esc_textarea($highlights) . '</textarea></td></tr>';
    echo '</table>';
}

// Testimonial Meta Callback
function cleareast_trip_testimonial_meta_callback($post) {
    wp_nonce_field('cleareast_trip_save_meta', 'cleareast_trip_meta_nonce');
    
    $customer_name = get_post_meta($post->ID, '_customer_name', true);
    $customer_city = get_post_meta($post->ID, '_customer_city', true);
    $trip_destination = get_post_meta($post->ID, '_trip_destination', true);
    
    echo '<table class="form-table">';
    echo '<tr><th><label for="customer_name">Customer Name</label></th>';
    echo '<td><input type="text" id="customer_name" name="customer_name" value="' . esc_attr($customer_name) . '" class="regular-text" /></td></tr>';
    
    echo '<tr><th><label for="customer_city">City</label></th>';
    echo '<td><input type="text" id="customer_city" name="customer_city" value="' . esc_attr($customer_city) . '" class="regular-text" /></td></tr>';
    
    echo '<tr><th><label for="trip_destination">Trip Destination</label></th>';
    echo '<td><input type="text" id="trip_destination" name="trip_destination" value="' . esc_attr($trip_destination) . '" class="regular-text" /></td></tr>';
    echo '</table>';
}

// Save Meta Data
function cleareast_trip_save_meta($post_id) {
    if (!isset($_POST['cleareast_trip_meta_nonce']) || !wp_verify_nonce($_POST['cleareast_trip_meta_nonce'], 'cleareast_trip_save_meta')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    // Save destination meta
    if (isset($_POST['destination_location'])) {
        update_post_meta($post_id, '_destination_location', sanitize_text_field($_POST['destination_location']));
    }
    if (isset($_POST['destination_duration'])) {
        update_post_meta($post_id, '_destination_duration', sanitize_text_field($_POST['destination_duration']));
    }
    if (isset($_POST['destination_price_range'])) {
        update_post_meta($post_id, '_destination_price_range', sanitize_text_field($_POST['destination_price_range']));
    }
    if (isset($_POST['destination_highlights'])) {
        update_post_meta($post_id, '_destination_highlights', sanitize_textarea_field($_POST['destination_highlights']));
    }
    
    // Save testimonial meta
    if (isset($_POST['customer_name'])) {
        update_post_meta($post_id, '_customer_name', sanitize_text_field($_POST['customer_name']));
    }
    if (isset($_POST['customer_city'])) {
        update_post_meta($post_id, '_customer_city', sanitize_text_field($_POST['customer_city']));
    }
    if (isset($_POST['trip_destination'])) {
        update_post_meta($post_id, '_trip_destination', sanitize_text_field($_POST['trip_destination']));
    }
}
add_action('save_post', 'cleareast_trip_save_meta');

// WhatsApp Integration
function cleareast_trip_whatsapp_script() {
    $whatsapp_number = get_theme_mod('whatsapp_number', '+919876543210');
    $whatsapp_message = get_theme_mod('whatsapp_message', 'Hi! I\'m interested in planning a trip with ClearEast Trip.');
    
    ?>
    <script>
    // WhatsApp Integration
    function initWhatsApp() {
        const whatsappFloat = document.createElement('div');
        whatsappFloat.className = 'whatsapp-float';
        whatsappFloat.innerHTML = '💬';
        whatsappFloat.title = 'Chat with us on WhatsApp';
        
        whatsappFloat.addEventListener('click', function() {
            const message = encodeURIComponent('<?php echo esc_js($whatsapp_message); ?>');
            const url = `https://wa.me/<?php echo esc_js($whatsapp_number); ?>?text=${message}`;
            window.open(url, '_blank');
        });
        
        document.body.appendChild(whatsappFloat);
        
        // Show welcome popup after 5 seconds
        setTimeout(() => {
            showWhatsAppWelcome();
        }, 5000);
    }
    
    function showWhatsAppWelcome() {
        const popup = document.createElement('div');
        popup.className = 'whatsapp-welcome-popup';
        popup.innerHTML = `
            <div class="popup-content">
                <h3>Plan Your Dream Trip!</h3>
                <p>Get personalized travel recommendations and instant quotes via WhatsApp.</p>
                <button onclick="startTripInquiry()">Start Planning</button>
                <button onclick="closePopup()">Maybe Later</button>
            </div>
        `;
        
        document.body.appendChild(popup);
    }
    
    function startTripInquiry() {
        const questions = [
            'Where would you like to travel?',
            'When are you planning to travel?',
            'How many people are traveling?',
            'What type of experience are you looking for?'
        ];
        
        let currentQuestion = 0;
        let answers = [];
        
        function askQuestion() {
            const answer = prompt(questions[currentQuestion]);
            if (answer) {
                answers.push(answer);
                currentQuestion++;
                
                if (currentQuestion < questions.length) {
                    askQuestion();
                } else {
                    // Send to WhatsApp with all answers
                    const message = `Hi! I'm interested in planning a trip:
Destination: ${answers[0]}
Dates: ${answers[1]}
Travelers: ${answers[2]}
Experience: ${answers[3]}`;
                    
                    const encodedMessage = encodeURIComponent(message);
                    const url = `https://wa.me/<?php echo esc_js($whatsapp_number); ?>?text=${encodedMessage}`;
                    window.open(url, '_blank');
                }
            }
        }
        
        askQuestion();
        closePopup();
    }
    
    function closePopup() {
        const popup = document.querySelector('.whatsapp-welcome-popup');
        if (popup) {
            popup.remove();
        }
    }
    
    // Initialize WhatsApp when DOM is loaded
    document.addEventListener('DOMContentLoaded', initWhatsApp);
    </script>
    
    <style>
    .whatsapp-welcome-popup {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10000;
    }
    
    .popup-content {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        text-align: center;
        max-width: 400px;
        margin: 1rem;
    }
    
    .popup-content h3 {
        color: var(--primary-color);
        margin-bottom: 1rem;
    }
    
    .popup-content button {
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        margin: 0.5rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .popup-content button:hover {
        background: var(--secondary-color);
    }
    </style>
    <?php
}
add_action('wp_footer', 'cleareast_trip_whatsapp_script');

// Contact Form Handler
function cleareast_trip_contact_form_handler() {
    if (!wp_verify_nonce($_POST['nonce'], 'cleareast_nonce')) {
        wp_die('Security check failed');
    }
    
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $phone = sanitize_text_field($_POST['phone']);
    $destination = sanitize_text_field($_POST['destination']);
    $message = sanitize_textarea_field($_POST['message']);
    
    // Email to admin
    $to = get_option('admin_email');
    $subject = 'New Trip Inquiry from ' . $name;
    $body = "Name: $name\n";
    $body .= "Email: $email\n";
    $body .= "Phone: $phone\n";
    $body .= "Destination: $destination\n";
    $body .= "Message: $message\n";
    
    $headers = array('Content-Type: text/plain; charset=UTF-8');
    
    wp_mail($to, $subject, $body, $headers);
    
    // Store in database (optional)
    $inquiry_data = array(
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'destination' => $destination,
        'message' => $message,
        'date' => current_time('mysql')
    );
    
    // You can store this in options or create a custom table
    $existing_inquiries = get_option('cleareast_inquiries', array());
    $existing_inquiries[] = $inquiry_data;
    update_option('cleareast_inquiries', $existing_inquiries);
    
    wp_send_json_success('Thank you! We\'ll get back to you soon.');
}
add_action('wp_ajax_contact_form', 'cleareast_trip_contact_form_handler');
add_action('wp_ajax_nopriv_contact_form', 'cleareast_trip_contact_form_handler');

// SEO Optimization
function cleareast_trip_seo_meta() {
    if (is_single()) {
        $excerpt = get_the_excerpt();
        if (empty($excerpt)) {
            $excerpt = wp_trim_words(get_the_content(), 25, '...');
        }
        
        echo '<meta name="description" content="' . esc_attr($excerpt) . '">';
        echo '<meta property="og:title" content="' . esc_attr(get_the_title()) . '">';
        echo '<meta property="og:description" content="' . esc_attr($excerpt) . '">';
        echo '<meta property="og:type" content="article">';
        echo '<meta property="og:url" content="' . esc_url(get_permalink()) . '">';
        
        if (has_post_thumbnail()) {
            echo '<meta property="og:image" content="' . esc_url(get_the_post_thumbnail_url(null, 'large')) . '">';
        }
    }
}
add_action('wp_head', 'cleareast_trip_seo_meta');

// Performance Optimization
function cleareast_trip_performance_optimizations() {
    // Remove unnecessary WordPress features
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wp_shortlink_wp_head');
    
    // Disable emojis
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    
    // Remove query strings from static resources
    function cleareast_trip_remove_script_version($src) {
        if (strpos($src, 'ver=')) {
            $src = remove_query_arg('ver', $src);
        }
        return $src;
    }
    add_filter('script_loader_src', 'cleareast_trip_remove_script_version', 15, 1);
    add_filter('style_loader_src', 'cleareast_trip_remove_script_version', 15, 1);
}
add_action('init', 'cleareast_trip_performance_optimizations');

// Customizer Settings
function cleareast_trip_customize_register($wp_customize) {
    // WhatsApp Section
    $wp_customize->add_section('whatsapp_settings', array(
        'title' => 'WhatsApp Settings',
        'priority' => 30,
    ));
    
    $wp_customize->add_setting('whatsapp_number', array(
        'default' => '+919876543210',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('whatsapp_number', array(
        'label' => 'WhatsApp Number',
        'section' => 'whatsapp_settings',
        'type' => 'text',
    ));
    
    $wp_customize->add_setting('whatsapp_message', array(
        'default' => 'Hi! I\'m interested in planning a trip with ClearEast Trip.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('whatsapp_message', array(
        'label' => 'Default WhatsApp Message',
        'section' => 'whatsapp_settings',
        'type' => 'textarea',
    ));
}
add_action('customize_register', 'cleareast_trip_customize_register');
?>
