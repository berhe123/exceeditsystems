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
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'exceeddb' );

/** MySQL database username */
define( 'DB_USER', 'root' );

/** MySQL database password */
define( 'DB_PASSWORD', '' );

/** MySQL hostname */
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
define( 'AUTH_KEY',         'ePukX<FG,opF[E6mx+#z1)b6!i#.p31D2xp@?+ORm~.`,_NblvX@t`@xZyPc*0p ' );
define( 'SECURE_AUTH_KEY',  ':d=sM7lZ.b2Z+68+Z/fJ?NDQsg9{Kg&#]c$Xh[KXkHCRF9^?W|A;EB9N3yWFC-)-' );
define( 'LOGGED_IN_KEY',    '?.#FME<Me+iMg/{`Y5F0vjCtpiNoGdnsFchD{LFYvhK8~ |RdX%<>)xqP4%`-S=a' );
define( 'NONCE_KEY',        'I(/+3=/fy5_|;j f-R,yV g[_!eB{S 9Dq#F nz00LV;ryR=znRZBH(Q+JxzOjCy' );
define( 'AUTH_SALT',        'u &h^Z{P^]RZ01$*/SQ[1|T)sarXh<Y0Gg|0w:vX)|ZdI-F7o;a@w1Htp]<I^=Nf' );
define( 'SECURE_AUTH_SALT', 'D@S3$VEhEJvK`(SXd],`P,1{P=eMEY+6P>Lyj8xa5b+>I!m]*,wz7{phL|]z8rk8' );
define( 'LOGGED_IN_SALT',   'oj.P)6DI&rsm{H:&Xxmn5c1E:Q1*EI.OOkx#R_YWD-vqhiz]NTo7c.KAeWrsr7P|' );
define( 'NONCE_SALT',       '@B2G8qkM-!uy*6jY1g7&W?E5%NM8iU%>bLD+aGgbAOk!&fbcv%sHJa/ @pxlz>!u' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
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
