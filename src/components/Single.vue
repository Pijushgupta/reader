<template>
	<div v-if="!singleData.hasOwnProperty('data') || singleData.data.status !==404" class="px-5 mt-5">
		
		<template v-if="singleData.post_type === 'post'">
			<Post :postData="singleData" />
		</template>
		<template v-if="singleData.post_type === 'page'">
			<Page :postData="singleData" />
		</template>
		<template v-if="singleData == 'neterror'">
			<Neterror/>
		</template>
	</div>
</template>
<script setup>
import Post from './single/Post.vue';
import Page from './single/Page.vue';
import Neterror from './Neterror.vue';
import { ref, watch, onMounted, onUnmounted } from 'vue';
import { menuStatus } from '../stores/navigation';
import sanitizer from 'sanitize-html';




const fontController = menuStatus();

const props = defineProps({ pageslug: String });
const singleData = ref(false);
function getSingleContent() {
	fetch('/wp-json/vuepress/v1/post/' + props.pageslug, { method: 'GET', credentials: 'same-origin' })
		.then(res => res.json())
		.then(res => { 
			singleData.value = res;
			
		} )
		.catch(err => {
				console.log(err);
				singleData.value = 'neterror';
			}
			
		);
}
getSingleContent();

//watching this for slug change and re-initiate fetching of data
watch(props, (newVal, oldVal)=>{
	getSingleContent();
})

//adding watcher just to redirect 404 and to change meta 
watch(singleData, (newVal, oldVal) => {
	
	
	if (newVal.hasOwnProperty('data') && newVal.data.status === 404) {
		console.log('404');
		window.location.href = '/404';
	}

	//Adding title of the page
	if (newVal.hasOwnProperty('yoast_title')) {
		document.title = newVal.yoast_title;
	} else if(newVal.hasOwnProperty('post_title')){
		document.title = newVal.post_title;
	}

  //Adding OG title
  if (document.querySelectorAll('meta')) {
    let metas = document.querySelectorAll('meta');
    metas.forEach((meta) => {
      if (meta.property == 'og:title') {
        meta.remove();
        const tag = document.createElement("meta");
        tag.setAttribute("property", "og:title")
        tag.setAttribute("content", newVal.post_title);
        document.head.appendChild(tag);
      }
    })
  }

  //Adding OG description
  // if (document.querySelectorAll('meta')) {
  //   let metas = document.querySelectorAll('meta');
  //   metas.forEach((meta) => {
  //     if (meta.property === 'og:description') {
  //       meta.remove();
  //     }
  //   })
  //
  //   const tag = document.createElement("meta");
  //   tag.setAttribute("property", "og:description")
  //   tag.setAttribute("content", sanitizer(singleData.post_content.substr(0,340)));
  //   document.head.appendChild(tag);
  // }

	//adding meta description
	if (newVal.hasOwnProperty('yoast_meta_description')) {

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
		tag.setAttribute("content", newVal.yoast_meta_description);
		document.head.appendChild(tag);
	}

	//adding canonical link
	if (newVal.hasOwnProperty('yoast_meta_canonical')) {
		//sending yoast canonical if its present
		changeCanonical(newVal.yoast_meta_canonical);
	} else if (newVal.hasOwnProperty('canonical')) {
		//sending normal canonical if yoast cannonical not present
		changeCanonical(newVal.canonical);
	}
	function changeCanonical(canonicalValue) {
		
		if (document.querySelectorAll('link')) {
			let metas = document.querySelectorAll('link');
			metas.forEach((meta) => {
				if (meta.rel === 'canonical') {
					if (meta.href !== canonicalValue) {
						//removing existing canonical tag if loaded canonical link
						//value is different from the existing value. 
						meta.remove();
						const tag = document.createElement("link");
						tag.setAttribute("rel", "canonical");
						tag.setAttribute("href", canonicalValue);
						document.head.appendChild(tag);
					}
				}
			})
		}
		
	}
	//Canonical link ends

	//shortlink header meta
	if (document.querySelectorAll('link')) {
		let shortLinks = document.querySelectorAll('link');
		newVal.guid;
		shortLinks.forEach((shortLink) => {
			if (shortLink.rel === 'shortlink') {
				if (shortLink.href !== newVal.guid) {
					shortLink.remove();
					const tag = document.createElement("link");
					tag.setAttribute("rel", "shortlink");
					tag.setAttribute("href", newVal.guid);
					document.head.appendChild(tag);
				}
			}
		})
	}
	//shortlink ends

	//Admin mode :- admin bar edit-post button update
	if (document.querySelector('#wp-admin-bar-edit')) {
		if (document.querySelector('#wp-admin-bar-edit').querySelector('.ab-item').href !== siteUrl+ '/wp-admin/post.php?post='+newVal.ID+'&action=edit') {
			document.querySelector('#wp-admin-bar-edit').querySelector('.ab-item').href = siteUrl + '/wp-admin/post.php?post=' + newVal.ID + '&action=edit';
		}
	}
	//ends

	// console.log(newVal);
	
})

//This to Change Pinia state regarding navigation bar font control
onMounted(() => { 
	fontController.toggleFontController();
	
	// Remove existing script element if it exists
    const existingScript = document.getElementById('adsense-script');
    if (existingScript) {
      document.head.removeChild(existingScript);
    }

	// Load Google AdSense script
    const script = document.createElement('script');
	script.id = 'adsense-script';
    script.src = "https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6658261323029870";
    script.async = true;
    script.crossOrigin = "anonymous";
    document.head.appendChild(script);

    // Initialize AdSense after the script has loaded
    script.onload = () => {
      (adsbygoogle = window.adsbygoogle || []).push({});
    };
});
onUnmounted(() => {
	fontController.toggleFontController();
});


</script>