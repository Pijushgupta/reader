<template>
	<div class="max-w-screen-xl mx-auto min-h-screen flex flex-col md:flex-row">
		<div class="w-full fixed md:relative md:w-2/6 text-slate-600 dark:text-slate-200">
			<Postsidebar v-bind:id="postData.ID"/>
		</div>
			
		<main class="w-full md:w-4/6 prose  dark:prose-invert break-words max-w-none">
			<h1>{{postData.post_title}}</h1>
			<ins class="adsbygoogle"
     style="display:block"
     data-ad-format="fluid"
     data-ad-layout-key="-gw-3+1f-3d+2z"
     data-ad-client="ca-pub-6658261323029870"
     data-ad-slot="6707535348"></ins>
			<article  v-html="postData.post_content"></article>
			<ins class="adsbygoogle"
     style="display:block"
     data-ad-format="fluid"
     data-ad-layout-key="-gw-3+1f-3d+2z"
     data-ad-client="ca-pub-6658261323029870"
     data-ad-slot="6707535348"></ins>
		</main>
	</div>

</template>
<script setup>

import Postsidebar from '../Postsidebar.vue';


const props = defineProps({ postData: Object });



</script>