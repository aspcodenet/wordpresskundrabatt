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
define( 'DB_NAME', 'aaa111' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'hejsan123' );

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
define( 'AUTH_KEY',         'sH]Kh^Q1Y(KibK?gk~X|xoA[f#3//p>~#&ggpc$xdsEIq0EJy=pK@8a-9a]w6-S_' );
define( 'SECURE_AUTH_KEY',  'I^SGK%5^*ZAx*(g D/kEUE%v|5*IrOf[Vz;#(S/An7}cnZv0{v,:1-;`bobRC l@' );
define( 'LOGGED_IN_KEY',    's<y>/a/yj[Z;X!I08~#*@5RtJ!;(J.F[-T7 v=cs-P28;_Ub=bFZ|%r.Phd;KCyF' );
define( 'NONCE_KEY',        '|b~kO*c4[[2nJ )fMvfQ,R^*ROEL!:p1;zXT5(!]sx|qfu[k.0Fuud)tg%`j1wBU' );
define( 'AUTH_SALT',        'q|_BC%(*}2gQ[GqeJ-,W)(LN.mYjJ&~!z46;O;kyB5<60#K1MQ2XsNA)7|[4}7)<' );
define( 'SECURE_AUTH_SALT', '0]qr0]/^<4dj|KSr;%=;_OE2u)olq}0YS5|FZyQ.I~{O/C:T`lun7ewdhhEt->aX' );
define( 'LOGGED_IN_SALT',   'RLiXk~c`HPaXsqc3lRkFz!c0$5S}:G?.!xi6%_KvL<%mUI*6.85ro_&]kq}7#eq3' );
define( 'NONCE_SALT',       '?_CN^KES[W9X&q,[0IPo-,U=Cdlqq({< ..J)f]9mN)gt8As*h95{+X9t>Fe; !)' );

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
$table_prefix = 'wp_';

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


set_time_limit(300);
