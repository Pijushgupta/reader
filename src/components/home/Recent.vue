<template>
	<div class="recent-parent flex flex-col md:flex-row md:items-center  overflow-hidden">
		<div class="recent-heading ">
			<h2 class="md:rotate-180 row-heading ">সর্বশেষ প্রকাশিত</h2>
		</div>
		<div class="recent-body w-full md:px-4 py-2">
			<template v-if="recentItems !== false">
				<div class="flex flex-row overflow-x-auto items-start min-h-[248px]">
					<RouterLink  :to="item.relativelink" v-for="(item,index) in recentItems" v-bind:key="index" class="min-w-full md:min-w-[25%] p-2 ">
							<div  class=" flex flex-col justify-between overflow-hidden ">
								<h2 class="p-2 font-semibold ">{{item.post_title}}</h2>
								<h3 class="p-2 font-bold opacity-80">{{item.category}}</h3>
								<span class="block p-2 opacity-70" v-html="sanitizer(item.post_content,{allowedTags: []}).substr(0,140)"></span>
								<span class="m-2">{{convertNumEngToBen(item.post_date.substr(0,item.post_date.indexOf(' ')))}}</span> 
							</div>
					</RouterLink>
				</div>
			</template>
		</div>
	</div>
</template>
<script setup>
import { ref } from 'vue';
import sanitizer from 'sanitize-html';
import { RouterLink } from 'vue-router';
const recentItems = ref(false);
function getThirtyNewPost() {
	fetch('/wp-json/vuepress/v1/recent/', {
		method: 'GET',
		credentials: 'same-origin'
	})
	.then(res => res.json())
		.then(res => { 
			//console.log(res);
			if (res !== null && res.length !== 0) {
				recentItems.value = res;
			}
		})
	.catch(err => console.error(err));
} 
getThirtyNewPost()

//This convert english date to bengali date - Just changing characters
function convertNumEngToBen(text) {
	
	const subset = [
		'০','১','২','৩','৪','৫','৬','৭','৮','৯'
	]
	let returnable = '';
	for (let i = 0; i < text.length; i++){
		if (subset[Number(text[i])]) {
			returnable += subset[Number(text[i])];
		} else if(text[i] == '-'){
			returnable += '/';
		} else {
			returnable += text[i];
		}
	}
	return returnable;
}

</script>