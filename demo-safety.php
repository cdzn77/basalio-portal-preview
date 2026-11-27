<?php
// This MU plugin is installed only inside the disposable browser demo.
if (!defined('BPF_PUBLIC_PLAYGROUND_DEMO')) { return; }
add_filter('pre_wp_mail','__return_false');
add_filter('pre_http_request', static function () { return new WP_Error('bpf_demo_offline','External integrations are disabled in this browser demo.'); }, 1);
add_filter('show_admin_bar','__return_false');
