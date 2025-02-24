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
define( 'AUTH_KEY',          '$tuoRFf`9Sl=t-lI4+,0AC=2yqW]WS8wiMKk3iE09:Bv$b6Y]Cr(Oa=mW2k$7Z(X' );
define( 'SECURE_AUTH_KEY',   'wg8>yn%I/S NZ_gI;B+U-r:a-tfWt+@zc# YyHvzM%=`.w6[[y}pQ&`fn5s!%%U(' );
define( 'LOGGED_IN_KEY',     '&zx^@6TJddZe:9.Tog9^10hY^LjoEo5R%|C0skns/ZPY*kRzpsrsm6TpX+J|b3q>' );
define( 'NONCE_KEY',         'F5af-(Kbrg(aG3FPj,[GY[7^lFJayI,+(dd:N+`E*.j&S%qyz2U6,#1vokJ}D,!R' );
define( 'AUTH_SALT',         '8As)*t}Fq|`g`JxZ__+1@$76(DZ1jZStjJq}v!~N%vWP?S;%86}W_SJ=84#dd;:-' );
define( 'SECURE_AUTH_SALT',  '#CFs]Lu`be=OruE(LZ@ ee(H09FY7<t=6A413F~2<P/DpGaFpj;1,RR1Z{(.GGO(' );
define( 'LOGGED_IN_SALT',    ';rVEePpMo-8RabuKjMCMLxzFhQG1|dyY-<h*c%Ze(%O3 .U1zS})+O_FLZoQ#dxS' );
define( 'NONCE_SALT',        '&=va1)2V8&X;r=C.v?|xvC=c-pG#?~>c~]W^%_rM:ntn$<P,NC7vnEt!PY8.:Xy=' );
define( 'WP_CACHE_KEY_SALT', '+x;t1h(ITMb)n,-J|[Pt0(/d$+1zey{ju0:%yO*jnL:9Ec0XZ2mGec(r1siKxbp=' );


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
