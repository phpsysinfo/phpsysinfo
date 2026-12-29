<?php
/**
 * generate the xml
 *
 * PHP version 5
 *
 * @category  PHP
 * @package   PSI_XML
 * @author    Michael Cramer <BigMichi1@users.sourceforge.net>
 * @copyright 2009 phpSysInfo
 * @license   http://opensource.org/licenses/gpl-2.0.php GNU General Public License version 2, or (at your option) any later version
 * @version   SVN: $Id: xml.php 614 2012-07-28 09:02:59Z jacky672 $
 * @link      http://phpsysinfo.github.io/phpsysinfo
 */

header('X-Content-Type-Options: nosniff');

 /**
 * application root path
 *
 * @var string
 */
define('PSI_APP_ROOT', dirname(__FILE__));

require_once PSI_APP_ROOT.'/includes/autoloader.inc.php';

if ((isset($_GET['json']) || isset($_GET['jsonp'])) && !extension_loaded("json")) {
	header('Content-Type: application/xml; charset=utf-8');
	echo '<Error Message="The json extension to php required!" Function="ERROR"/>';
} else {
	// check what xml part should be generated
	if (isset($_GET['plugin']) && is_string($_GET['plugin'])) {
		$safe_plugin = preg_replace('/[^a-zA-Z0-9_]/', '', $_GET['plugin']);
		$output = new WebpageXML($safe_plugin);
	} else {
		$output = new WebpageXML();
	}
	if (defined('PSI_CORS_ORIGIN') && is_string(PSI_CORS_ORIGIN) && PSI_CORS_ORIGIN !== '') {
		header('Access-Control-Allow-Origin: ' . PSI_CORS_ORIGIN);
	}
	// generate output in proper type
	if (isset($_GET['json']) || isset($_GET['jsonp'])) {
		header('Cache-Control: no-cache, must-revalidate');
		$json = $output->getJsonString();
		if (isset($_GET['jsonp'])) {
			header('Content-Type: application/javascript; charset=utf-8');
			echo (isset($_GET['callback']) && is_string($_GET['callback']) && !preg_match('/[^\w]/', $_GET['callback'])) ? $_GET['callback'] : '';
			echo '('.$json.')';
		} else {
			header('Content-Type: application/json; charset=utf-8');
			echo $json;
		}
	} else {
		$output->run();
	}
}
