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
define( 'DB_NAME', 'm9834_lentone' );

/** Database username */
define( 'DB_USER', 'm9834_lentone' );

/** Database password */
define( 'DB_PASSWORD', 'LentOne2272233' );

/** Database hostname */
define( 'DB_HOST', 'mysql4.serv00.com' );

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
define( 'AUTH_KEY',         'p z_so7`#onhk&BgDoE2$XBeCjmL|o0mkOG2}9?]!d?<ZwkLHQfO.z*/-(Q]LjH`' );
define( 'SECURE_AUTH_KEY',  '+(WmZUzx^qw[r$O(Ba_W`;1Wh/(8maDlPB?F%,?{&0Vq:SbC!H+PggV1]d)`qDjA' );
define( 'LOGGED_IN_KEY',    'hxDXN.-];JMhRLl%E^Opf=e` C=[*A-m6{{6%IZyPOBK?RH9LzVld`z+&n;p=Xh,' );
define( 'NONCE_KEY',        'J2kZ2144+H!a%,#,x-y;q-3g:$^1aP||QtmJQYT6qjT]8pzz*!|{9C(l86ALxyWU' );
define( 'AUTH_SALT',        ',[ww=8&`:wI>Q)8Tyu8p+MAaOP!PnW ~AaE-N72{{s l_gPxQr*$2`!D1sv}ulvo' );
define( 'SECURE_AUTH_SALT', 'sod,DM=8 WiS!=d[u%S>0J200(Qp:=l-K(l}!V/#8NAk^,rukl3?Bz?^paAPu:EM' );
define( 'LOGGED_IN_SALT',   'm=iedKZ/QK:[rwZ#i[}^XA`{m15{`!2J$?15y#|HJsr:v??O@~Dm*~XTKUxqeV7|' );
define( 'NONCE_SALT',       '9uE^H`-a(hs<9]668/v8&[%BJD7qBPbmr$Rdi@&Q|BaJCa)2MZ?j,e-2<zz~Uv`9' );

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
