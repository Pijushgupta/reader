<?php

namespace Vuepress\classes;

use Vuepress\classes\Posts;

if (!defined('ABSPATH')) exit;
class Category {
	public static function categoryIdToName($data = false) {
		if ($data == false) return;
		$catId = $data['id'];

		$result = new \WP_REST_Response(get_the_category($catId), 200);
		$result->set_headers(array('Cache-Control' => 'max-age=2592000'));
		return $result;
	}

	public static function getAllCatsWithPostNum($data = false) {
		if ($data == false) return;
		$cats =  get_categories();
		foreach ($cats as &$cat) {
			$data['id'] = $cat->cat_ID;
			$data['ppp'] = 1;
			$data['nocache'] = true;
			$cat->latest = Posts::getPostsFromCategory($data);
		}

		$result = new \WP_REST_Response($cats, 200);
		$result->set_headers(array('Cache-Control' => 'max-age=172800'));
		return $result;

	}

	/**
	 * NEXTJs
	 *
	 * @return void
	 */
	public static function getCatWithLatestPost(){
		$categories = get_categories();
		
		$response = array();
		foreach($categories as $k => $category){
			$response[$k]['catname'] = $category->name;
			$response[$k]['catdesc'] = $category->description;
			$posts =  get_posts(
				array(
					'cat' => $category->term_id, 
					'posts_per_page' => -1,
					'orderby'	 => 'date',
					'order'=> 'DESC',
				)
			);
			$response[$k]['permalink'] = str_replace(get_bloginfo('url'),'',get_the_permalink($posts[0]->ID));
			$response[$k]['totalposts'] = count($posts);
			$response[$k]['id'] = $posts[0]->ID;
		}
		return $response;
	}
}
