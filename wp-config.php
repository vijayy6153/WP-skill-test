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
define( 'DB_NAME', 'wordpress_practicle' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'pass' );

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
define( 'AUTH_KEY',         ']A1; KEdwI&(,vd#:)_kes~4wmWuQm78]Yd&A<%HLM>.gkvkBy>SY<h~4DI7-!py' );
define( 'SECURE_AUTH_KEY',  'H;w?YmHd9B=RZUa[e~E=n? W![$1Ya7Xw2@OU50T30$Wujy9;P4(^`=% 2!GXm,^' );
define( 'LOGGED_IN_KEY',    '<f#U,g*flh3N[vBzlSN}~[Q>Ur?bj}5I3S1i)GT_P2qTbV!@&jqz}mrDuY%NA:``' );
define( 'NONCE_KEY',        '<pR&l*8/CDu*ltyJH`{{/O4U VFG>i?3Zt,j>S!NwS+L0%LX1NOxaMGb^AX[&(-6' );
define( 'AUTH_SALT',        'C-=Y}b_D|W!>r#VqCp_3IPi?00cP2@m/;i4MOf&WYEk,6pusCwItt:o- eDOF=57' );
define( 'SECURE_AUTH_SALT', 'nGt nNPlhg;d~dD@nMokZ#3|E<-*0Pkstyg8.9Z3&p`VVZ}g1Vu]WbmUSQG 6^pu' );
define( 'LOGGED_IN_SALT',   'V.,da)M7AUgwf9SY,kr4U.r>mJn;GJn$f6P<GC(d5i$;5ef3.5F>U2 sU RG0*d#' );
define( 'NONCE_SALT',       'PI8}h2.eW^`e^,-fJN<9RYzsfT|q5MMsRs%aBe13[ml~7e=s(V_heYxDl(n<yyH[' );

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
