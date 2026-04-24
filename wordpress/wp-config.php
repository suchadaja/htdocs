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
define( 'DB_NAME', 'wp_db' );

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
define( 'AUTH_KEY',         '3?Q%m*RZs<Pc;9SHiyjB4K;<yx:e[=7Og!ng6>t}J>BaIjKX8S.}L]F+A9R<][*|' );
define( 'SECURE_AUTH_KEY',  'TAVJvd^cRx,[RHn&*>BMWqLDN~fR92#rz(A7rjv!g DbmR-h)T[.8(5eWtT{s^KR' );
define( 'LOGGED_IN_KEY',    'K=V)T_t[s#_7$Wa?j#58T(kxDyXh[4h.I8&uvto098$oT!X{2$xnD!ha?fIn/#K5' );
define( 'NONCE_KEY',        '14*hLC& *Cw+u:31HHTKUuXJ@e4.ph]/Kz}.22lpG7 1yb@:mU&&et3L_8$XHo/[' );
define( 'AUTH_SALT',        'u}rk6gGbU:WlL& ?#})_ECD8g-ja`]6?N?-#uD@q$SvX?#+|zR55PPe)>D7/i`=P' );
define( 'SECURE_AUTH_SALT', '9t49b5;&AZhwt+X3if,{A[YY.yFk-<W[.@s#Vjd@i[+p_D`i*hiUA^S(]oyT}x0G' );
define( 'LOGGED_IN_SALT',   'rFn,S Kdc?(P9G,F)Qj3O}V,9<GY ~=9!caRp6@kZz1c0%|bv?I q]g{-V!=|80`' );
define( 'NONCE_SALT',       'YV/aEk P@X,0/S3`(WgqAK>>zGGCWzf33W-E*l6X8ELV:teI}JPG!Q5I`MEJ]ngW' );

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
