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
define( 'DB_NAME', 'tax' );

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
define( 'AUTH_KEY',         'm$#y7:)?1w2P0*}QE{^$kHS.8TV lloLBO`^_)}NMB2:$;akbz K%AT9=xL%kQf*' );
define( 'SECURE_AUTH_KEY',  'S&<nlhK]uNQ^5T]8$&rBdHeYLSIV5]5+wV2HVHojZXP>`hn4Zc)M35v3P_!AMW>M' );
define( 'LOGGED_IN_KEY',    'B- &&x^|{]&UqW4|D8e:a=4&7[):c[h hmF*_mW=h(g0be^)G#)]v)T}qB]mHhI@' );
define( 'NONCE_KEY',        'Ds^{ cYA_U75=LZC>#he>Bs4j.^d0h4D4(4Wur5O5E6Z]}+&qJ)(8~? Y~D:j4NX' );
define( 'AUTH_SALT',        ':_.?yV8Uy0M7ks~5q2t`9 *>TY(,|i1dg4?j,R9eRR6u*4eT,daPKHr$c%TKI-qJ' );
define( 'SECURE_AUTH_SALT', 'r9jc6Z v?EeJV>gyQAT8fX+b<.`4vzK^l(t,{WbE=AOu>jd8>pig)UwuY7DZ^J&g' );
define( 'LOGGED_IN_SALT',   '#W*=~[bVnky@zwIeJu=hVYCNXIoH,/Zvj >Sp]zX}wX%Em0m/(iaG2B4rc1;pl>j' );
define( 'NONCE_SALT',       '-N@U&M37mD]Bxu9NvFz&U{`Iv[5ViD-!5X$8pmvA+6{<Wr/[`??+L0ViV_:y.QW&' );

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
