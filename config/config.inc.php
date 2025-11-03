<?php

/* Local configuration for Roundcube Webmail */

// -------------------------
// DATABASE
// -------------------------
$config['db_dsnw'] = 'mysql://roundcube:Sysadm%21n%40Gm%401l@localhost/roundcubemail';

// -------------------------
// GENERAL
// -------------------------
$config['default_host'] = '127.0.0.1';
$config['default_port'] = 993;   // IMAPS port
$config['imap_auth_type'] = null;
$config['imap_conn_options'] = [
    'ssl' => [
        'verify_peer' => false,
        'verify_peer_name' => false,
    ],
];

// -------------------------
// SMTP
// -------------------------
// Using SSL (port 465)
$config['smtp_server'] = 'ssl://127.0.0.1';
$config['smtp_port']   = 465;           
$config['smtp_user']   = '%u';  // IMAP username
$config['smtp_pass']   = '%p';  // IMAP password
$config['smtp_auth_type'] = 'LOGIN';
$config['smtp_conn_options'] = [
    'ssl' => [
        'verify_peer' => false,
        'verify_peer_name' => false,
    ]
];

// -------------------------
// MANAGESIEVE (Filters)
// -------------------------
$config['managesieve_host'] = '127.0.0.1';
$config['managesieve_port'] = 4190;
$config['managesieve_usetls'] = false;   // true if using TLS
$config['managesieve_user'] = '';
$config['managesieve_pass'] = '';

// -------------------------
// PLUGINS
// -------------------------
// Only one attachment plugin
$config['plugins'] = [
    'acl',
    'additional_message_headers',
    'archive',
    'attachment_reminder',
    'autologon',
    'autologout',
    'debug_logger',
    'emoticons',
    'example_addressbook',
    'filesystem_attachments', // keep only this, remove database_attachments
    'help',
    'hide_blockquote',
    'http_authentication',
    'identicon',
    'identity_select',
    'jqueryui',
    'managesieve',
    'markasjunk',
    'new_user_dialog',
    'new_user_identity',
    'newmail_notifier',
    'password',
    'reconnect',
    'redundant_attachments',
    'show_additional_headers',
    'squirrelmail_usercopy',
    'subscriptions_option',
    'userinfo',
    'vcard_attachments',
    'virtuser_file',
    'virtuser_query',
    'zipdownload'
];

// -------------------------
// SUPPORT URL
// -------------------------
$config['support_url'] = '';

// -------------------------
// ENCRYPTION / SESSION KEY
// -------------------------
$config['des_key'] = 'MzgAgXrxBX5lSQMy1E3q8vaB';

?>

