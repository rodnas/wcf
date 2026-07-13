<?php
//echo strtolower($_SERVER['SERVER_NAME']).'<br>';
ini_set('display_errors',-1);
define('SERVER_ROOT' , '');
//define('SITE_ROOT' , '/primecoder/wcf/');
//echo 'server:'.$_SERVER['SERVER_NAME'].'<br>';
define('FRONTENDADMIN',0);
define('DATABASETYPE' , 'mysql');
define('DATABASESETNAMES' , 'set names utf8');
define('STARTURL' , '/wcf');
switch(strtolower($_SERVER['HTTP_HOST'])) {
	case 'rodnas':
		define('DATABASESERVER' , 'localhost');
		define('DATABASESELECT' , 'wcf');
		define('DATABASEUSER' , 'root');
		define('DATABASEPASSWORD' , '');
		define('REQUESTARR' , 4);
		define('ROOT' , '/rodnas/primecoder/wcf/');
		break;
	case 'primecoder':
		define('DATABASESERVER' , 'localhost');
		define('DATABASESELECT' , 'wcf');
		define('DATABASEUSER' , 'root');
		define('DATABASEPASSWORD' , '');
		define('REQUESTARR' , 2);
		define('ROOT' , '/wcf/');
		break;
	case 'localhost':
		define('DATABASESERVER' , 'localhost');
		define('DATABASESELECT' , 'wcf');
		define('DATABASEUSER' , 'root');
		define('DATABASEPASSWORD' , '');
		define('REQUESTARR' , 3);
		define('ROOT' , '/wcf/');
		break;
	case 'wcf.rod':
	case 'wcf.wamp64.wloc':
		define('DATABASESERVER' , 'localhost');
		define('DATABASESELECT' , 'wcf');
		define('DATABASEUSER' , 'root');
		define('DATABASEPASSWORD' , '');
		define('REQUESTARR' , 1);
		define('ROOT' , '/');
		break;
	case 'wcf.rod:8012':
	case 'localhost:8012':
		define('DATABASESERVER' , 'localhost:3310');
		define('DATABASESELECT' , 'wcf');
		define('DATABASEUSER' , 'root');
		define('DATABASEPASSWORD' , '');
		define('REQUESTARR' , 2);
		define('ROOT' , '/wcf/');
		break;
	case 'wcf.xampp.wloc':
		define('DATABASESERVER' , 'localhost:3310');
		define('DATABASESELECT' , 'wcf');
		define('DATABASEUSER' , 'root');
		define('DATABASEPASSWORD' , '');
		define('REQUESTARR' , 1);
		define('ROOT' , '/');
		break;
	case 'localhost:8100':		// docker php742-mysql5730
		define('DATABASESERVER' , 'database:3306');
		define('DATABASESELECT' , 'wcf');
		define('DATABASEUSER' , 'root');
		define('DATABASEPASSWORD' , 'tiger');
		define('REQUESTARR' , 2);
		define('ROOT' , '/');
		break;
	case 'whitecollarfashion.hu':
		define('DATABASESERVER' , 'localhost');
		define('DATABASESELECT' , 'x005439_db');
		define('DATABASEUSER' , 'x005439_db');
		define('DATABASEPASSWORD' , '6B6CPdSJTC');
		define('REQUESTARR' , 1);
		define('ROOT' , '/');
		break;
	default:
		define('DATABASESERVER' , 'localhost');
		define('DATABASESELECT' , 'x005439_db');
		define('DATABASEUSER' , 'x005439_db');
		define('DATABASEPASSWORD' , '6B6CPdSJTC');
		define('REQUESTARR' , 1);
		define('ROOT' , '/');
		break;
}
?>