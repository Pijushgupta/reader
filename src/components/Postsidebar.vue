<template>
	<Transition>
	<div v-show="deviceType === 'md' || changeMenu.menuOpen === true " class="  relative  backdrop-blur   md:sticky md:top-[75px] md:backdrop-blur-0 md:bg-inherit  w-2/3 pr-5 md:w-full -mt-5   pt-5 -ml-5  md:mt-0 md:pt-0 md:ml-0 ">
			
		<div class="flex flex-row justify-between  inline pb-1 pl-5 md:pl-0">
			<h2 class="font-semibold  text-xl border-b dark:border-b-slate-800">{{cat.cat_name}}</h2>
		</div>
	
		<ul class="py-3 pb-9   overflow-y-auto  h-[calc(100vh-100px)] md:min-h-[calc(100vh-100px)] w-full   pl-5 md:pl-0">
			<li class="py-2" v-bind:class="id === post.ID ? 'font-bold ':''" v-for="post in posts" :key="post.ID" @click="changeMenu.toggleMenu"><RouterLink class="block" :to="post.relativelink">{{post.post_title}}</RouterLink></li>	
		</ul>
	</div>
</Transition>
</template>
<script setup>
import { ref, watch, computed, onMounted, onUnmounted } from 'vue';
import { RouterLink } from 'vue-router';
import { menuStatus } from '../stores/navigation';

const  changeMenu  = menuStatus();
/*receiving post id*/
const props = defineProps({ id: Number });
const cat = ref(0);
const posts = ref(0);
const deviceWidth = ref(window.innerWidth);

function getCat() {
	fetch('/wp-json/vuepress/v1/catname/' + props.id, { method: 'GET', credentials: 'same-origin' })
		.then(res => res.json())
		.then(res => {
			if (res.length !== 0) {
        console.log(res);
				cat.value = res[0];
			}
		})
		.catch(err => console.log(err));
}
getCat();

watch(cat, (newval, oldVal) => {
	getPostsFromCat();
})

watch(props, () => {
	getCat();
})

function getPostsFromCat() {
	fetch('/wp-json/vuepress/v1/catposts/' + cat.value.cat_ID, { method: 'GET', credentials: 'same-origin' })
	.then(res => res.json())
	.then(res => {
		
		posts.value = res;
  })
	.catch(err => console.log(err));
}
function onWidthChange() {
	deviceWidth.value = window.innerWidth;
}

const deviceType = computed(() => {
	
	if (deviceWidth.value >= 786) return 'md';
	if (deviceWidth.value < 786) return 'sm';
})

onMounted(() => {
	
	window.addEventListener('resize', onWidthChange);
})
onUnmounted(() => {
	window.removeEventListener('resize', onWidthChange);
})






</script>

<style scoped>
.v-enter-active{
  transition: opacity 0.5s ease;
}

.v-enter-from,
.v-leave-to {
  opacity: 0;
}
</style>