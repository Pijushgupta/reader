<?php

namespace Vuepress;

if (!defined('ABSPATH')) exit;

use Vuepress\classes\Basic;
use Vuepress\classes\Rest;

class Init {
	public static function do() {
		ini_set('display_errors', 'Off');
		Basic::works();
		Rest::enable();
	}
}
