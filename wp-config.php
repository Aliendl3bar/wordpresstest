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
define( 'DB_NAME', 'wordpress-test' );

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
define( 'AUTH_KEY',         '<vA=5nH6b4!Z|C yAU|F?d]yA#fEPy4 X2S{J=wDd-$1Zf)q_9c7%f`v)l^yb]J$' );
define( 'SECURE_AUTH_KEY',  'PVX8-ZiK&]T69(qYjJWfJlM#VR|qVRBI}eGy~1BT_b@4#E9sV,/HNlw#xYLFPFa<' );
define( 'LOGGED_IN_KEY',    '~`C13V7zw(S)CghH=N`2Uxm&eQ#ar>:?3ET zTUv HmFXus7X;!{lTK7i+=Vc_//' );
define( 'NONCE_KEY',        'FX=e6VEY.W6.n{wp:Nc38!o*},k` F9XKnniRiS..vJRDm%jx*fU8PIkx0T#nx;N' );
define( 'AUTH_SALT',        '#MP9TMN}EN:L&$0{2JkcLKJ]-g)S$~Nc`.hi69_aR&DJEfRApD94s#{%_x>AK.Kd' );
define( 'SECURE_AUTH_SALT', 'AZ%5KWJGyu cy>t2HDM}h_kj(dN~Qi&WWopZ#pM#oG5uY[+f_%J*&TAj8u7V%WF]' );
define( 'LOGGED_IN_SALT',   'k*E2dr89j1R@F(~WGZ|%>vBU+4=`mGx  CJY/|H*Mb A-tA#i?%1~|Q[wfYZ&HDl' );
define( 'NONCE_SALT',       'w-hP~yOt$bskiD=]sQ3@gSF5eAOM`Q,TCPXM[N=Xg]3T0uDXrsO=hO%C=kSPE6g2' );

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
