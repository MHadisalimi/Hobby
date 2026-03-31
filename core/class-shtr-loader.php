<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Shtr_Loader {

    protected $actions = [];
    protected $shortcodes = [];

    public function add_action( $hook, $component, $callback, $priority = 10, $accepted_args = 1 ) {
        $this->actions[] = [
            'hook'          => $hook,
            'component'     => $component,
            'callback'      => $callback,
            'priority'      => $priority,
            'accepted_args' => $accepted_args,
        ];
    }

    public function add_shortcode( $tag, $component, $callback ) {
        $this->shortcodes[] = [
            'tag'       => $tag,
            'component' => $component,
            'callback'  => $callback,
        ];
    }

    public function run() {
        foreach ( $this->actions as $action ) {
            add_action(
                $action['hook'],
                [ $action['component'], $action['callback'] ],
                $action['priority'],
                $action['accepted_args']
            );
        }

        foreach ( $this->shortcodes as $shortcode ) {
            add_shortcode(
                $shortcode['tag'],
                [ $shortcode['component'], $shortcode['callback'] ]
            );
        }
    }
}
س