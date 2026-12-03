<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'scpt_web' );

/** Database username */
define( 'DB_USER', 'scpt_web' );

/** Database password */
define( 'DB_PASSWORD', '47FpeS5[[h' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'osha2w6r5sys8c1q7e2ai3yajik9cayaka12dkxmnmcicpvsomdwldjp7vvxtv6p' );
define( 'SECURE_AUTH_KEY',  'rd7d7q1ceqkmakb5z70exxeep3umnwnmewd3lwng4f9q5tgybkxqhys4aqb24eip' );
define( 'LOGGED_IN_KEY',    'jgczg1iorvjec9gobad11hlxwrvcko2cyglxf6dfzzxcx0ea2dkdwvbfdtc1bnnn' );
define( 'NONCE_KEY',        'go06ljuap9ggw4qqzulbkkh4cdo5abez10pv1rao1imjtz8pcit9iu6rvreykw26' );
define( 'AUTH_SALT',        'elb0n8nmd8kthktnu1uf6835lxqp2sujkgel3bika5bm5krv3acain10x6ewwwur' );
define( 'SECURE_AUTH_SALT', 'hvzrjv2mcfmq0wstzl6xdsa6od00n2oh05psujrodjruchjidulahgrrvg9y3znn' );
define( 'LOGGED_IN_SALT',   'pbu71368yt5qqrbtm34bklfhkwqwxlbnxwhtbznhzbaqilh2vzzmhlblugicybh6' );
define( 'NONCE_SALT',       'y70djiz9ejfbaxxp2wrub2rfp9tbx1h4p2dsmltswjybk5gv2ywognalkv0a7hnq' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'web1_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';

@ini_set( 'upload_max_filesize' , '128M' );
@ini_set( 'post_max_size', '128M');
@ini_set( 'memory_limit', '256M' );
@ini_set( 'max_execution_time', '300' );
@ini_set( 'max_input_time', '300' );