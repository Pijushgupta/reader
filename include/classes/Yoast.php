<?php

namespace Vuepress\classes;

if (!defined('ABSPATH')) exit;

class Yoast {
	public static function addYoastData($postObj) {


		$yoast_title = get_post_meta($postObj->ID, '_yoast_wpseo_title', true);
		if (empty($yoast_title)) {
			$wpseo_titles = get_option('wpseo_titles', []);
			$yoast_title  = isset($wpseo_titles['title-' . $postObj->post_type]) ? $wpseo_titles['title-' . $postObj->post_type] : get_the_title();
		}
		//replacing %%title%% type in string
		$yoast_title = wpseo_replace_vars($yoast_title, $postObj);

		$yoast_post_description = get_post_meta($postObj->ID, '_yoast_wpseo_metadesc', true);
		if (empty($yoast_post_description)) {
			$wpseo_titles           = get_option('wpseo_titles', []);
			$yoast_post_description = isset($wpseo_titles['metadesc-' . $postObj->post_type]) ? $wpseo_titles['metadesc-' . $postObj->post_type] : '';
		}
		//replacing %%title%% type in string
		$yoast_post_description = wpseo_replace_vars($yoast_post_description, $postObj);

		if (empty($yoast_post_description)) {
			$yoast_post_description = get_option('blogdescription');
		}


		$yoast_meta_canonical = get_post_meta($postObj->ID, '_yoast_wpseo_canonical', true);
		if (empty($yoast_meta_canonical)) {
			$yoast_meta_canonical = get_the_permalink($postObj->ID);
		}

		$postObj->yoast_title = $yoast_title;
		$postObj->yoast_meta_description = $yoast_post_description;
		$postObj->yoast_meta_canonical = $yoast_meta_canonical;

		return $postObj;
	}
}
