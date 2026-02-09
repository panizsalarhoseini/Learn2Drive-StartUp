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
define( 'DB_NAME', 'Learn2Drive' );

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
define( 'AUTH_KEY',         'BY+_oOdRga0l!OlML<!of<sc/(1;~IBRJ#Sd3&{vA:Mc0c|uQ*%Hd+>8@a$-R8]}' );
define( 'SECURE_AUTH_KEY',  '75Tn-lD.W09LQ|5OJ=_#5kFl-Hg!U9j>t$NeXi%q.hImQ#0AH~s0M!:A/&)K3NbL' );
define( 'LOGGED_IN_KEY',    '4xS}]Y[r``/s$|+#7N4[(]{1Wm>ek|N{!5q#}mWl@AraR@dHd&{O5<r;S7o)ylPu' );
define( 'NONCE_KEY',        'wf6c[JJpSrpd{RdX%T.6`KQ`qnW=aX#g;-2tf@5;_@<S2mQi? 1Qw`3%/09Mb^w8' );
define( 'AUTH_SALT',        'y?1dcnoL%W4d[.gKF|X~?)O)VTF`TKW>:7$Bs##`IXmfecWI}yN.mS@#e5D*+2d.' );
define( 'SECURE_AUTH_SALT', '`Qo,VJuqD@|=7MofbM ]0ZP=l9|:YjdA9UpR8utrBPb@5#2k3)T0j2TI*k1l3$eQ' );
define( 'LOGGED_IN_SALT',   '-$dSq<&%&pFXnXkWpq7>,j$]`J0.~`BjQPXyvETg*X<!t@EtdPqhsY},/gfUd_Jk' );
define( 'NONCE_SALT',       '8b&N&55Rr3|bFF).fRbdFflN^%FeD#Yu$) QHjB5]_{/p{c69 -TQIT}F+^-[ocD' );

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
