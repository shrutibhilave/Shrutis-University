<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'E7:4$;t1V|85hu^5>+0vmId:NMia#HERoR:sECXCtLeLc Sk_Qzc@8bh<GdZwGKx' );
define( 'SECURE_AUTH_KEY',   '[FD@,p3G-|ql|Xu:;?w=+&UkR0YYBkoW0MHtp(|_s0cW(n/.v%]k~|3M}+?lS>gr' );
define( 'LOGGED_IN_KEY',     'pON{v/SrH*7:0ed7z1Hk%GW,kt9hC@(io:/fLXX7JEz;; P[J;h?jWKZZfj$I(Y7' );
define( 'NONCE_KEY',         'xKMGhTbiyHp@_+r840W}aTM#r7vrr{t64JVs h41jF[H(.%OBRW{w#^-)7(4H:gP' );
define( 'AUTH_SALT',         'Q+7sGsQw{L s0.<[0+m`v_XGj+lugOKExvR,`^$TKv>5L^rSnyx%@4Zp-bgu`C&o' );
define( 'SECURE_AUTH_SALT',  'grUBl.*b#qqey*9wVM(Y#o6<?}WH:vPkM$xh+WrDCgG1#b3xEuV33^v-h/6?1}IB' );
define( 'LOGGED_IN_SALT',    'uE7$)]$mH&Mq[-6Z]2&l%YnyZ6? #^?|hGDEJ5di,`Okh|=zAl)oz#q)fB@NeXVC' );
define( 'NONCE_SALT',        'rI1u`c1G7qG)3JJ5ept9ZUAZ>RFaOs{eg$9j]}Fud4bfM{XV8AL2<7loi~Y~HB3M' );
define( 'WP_CACHE_KEY_SALT', 'C*%R @E>)$n%5_xxya4@qw|NH1U71=m$jmWkWm=uP1!x[M0@1I5VQ:1=Y-g;}u+F' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
