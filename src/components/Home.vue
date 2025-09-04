<template>
	<div class="px-5 mt-5 text-slate-600 dark:text-slate-200">
<!--	<div class="max-w-screen-xl mx-auto  flex flex-col md:flex-row ">-->
<!--		<Recent/>-->
<!--	</div>-->
	<div class="max-w-screen-xl mx-auto">
		<Authors />
	</div>
</div>
</template>
<script setup>
import { onMounted , ref } from 'vue';
import Recent from './home/Recent.vue';
import Authors from './home/Authors.vue';
const blogInfo = ref();
function getBlogInfo() {
	fetch('/wp-json/vuepress/v1/bloginfo', { method: 'GET', credentials: 'same-origin' })
		.then(res => res.json())
		.then(res => {
			document.title = res.title + ' - ' + res.description;
			if (document.querySelectorAll('meta')) {
				let metas = document.querySelectorAll('meta');
				metas.forEach((meta) => {
					if (meta.name === 'description') {
						meta.remove();
					}
				})
			}
			const tag = document.createElement("meta");
			tag.setAttribute("name", "description")
			tag.setAttribute("content", res.description);
			document.head.appendChild(tag);
		})
		.catch(err => console.log(err));
}
getBlogInfo();

onMounted(() => {
	// if (document.querySelectorAll('meta')) {
	// 	let metas = document.querySelectorAll('meta');
	// 	metas.forEach((meta) => {
	// 		if (meta.name === 'description') {
	// 			meta.remove();
	// 		}
	// 	})
	// }
	// const tag = document.createElement("meta");
	// tag.setAttribute("name", "description")
	// tag.setAttribute("content", );
	// document.head.appendChild(tag);
}
);
</script>