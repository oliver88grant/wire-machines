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
define( 'DB_NAME', 'sql_www_wire_mac' );

/** Database username */
define( 'DB_USER', 'sql_www_wire_mac' );

/** Database password */
define( 'DB_PASSWORD', 'f4cfe4d05d333' );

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
define( 'AUTH_KEY',         '>)J&blxU@=ulS}Q/oQa;DiM/>?Fx`G&zc1:.$ehGQG<}WIuw7N2%6<3p75b|ZEaT' );
define( 'SECURE_AUTH_KEY',  'vPDMm>C!tV8bpc)3 Yj5[octh4IfZPu]>g](hqB_WEeKWAk/IQzhNHgOZsqLhR,B' );
define( 'LOGGED_IN_KEY',    ':gB ao>{4nf(lQZn}w.<0fp4.+5h>nj]zshWHVrU&W/;dvQVF:)WQ+/[Zuvi:WhM' );
define( 'NONCE_KEY',        'GOghqLk{9u=`(n}j?F|?90]OZ/Bmwvi/05*fCqA^&|?xcy50Uoxmk;mrMoa~+{{v' );
define( 'AUTH_SALT',        'nof#WJ8b*1Ry#$hgP8XM?w.?c>XcE*::6PYZSxKjFT/PTIGpJt<<+(hK:p,%{ dk' );
define( 'SECURE_AUTH_SALT', '}b~F>c3nb-/#}wu..c0 /h@a@%l7{P,-7Q>?v[kXzX5XbB0;~Idg89`.b(X5Wp)>' );
define( 'LOGGED_IN_SALT',   '+LE?*T*9mX]y{/k]8mv_Kb2g(-ki{?8f1Fm@:`43p:e26%Y~w@8p*fVltBqj5dbv' );
define( 'NONCE_SALT',       '#!!QU =><z${IpA[T=<>8#>J*@i~HG&?L=L@Gdor`XX1ONwr.2z{VDgF`En_Jffw' );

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
$table_prefix = 'wp_36d045_';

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

define( 'RT_WP_NGINX_HELPER_CACHE_PATH', '/dev/shm/nginx-cache/wp' );



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
