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
define( 'DB_NAME', 'kidneyfoundation' );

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
define( 'AUTH_KEY',         '?KC.cE<sg1dv}RPa@aF=3$Yv{x YR;//Ea,t$%=j_xHk>n]NdVxM,Q*wJxhW.)*l' );
define( 'SECURE_AUTH_KEY',  '!;S];/+zSoVA}hrm7y**vMn.H)|/iZbO;U76fmMo{uza_[sK}F20lR*.j[p=Y:aC' );
define( 'LOGGED_IN_KEY',    'FxG-Ux(Mp2Oi%H6wRSNR}_)L#5-YG+4}&^8& ~xhN_yo5<[GH#(tzbmMQCHRI2e?' );
define( 'NONCE_KEY',        '>g.s e.`eJA22Q9`L.cqy~$GG4>S+[q*~3mX8DTa=Ski8nk.>B+8cyy-e6 Uc|[=' );
define( 'AUTH_SALT',        '7<]ldZ(,42IO[l24x+KjMnd7&CjDJhjc-04lL;-`V l,&@V9G`=jJg<cMCu3{E5w' );
define( 'SECURE_AUTH_SALT', '1+Pwp*5-,QE`ZF(SU*:U/d+E7ACv: L|B?Y149=sx+biv.l^&7ba1WA456f2PDX ' );
define( 'LOGGED_IN_SALT',   'oA.exb7$@2|X(jB}M/{-R}f3_S;e_(QG}p&0r=:KP,rV~BS5o>xvhQIt{}jVAw8V' );
define( 'NONCE_SALT',       'nWuHLNl-D3GNiQ-0{m2O19onygT]oDuB!b.HqV7S?2d>,]R{iLLj=UAlhga~U6vX' );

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
$table_prefix = 'kf_';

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
