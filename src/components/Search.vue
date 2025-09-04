<template>
	<div v-show="search.searchModal === true"  class="modal fixed inset-0  z-50 backdrop-blur bg-white/65 dark:bg-slate-800/60 ">
		<div class="container max-w-screen-sm mx-auto px-5 md:px-0">
			<div class="w-full  flex flex-row justify-center mt-20  ">
				<div class="w-full flex flex-col rounded-lg bg-white dark:bg-slate-800 border dark:border-slate-800 overflow-hidden ">
					<div class="w-full flex flex-row justify-between items-center py-2">
						<span class="p-2">
							<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 stroke-sky-500 "> <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /> </svg>
						</span>
						<input 
						v-model="searchString"
						autofocus="true"
						class="w-full bg-transparent rounded py-2 px-4 focus:outline-none focus-visible:outline-0 text-slate-600 dark:text-slate-200" 
						placeholder="অনুসন্ধান করুন"
					
						/>
						<span 
						@click="search.toogleSearchModal"  	
						class="cursor-pointer p-2">
						<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" class="w-6 h-6 stroke-sky-500 "> <path strokeLinecap="round" strokeLinejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /> </svg>

						</span>
					</div>
					<div v-if="searchString.length > 0 && searchString != ''" class="max-h-[calc(100vh-200px)] overflow-auto" @click="search.toogleSearchModal">
						<RouterLink 
						:to="item.relativelink" 
						v-for="item in searchedResult" 
						:key="item.ID" 
						class="flex flex-row m-2 mb-0 last:mb-2 ">
							<div class="rounded p-2  w-full flex flex-col border dark:border-slate-700 text-slate-600 dark:text-slate-200 hover:bg-sky-100 dark:hover:bg-sky-700">
								<div class="flex flex-row items-center">
									<span v-if="item.category" class="text-lg">{{item.category}}</span>
									<span v-if="item.name" class="text-lg">{{item.name}}</span>

									<svg v-if="item.category && item.post_title" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"> <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /> </svg>
									<span v-if="item.post_title" class="">{{item.post_title}}</span>
								</div>						
								<span v-if="item.post_content">{{sanitizer(item.post_content,{allowedTags: []}).substr(0,140)}}</span>
							</div>
						</RouterLink>
					</div>
					
				</div>
			</div>
		</div>
	</div>
</template>
<script setup>
import { ref, watch, } from 'vue';
import { menuStatus } from '../stores/navigation';
import sanitizer from 'sanitize-html';
import { RouterLink } from 'vue-router';
const search = menuStatus();
const searchString = ref('');
const searchedResult = ref(false);


const getResult = () => {
	let searchable = searchString.value.trim();
	if (searchable == '') return;
	if (searchable.length < 1 ) return;
	fetch('/wp-json/vuepress/v1/search/' + searchable, { method: 'GET', credentials: 'same-origin' })
		.then(res => res.json())
		.then(res => {
			
			
				searchedResult.value = res;
			
		})
		.catch(err => console.log(err));
}

watch((searchString), (newVal) => {
	getResult();
	
})

const addClassToApp = () => {
	
	if (search.searchModal === true) {
		document.querySelector('#app').setAttribute('class','no-scroll');
	}
}

const removeClassFromApp = () => {
	let appClass = document.querySelector('#app').getAttribute('class');
	if (appClass.search('no-scroll') !== -1) {
		appClass = appClass.replace('no-scroll', '');
	}
	document.querySelector('#app').setAttribute('class',appClass);
}

watch(() => search.searchModal, (newVal) => {
	if (newVal === true) {
		addClassToApp();
	}
	if (newVal === false) {
		removeClassFromApp();
	}
})



</script>
