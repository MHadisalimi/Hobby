<?php

if ( ! defined('ABSPATH') ) exit;

class Shtr_Activator {

    public static function activate() {

        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        /* =========================
           PROJECTS TABLE
        ========================= */

        $projects = $wpdb->prefix . 'shtr_projects';

        $sql_projects = "CREATE TABLE $projects (

            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            description TEXT,
            status VARCHAR(50) DEFAULT 'active',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

            PRIMARY KEY (id)

        ) $charset_collate;";


        /* =========================
           TASKS TABLE
        ========================= */

        $tasks = $wpdb->prefix . 'shtr_tasks';

        $sql_tasks = "CREATE TABLE $tasks (

            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            project_id BIGINT UNSIGNED NOT NULL,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            status VARCHAR(50) DEFAULT 'todo',
            position INT DEFAULT 0,
            priority VARCHAR(20) DEFAULT 'medium',
            due_date DATE NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

            PRIMARY KEY (id)

        ) $charset_collate;";


        /* =========================
           LABELS
        ========================= */

        $labels = $wpdb->prefix . 'shtr_labels';

        $sql_labels = "CREATE TABLE $labels (

            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            color VARCHAR(20) DEFAULT '#2196f3',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

            PRIMARY KEY (id)

        ) $charset_collate;";


        /* =========================
           TASK LABELS RELATION
        ========================= */

        $task_labels = $wpdb->prefix . 'shtr_task_labels';

        $sql_task_labels = "CREATE TABLE $task_labels (

            task_id BIGINT UNSIGNED NOT NULL,
            label_id BIGINT UNSIGNED NOT NULL,

            PRIMARY KEY (task_id,label_id)

        ) $charset_collate;";


        /* =========================
           TASK MEMBERS
        ========================= */

        $task_members = $wpdb->prefix . 'shtr_task_members';

        $sql_members = "CREATE TABLE $task_members (

            task_id BIGINT UNSIGNED NOT NULL,
            user_id BIGINT UNSIGNED NOT NULL,

            PRIMARY KEY (task_id,user_id)

        /* =========================
        TASK ACTIVITY LOG
        ========================= */

        $activity = $wpdb->prefix . 'shtr_task_activity';

        $sql_activity = "CREATE TABLE $activity (

            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            task_id BIGINT UNSIGNED NOT NULL,
            user_id BIGINT UNSIGNED NULL,
            action VARCHAR(255) NOT NULL,
            meta TEXT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

            PRIMARY KEY (id)

        ) $charset_collate;";

        dbDelta($sql_activity);
        $comments = $wpdb->prefix . 'shtr_task_comments';

$sql .= "CREATE TABLE $comments (

    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    task_id BIGINT UNSIGNED NOT NULL,

    user_id BIGINT UNSIGNED NOT NULL,

    comment TEXT NOT NULL,

    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    KEY task_id (task_id)

) $charset_collate;";
