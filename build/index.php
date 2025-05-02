<?php
add_action('wp_body_open', 'pfa_add_sample_text_top_body');

function pfa_add_sample_text_top_body() {
    echo '<div style="background: #ff0; padding: 10px; text-align: center;">Sample Text at Top of Body</div>';
}