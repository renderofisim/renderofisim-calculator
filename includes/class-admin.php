<?php

if (!defined('ABSPATH')) {
    exit;
}

class ROFC_Admin
{

    public function __construct()
    {
        add_action(
            'admin_menu',
            array($this, 'add_menu')
        );
    }

    public function add_menu()
    {
        add_menu_page(
            'Render Ofisim',
            'Render Ofisim',
            'manage_options',
            'renderofisim-calculator',
            array($this, 'admin_page'),
            'dashicons-calculator',
            30
        );
    }

    public function admin_page()
    {
        ?>
        <div class="wrap">
            <h1>Render Ofisim Calculator</h1>

            <p>Eklenti başarıyla çalışıyor.</p>

            <hr>

            <p>Bir sonraki aşamada buraya fiyat ayarları eklenecek.</p>

        </div>
        <?php
    }

}