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
define( 'DB_NAME', 'stud_db' );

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
define( 'AUTH_KEY',         '-C<iF+;~><t.U/I[rwmt7T.zng=hC;(}Lw@EgE[+5ky58R4es&h(=:A-4yihB#(L' );
define( 'SECURE_AUTH_KEY',  ';xJAK+i@fMt7S6P..0dslx>%h^iz36HTRf[poBg;X.pxdFS+m$/4$)r}cpidfq7o' );
define( 'LOGGED_IN_KEY',    'I,+5&CuimipYj!?%!p#~HFI6o5w#Wc!tX$h.fD;G %yX1c$m$uYiTa@/!X,<PIl9' );
define( 'NONCE_KEY',        'GH;Ee@cOABQi.UM$##nlnd,!nT`U7FkN.G9N:!`*tK8QeAkwj$U4,[6=+zf8Q{CB' );
define( 'AUTH_SALT',        'j_BDxtX=h~a!7G+tOo3P;ra,QcBe5kzuwY!Hd[Zi:{@hIg9.BJqHHdL&Yz?08{au' );
define( 'SECURE_AUTH_SALT', 'k1Dm@]xuz5V<yRoU4 ;dt~s/c~f>~p-Q,<m{;gPzH82@g%xxk`-;Ri(+/X[FN<uI' );
define( 'LOGGED_IN_SALT',   'm=QHZL^d^6S}T,%hMV)cChvkgN@<BKfcP1z}j#T?<b-fq%1i/Bh+@b)!+rCEOHdW' );
define( 'NONCE_SALT',       'Q,.s8)7UOqA:M`sIn^pY>ll,5K_.jk96s|l9d%A>xSbYa4n[s}|t[05uibt6j|?l' );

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
$table_prefix = 'std_';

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
