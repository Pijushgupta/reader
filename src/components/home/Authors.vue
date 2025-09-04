<template>
	<div class="autors mt-5 flex flex-col md:flex-row flex-wrap justify-start md:items-center">
		<div v-for="cat in cats" :key="cat.ID" class="w-full md:w-1/2 lg:w-1/4  flex flex-col mb-4 md:mr-2 md:first:pl-0 md:last:pr-0">
			<RouterLink :to="cat.latest[0].relativelink" class="border dark:border-slate-800 p-4 rounded-lg ">
				<h2 class="text-xl mb-3">{{cat.cat_name}}</h2>
				<span class="block opacity-70 break-all mb-2" v-if="cat.category_description != ''">{{ sanitizer(cat.category_description.substr(0,140)) }}...</span>
				<span class="block">সংগৃহিত গল্প সংখ্যা : {{ convertNumEngToBen(String(cat.count)) }}</span> 
			</RouterLink>
		</div>
	</div>	
</template>
<script setup>
import { ref } from 'vue';
import { RouterLink } from 'vue-router';
import sanitizer from 'sanitize-html';
const cats = ref(false);
const allcats = () => {
	fetch('/wp-json/vuepress/v1/cats/', {
		method: 'GET',
		credentials: 'same-origin'
	})
		.then(res => res.json())
		.then(res => {
			cats.value = res
		
		})
		.catch(error => console.log(err));


}
allcats();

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