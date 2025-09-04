<?php

namespace Vuepress\classes;

if (!defined('ABSPATH')) exit;

use Vuepress\classes\Yoast;

class Posts {
	public static function getPostsFromCategory($data = false) {
		$posts =  get_posts(array(
			'cat' => intval($data['id']),
			'posts_per_page' => $data['ppp'] ? intval($data['ppp']) : -1
		));
		//adding permalink and relative link
		foreach ($posts as &$post) {
			$post->permalink = get_the_permalink($post->ID);
			$post->relativelink = str_replace(home_url(), '', $post->permalink);
		}
        if($data['nocache'] == true){
            return $posts;

        }
        $result = new \WP_REST_Response($posts, 200);
        $result->set_headers(array('Cache-Control' => 'max-age=172800'));
        return $result;



	}
	public static function getPostFromSlug($data = false) {
		//if slug not provided, return 
		if ($data == false) return;
		//First try with the post_type of 'post'
		$postObj = get_page_by_path(urldecode($data['slug']), OBJECT, 'post');
		//if return is null, then try with the post_type of 'page'
		if ($postObj == null) {
			$postObj = get_page_by_path(urldecode($data['slug']), OBJECT, 'page');
		}
		if ($postObj == null) {
			return new \WP_Error('no_post', 'invalid post slug', array('status' => 404));
		}
		//Count Page/Post view
		$postView = get_post_meta($postObj->ID, 'post_views', true);
		if ($postView == null or $postView == '' or $postView == false) {
			update_post_meta($postObj->ID, 'post_views', 1);
		} else {
			$postView = intval($postView + 1);
			update_post_meta($postObj->ID, 'post_views', $postView);
		}
		//ends
		$postObj->post_title = esc_html($postObj->post_title);
		$postObj->canonical = get_the_permalink($postObj->ID);

		//Comment the below line incase you don't have yoast
		$postObj = Yoast::addYoastData($postObj);

        $result = new \WP_REST_Response($postObj, 200);
        $result->set_headers(array('Cache-Control' => 'max-age=172800'));
        return $result;
	}
	public static function getRecentPosts() {
		$posts =  get_posts(array('posts_per_page' => 30, 'order_by' => 'ASC'));
		foreach ($posts as &$post) {
			$post->permalink = get_the_permalink($post->ID);
			$post->relativelink = str_replace(home_url(), '', $post->permalink);
			$post->category = get_the_terms($post->ID, 'category')[0]->name;
		}
        $result = new \WP_REST_Response($posts, 200);
        $result->set_headers(array('Cache-Control' => 'max-age=172800'));
		return $result;
	}
	/**
	 * NextJs
	 *
	 * @param boolean $data
	 * @return void
	 */
	public static function getPostsInSameTermFromPostId($data = false){
		if($data == false ) return;
		$term = get_the_terms($data['id'],'category');
		
		if(empty($term)) return;
		
		$posts = get_posts(array(
			'cat'=> $term[0]->term_id,
			'posts_per_page' => -1,
		));
		$sidebarPostList = array();

		foreach($posts as $k => $post){
			$sidebarPostList[$k]['termname'] = $term[0]->name;
			$sidebarPostList[$k]['id'] = $post->ID;
			$sidebarPostList[$k]['title'] = $post->post_title;
			$sidebarPostList[$k]['permalink'] = str_replace(get_bloginfo('url'),'',get_the_permalink($post->ID));
		}

		return $sidebarPostList;
	}
}
