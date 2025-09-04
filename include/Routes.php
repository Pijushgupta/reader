<?php
//This file rest routes definition
namespace Vuepress;

if (!defined('ABSPATH')) exit;
class Routes {
	const routes = array(
		array(
			'path' => '/catname/(?P<id>\d+)', //path after the namespace(REST) 
			'classname' => 'Vuepress\classes\Category', //namespace of Class containing method
			'methodname' => 'categoryIdToName' //method name
		),
		array(
			'path' => '/catposts/(?P<id>\d+)',
			'classname' => 'Vuepress\classes\Posts',
			'methodname' => 'getPostsFromCategory'
		),
		array(
			'path' => '/post/(?P<slug>[^..$\s]+)',
			'classname' => 'Vuepress\classes\Posts',
			'methodname' => 'getPostFromSlug'
		),
		array(
			'path' => '/recent',
			'classname' => 'Vuepress\classes\Posts',
			'methodname' => 'getRecentPosts'
		),
		array(
			'path' => '/search/(?P<querystring>[^..$]+)',
			'classname' => 'Vuepress\classes\Search',
			'methodname' => 'getResult'
		),
		array(
			'path' => '/cats',
			'classname' => 'Vuepress\classes\Category',
			'methodname' => 'getAllCatsWithPostNum'
		),
		array(
			'path' => '/bloginfo',
			'classname' => 'Vuepress\classes\Basic',
			'methodname' => 'siteMeta'
		),
		// nextjs
		array(
			'path' => '/getCatWithLatestPost',
			'classname' => 'Vuepress\classes\Category',
			'methodname' => 'getCatWithLatestPost'
		),
		//nextjs
		array(
			'path' => '/getPostsInSameTermFromPostId/(?P<id>\d+)',
			'classname' => 'Vuepress\classes\Posts',
			'methodname' => 'getPostsInSameTermFromPostId'
		)
	);
}
