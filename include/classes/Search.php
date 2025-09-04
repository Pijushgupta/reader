<?php

namespace Vuepress\classes;

if (!defined('ABSPATH')) exit();

class Search {
	public static function getResult($data) {
		$searchQuery = sanitize_text_field(urldecode($data['querystring']));

		/**
		 * Including Post to Search result
		 */
		$posts = get_posts(array(
			'post_type' => 'post',
			'posts_per_page' => -1,
		));
		$result = array();
		if (count($posts) > 0) {
			foreach ($posts as $key => $post) {
				if (preg_match("/{$searchQuery}/i", esc_html($post->post_title)) or preg_match("/{$searchQuery}/i", esc_html($post->post_content))) {
					$post->permalink 			= get_the_permalink($post->ID);
					$post->relativelink 		= str_replace(home_url(), '', $post->permalink);
					$post->category 			= get_the_terms($post->ID, 'category')[0]->name;
					$result[$key] 		= $post;
					//unset($posts[$key]);
				}
			}
		}
		/**
		 * ends
		 */

		/**
		 *  Including terms(category - author) to search result
		 */
		$terms = get_terms(array(
			'taxonomy' => 'category',
			'hide_empty' => true
		));
		if (count($terms) > 0) {
			foreach ($terms as $term) {
				if (preg_match("/{$searchQuery}/i", esc_html($term->name))) {
					$permalink = get_the_permalink(wp_get_recent_posts(array('post_type' => 'post', 'numberposts' => 1, 'category' => $term->term_id))[0]['ID']);
					array_unshift($result, array(
						'ID' => $term->term_id,
						'name' => $term->name,
						'permalink' => $permalink,
						'relativelink' => str_replace(home_url(), '', $permalink)
					));
				}
			}
		}




		return $result;
	}
}
