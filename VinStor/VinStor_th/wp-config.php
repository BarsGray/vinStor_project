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
define( 'DB_NAME', 'aspectvrn_winstor' );

/** Database username */
define( 'DB_USER', 'aspectvrn_winstor' );

/** Database password */
define( 'DB_PASSWORD', 'aKqJp1bV' );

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
define( 'AUTH_KEY',         '.SU)&ABg3G)4(N&Pxxf{MQtDTx3W5.J+k!}Kspd%n9)+N4#J0rij5bD)rCZA!CQ|' );
define( 'SECURE_AUTH_KEY',  '$N.QZV_$.mdgpqqz}Qp!>D/t>G<L~nlNutxu9xiA$nxn^MD1q)1wNuzGfu12%M+0' );
define( 'LOGGED_IN_KEY',    '%0={:y/{<:R01YQB,NYM82a6AJJ~2va!xPFnCKo;qD|{.EH.bFZ3dUhBprx@IZ~d' );
define( 'NONCE_KEY',        'g.lqkI*K<pe#sw%w]XZ~R?@IBI3Tq-T~X6D1)S8PB|jt>rl-lXODR0 _n6@[)/T;' );
define( 'AUTH_SALT',        'mr7ZX5D7M*9=RVgEi%E#Cz:TP-(_bC)w~yiwq<TQ-&Z[Gfpj#e._lbgxuROv<i*z' );
define( 'SECURE_AUTH_SALT', 'y.hLQZ|d6_8S|(6K1T;`a<;wDm09Gtes~&u_th8TCS9$<{fc>#t%m~Vp$s>=$Jj?' );
define( 'LOGGED_IN_SALT',   'BtlDZluzW]hNOE6vDI,RGFR]Qg8hU2FtFE:VuMbb|N%M V_7,9j$3HSIr8c/X{GZ' );
define( 'NONCE_SALT',       'H~B!T@s![oMl)Y/h~SccXW6L{C&>eo3lwkFzNi*nF0cQ<Uo?Lyh]z4Lim2;CdGwz' );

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
// define( 'WP_DEBUG', false );
define( 'WP_DEBUG', true );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
