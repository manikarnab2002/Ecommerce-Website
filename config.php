<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['base_url'] = 'https://bitpastel.io/mi/arnab/Ecommerce_website/';
$config['upload_path'] = './uploads/';
$config['allowed_types'] = 'jpg|jpeg|png|gif|jfif|JPG|JPEG|PNG|GIF|JFIF';
$config['max_size'] = 2048; // 2MB
$config['email_config'] = [
    'protocol'  => 'smtp',
    'smtp_host' => 'smtp-relay.brevo.com',
    'smtp_port' => 587,
    'smtp_user' => '90be27003@smtp-brevo.com',  // Corrected username (match Brevo image)
    'smtp_pass' => 'BrzyWRYXx5ItLaNc',          // One of your SMTP keys, not the API key
    'smtp_crypto' => 'tls',                     // Recommended for port 587
    'mailtype'  => 'html',
    'charset'   => 'utf-8',
    'newline'   => "\r\n",
    'crlf'      => "\r\n"
];
// $config['stripe_key'] = '';
// $config['stripe_secret'] = '';

$config['translate_uri_dashes'] = TRUE;
// $config['brevo_api_key'] = '';
// $config['stripe_secret_key'] = '';
$config['index_page'] = '';
$config['uri_protocol'] = 'REQUEST_URI';
$config['url_suffix'] = '';
$config['language'] = 'english';
$config['charset'] = 'UTF-8';
$config['enable_hooks'] = FALSE;
$config['subclass_prefix'] = 'MY_';
$config['composer_autoload'] = FALSE;
$config['permitted_uri_chars'] = 'a-z 0-9~%.:_\-';
$config['enable_query_strings'] = FALSE;
$config['controller_trigger'] = 'c';
$config['function_trigger'] = 'm';
$config['directory_trigger'] = 'd';
$config['allow_get_array'] = TRUE;
$config['log_threshold'] = 4;
$config['log_path'] = '';
$config['log_file_extension'] = '';
$config['log_file_permissions'] = 0644;
$config['log_date_format'] = 'Y-m-d H:i:s';
$config['error_views_path'] = '';
$config['cache_path'] = '';
$config['cache_query_string'] = FALSE;
$config['encryption_key'] = '';
$config['sess_driver'] = 'files';
$config['sess_cookie_name'] = 'ci_session';
$config['sess_samesite'] = 'Lax';
$config['sess_expiration'] = 7200;
$config['sess_save_path'] = NULL;
$config['sess_match_ip'] = FALSE;
$config['sess_time_to_update'] = 300;
$config['sess_regenerate_destroy'] = FALSE;
$config['cookie_prefix'] = '';
$config['cookie_domain'] = '';
$config['cookie_path'] = '/';
$config['cookie_secure'] = FALSE;
$config['cookie_httponly'] = FALSE;
$config['cookie_samesite'] = 'Lax';
$config['standardize_newlines'] = FALSE;
$config['global_xss_filtering'] = FALSE;
$config['csrf_protection'] = FALSE;
$config['csrf_token_name'] = 'csrf_test_name';
$config['csrf_cookie_name'] = 'csrf_cookie_name';
$config['csrf_expire'] = 7200;
$config['csrf_regenerate'] = TRUE;
$config['csrf_exclude_uris'] = array();
$config['compress_output'] = FALSE;
$config['time_reference'] = 'local';
$config['rewrite_short_tags'] = FALSE;
$config['proxy_ips'] = '';
$config['brevo_api_key'] = 'your_actual_key';

$config['sess_driver'] = 'files';
$config['sess_save_path'] = sys_get_temp_dir(); // or a real path like '/var/www/html/your_project/writable/sessions'

/* End of file email.php */
/* Location: ./application/config/email.php */
/* End of file config.php */
/* Location: ./application/config/config.php */
