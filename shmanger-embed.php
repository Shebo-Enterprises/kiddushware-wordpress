<?php
/**
 * Plugin Name: Kiddushware Public Display Embedder
 * Description: Embeds the Kiddushware public display app using a customizable Config ID.
 * Version: 1.1
 * Author: Gemini
 */

// 1. Add the Settings menu to the WordPress Admin
add_action('admin_menu', 'kiddushware_create_menu');

function kiddushware_create_menu() {
    add_options_page(
        'Kiddushware Settings', 
        'Kiddushware Settings', 
        'manage_options', 
        'kiddushware-settings', 
        'kiddushware_settings_page'
    );
}

// 2. Create the Settings Page UI
function kiddushware_settings_page() {
    ?>
    <div class="wrap">
        <h1>Kiddushware Display Settings</h1>
        <p>Enter your Config ID below. You can then display the app on any page using the shortcode: <code>[kiddushware_display]</code></p>
        <form method="post" action="options.php">
            <?php
            settings_fields('kiddushware-settings-group');
            do_settings_sections('kiddushware-settings-group');
            ?>
            <table class="form-table">
                <tr valign="top">
                    <th scope="row">Config ID:</th>
                    <td>
                        <input type="text" name="kiddushware_config_id" value="<?php echo esc_attr(get_option('kiddushware_config_id')); ?>" placeholder="e.g. 12345" style="width: 300px;" />
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

// 3. Register the setting in the database
add_action('admin_init', 'kiddushware_register_settings');

function kiddushware_register_settings() {
    register_setting('kiddushware-settings-group', 'kiddushware_config_id');
}

// 4. The Shortcode: [kiddushware_display]
add_shortcode('kiddushware_display', 'kiddushware_render_iframe');

function kiddushware_render_iframe() {
    $config_id = get_option('kiddushware_config_id');

    // If no ID is set, show a message to logged-in admins
    if (empty($config_id)) {
        if (current_user_can('manage_options')) {
            return '<p style="color:red;"><strong>Kiddushware Error:</strong> Please set a Config ID in Settings > Kiddushware Settings.</p>';
        }
        return ''; // Show nothing to regular visitors if ID is missing
    }
    
    // Your specific embed code with the ID injected
    $url = "https://kiddushware.netlify.app/app/public-display.html?configId=" . esc_attr($config_id);
    
    $output = '<div class="kiddushware-embed-container">';
    $output .= '<iframe src="' . $url . '" width="100%" height="1200px" style="border:0px solid #ccc;" allowfullscreen></iframe>';
    $output .= '</div>';
    
    return $output;
}
