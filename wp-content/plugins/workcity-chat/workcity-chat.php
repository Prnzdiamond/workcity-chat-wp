<?php
/**
 * Plugin Name: Workcity Chat System
 * Description: Real-time chat system integration for eCommerce
 * Version: 1.0.0
 * Author: Your Name
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class WorkcityChat
{

    public function __construct()
    {
        add_action('init', array($this, 'init'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_shortcode('workcity_chat', array($this, 'chat_shortcode'));
        add_action('rest_api_init', array($this, 'register_rest_routes'));
        register_activation_hook(__FILE__, array($this, 'activate'));
    }

    public function init()
    {
        $this->register_post_types();
    }

    public function register_post_types()
    {
        register_post_type('chat_session', array(
            'labels' => array(
                'name' => 'Chat Sessions',
                'singular_name' => 'Chat Session'
            ),
            'public' => true,
            'supports' => array('title', 'custom-fields'),
            'show_in_rest' => true
        ));
    }

    public function enqueue_scripts()
    {
        wp_enqueue_script('workcity-chat', plugin_dir_url(__FILE__) . 'assets/chat.js', array('jquery'), '1.0.0', true);
        wp_localize_script('workcity-chat', 'workcity_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'api_url' => get_option('workcity_api_url', 'http://localhost:5000/api'),
            'socket_url' => get_option('workcity_socket_url', 'http://localhost:5000')
        ));
    }

    public function chat_shortcode($atts)
    {
        $atts = shortcode_atts(array(
            'user_id' => get_current_user_id(),
            'role' => 'customer',
            'height' => '400px'
        ), $atts);

        ob_start();
        ?>
        <div id="workcity-chat-widget" data-user="<?php echo esc_attr($atts['user_id']); ?>"
            data-role="<?php echo esc_attr($atts['role']); ?>" style="height: <?php echo esc_attr($atts['height']); ?>;">
            <div id="chat-container">
                <div id="chat-messages"></div>
                <div id="chat-input-area">
                    <input type="text" id="chat-message-input" placeholder="Type your message..." />
                    <button id="send-message">Send</button>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    public function register_rest_routes()
    {
        register_rest_route('workcity/v1', '/chat-proxy/(?P<endpoint>.*)', array(
            'methods' => 'GET,POST,PUT,DELETE',
            'callback' => array($this, 'proxy_to_backend'),
            'permission_callback' => '__return_true'
        ));
    }

    public function proxy_to_backend($request)
    {
        $endpoint = $request->get_param('endpoint');
        $api_url = get_option('workcity_api_url', 'http://localhost:5000/api');

        $response = wp_remote_request($api_url . '/' . $endpoint, array(
            'method' => $request->get_method(),
            'body' => json_encode($request->get_json_params()),
            'headers' => array(
                'Content-Type' => 'application/json',
                'Authorization' => $request->get_header('Authorization')
            )
        ));

        return rest_ensure_response(json_decode(wp_remote_retrieve_body($response), true));
    }

    public function activate()
    {
        flush_rewrite_rules();
    }
}

new WorkcityChat();

// Admin settings page
add_action('admin_menu', function () {
    add_options_page('Workcity Chat Settings', 'Workcity Chat', 'manage_options', 'workcity-chat', function () {
        if (isset($_POST['submit'])) {
            update_option('workcity_api_url', sanitize_text_field($_POST['api_url']));
            update_option('workcity_socket_url', sanitize_text_field($_POST['socket_url']));
            echo '<div class="notice notice-success"><p>Settings saved!</p></div>';
        }
        $api_url = get_option('workcity_api_url', 'http://localhost:5000/api');
        $socket_url = get_option('workcity_socket_url', 'http://localhost:5000');
        ?>
        <div class="wrap">
            <h1>Workcity Chat Settings</h1>
            <form method="post">
                <table class="form-table">
                    <tr>
                        <th scope="row">API URL</th>
                        <td><input type="text" name="api_url" value="<?php echo esc_attr($api_url); ?>" class="regular-text" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Socket URL</th>
                        <td><input type="text" name="socket_url" value="<?php echo esc_attr($socket_url); ?>"
                                class="regular-text" /></td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    });
});
?>