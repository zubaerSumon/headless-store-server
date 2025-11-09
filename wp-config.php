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
define( 'DB_NAME', 'headless_woo' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

define('FS_METHOD', 'direct');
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
define( 'AUTH_KEY',         ' {BxNN#Dp&G~C*0v2e)sjYw<-NO# $tlOrD%9`lPay2KdQQ3>3,H4IF{q5@d4=Op' );
define( 'SECURE_AUTH_KEY',  '.:3Ex|;JUM@cHz$(+Sbx*YCT:%}Qz)4tJF*f1@L07Z)[_TTGO45qNI9i?abt$!%k' );
define( 'LOGGED_IN_KEY',    ',Ga!q7:1-~jtw=+NYAU.|B?)]M9a,u{ao[6kh30xu_M`3ha3PoxwZfl9ryq)%_T1' );
define( 'NONCE_KEY',        '= 9[#+k0u~XvLf`k0Ygl]r{(i21e]e+^^ALa;?eP`?cU|az*n~B+#Hb.]/K+vCb=' );
define( 'AUTH_SALT',        '2K`OF1M9O}O[F$u~lNzLT4|/@)B#wo+)=Or(e+/b*h6KBf,^#Ac]{YUJ*: #&;X2' );
define( 'SECURE_AUTH_SALT', 'H4f!U/8t-@HnF=3sL#GLORx(3evV[(dg}P@=#y$&2>e[ui}+p+|p;@~~e<k/,@~@' );
define( 'LOGGED_IN_SALT',   '8~M_gHZ!RaRKLu@gJmWjg)k/m]2[YJ?nO}WJzLRo&0*yrx,x0OmMQ HihmVJT&lE' );
define( 'NONCE_SALT',       'hyPXTnzo,QxFZ<u6*hnsSTrXv<rx4hN(#LD! Y4wPs,Z/zf*E,%:q=4B!G]&!KH9' );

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
