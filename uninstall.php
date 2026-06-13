<?php

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('karlflow_widget_base_url');
