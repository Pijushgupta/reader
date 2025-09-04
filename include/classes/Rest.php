<?php

namespace Vuepress\classes;

if (!defined('ABSPATH')) exit();


use Vuepress\Routes;

class Rest {

	
	public static function enable() {
		add_action('rest_api_init', __CLASS__ . '::register');
	}
	/**
	 * Add rest path definition here
	 */
	public static function register() {
		$restNamespace = 'vuepress/v1';
		$allRoutes = Routes::routes;

		foreach ($allRoutes as $key => $route) {
			register_rest_route($restNamespace, $route['path'], array(
				'method' => 'GET',
				'callback' => array($route['classname'], $route['methodname'])
			));
		}
	}
}
