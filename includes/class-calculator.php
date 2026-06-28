<?php

if (!defined('ABSPATH')) {
    exit;
}

class ROFC_Calculator
{

    public function __construct()
    {

        add_action(
            'wp_ajax_rofc_calculate',
            array($this, 'calculate')
        );

        add_action(
            'wp_ajax_nopriv_rofc_calculate',
            array($this, 'calculate')
        );

    }

    public function calculate()
    {

        wp_send_json_success(
            array(
                'message' => 'Calculator Ready'
            )
        );

    }

}