<?php
    require_once 'inc/bootstrap.php';

    die (
        Element('page.html', array(
            'title' => _('About this site'),
            'config' => $config,
            'nojavascript' => true,
            'body' => Element('about.html', array()
         ))
        ));
?>