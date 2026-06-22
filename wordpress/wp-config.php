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
define( 'DB_NAME', 'new' );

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
define( 'AUTH_KEY',         ' %T!@(HTCxg:UP+Q|TtfqHkd]?;zitYRC{X3I>~jPvx$>>/yWW+XK%n1obx0uujB' );
define( 'SECURE_AUTH_KEY',  '.#UE?i*uNw^;40YF/+g1w#YZZ.n@J,^K9=gF6]>)/Iew:>5Ko]#8O`&euAn{|24=' );
define( 'LOGGED_IN_KEY',    'UnLw)mfkRlj85[`;XndZ>yWKr$Vl}_Ow^0&Mu)db(LI]+/ym1x.yHywsPEStv$4G' );
define( 'NONCE_KEY',        'p:HI!WO+93r48_$>Bf>[LNGmT2,ip!gty?$5_7 Xkh@vDIhiW*tEWz]i}zGEyWZ$' );
define( 'AUTH_SALT',        'Q.1wj%P@+.cc^Zic^ITVSZ>aO(w8&v4uo)ilxzKFSUf?<#26Z<+A;4V]Ca~I} <E' );
define( 'SECURE_AUTH_SALT', 'sfEXcCtY*Y-]F9@@%=%ufu!rY!ec>[fpJE=b?*!r%q]Mv54Chp&W`iyktevBio1g' );
define( 'LOGGED_IN_SALT',   'CP754oa &*S@LU#ISYGJ:S3]PA1{Nh`v<@3ZKzvapxS:EK0empxtorR0B]V_gdg!' );
define( 'NONCE_SALT',       'u5#[> ^Uf+U]2+fdDj<Yoo6-+$E/(]PTacB#kj.ePw`dOuno>`ohv9uu~AqwFKp4' );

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
