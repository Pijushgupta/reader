<template>
	<div class="dark:bg-slate-900">
		<Navigation @mode="handleMode"/>
		<RouterView/>
		<Cookies/>
	</div>
</template>
<script setup>
import Navigation from "./components/Navigation.vue";
import {ref, computed } from "vue";
import { RouterView } from 'vue-router'
import Cookies from "./components/Cookies.vue";
/* Basic config related to viewing mode*/
const mode = ref();
if (localStorage.getItem('mode') !== null) {
	mode.value = localStorage.getItem('mode');
	addClassToBody();
} else {
	// setting default mode 
	if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
		localStorage.setItem('mode','dark')
	 	mode.value = 'dark'; 
	} else {
		localStorage.setItem('mode','white')
	 	mode.value = 'white'; 
	}
	addClassToBody();
}


/** Triggers only on click */
function handleMode(visualMode) { 
	mode.value = visualMode; /** runtime */
	localStorage.setItem('mode', visualMode); /* updating local storage */
	addClassToBody();
}

function addClassToBody() { 
	document.body.setAttribute('class', mode.value);
}
/* ends */
</script>