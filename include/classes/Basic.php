<?php

namespace Vuepress\classes;

if (!defined('ABSPATH')) exit;
class Basic {
	public static $globalScopeName = 'Vuepress\classes\Basic';
	public static function works() {
		add_filter('pre_handle_404', array(self::$globalScopeName, 'disable404'), 10, 2);
		add_action('wp_enqueue_scripts', array(self::$globalScopeName, 'addCssAndJs'));
		add_action('wp_enqueue_scripts', array(self::$globalScopeName, 'removeWordpressCss'));
		add_action('wp_head', array(self::$globalScopeName, 'appendInlineScript'));
		add_action('init', array(self::$globalScopeName, 'removeEmoji'));
	}
	public static function disable404($preempt, $wp_query) {
		/** This to suppress 404 header - we will handle 404 from vue router*/
		return $preempt = true;
	}
	public static function removeWordpressCss() {
		wp_dequeue_style('wp-block-library');
		wp_dequeue_style('wp-block-library-theme');
		wp_dequeue_style('wc-blocks-style');
		wp_dequeue_style('classic-theme-styles');
	}
	public static function appendInlineScript() {
		printf('<script> var siteUrl = "%1$s";</script>', get_bloginfo('url'));
	}
	public static function removeEmoji() {
		remove_action('wp_head', 'print_emoji_detection_script', 7);
		remove_action('admin_print_scripts', 'print_emoji_detection_script');
		remove_action('wp_print_styles', 'print_emoji_styles');
		remove_action('admin_print_styles', 'print_emoji_styles');
		remove_filter('the_content_feed', 'wp_staticize_emoji');
		remove_filter('comment_text_rss', 'wp_staticize_emoji');
		remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
	}
	public static function addCssAndJs() {

		wp_enqueue_style(
			'tailwindCss',
			get_template_directory_uri() . '/dist/app.css',
			array(),
			3,
			'all'
		);

		wp_enqueue_script(
			'vuejs',
			get_template_directory_uri() . '/dist/main.js',
			array(),
			3,
			true
		);
	}

	public static function siteMeta() {
		$siteInfo['description'] = get_bloginfo('description');
		$siteInfo['title'] = get_bloginfo('title');
		return $siteInfo;
	}
}
