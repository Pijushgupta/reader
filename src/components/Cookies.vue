<template >
    <div class="mx-auto max-w-xl fixed bottom-5 right-0 left-0" v-if="showMsg !== false">
        <div class="overflow-hidden shadow dark:shadow-slate-800 backdrop-blur    mx-5   flex flex-col justify-center items-center text-slate-600 dark:text-slate-200 border dark:border-slate-800 rounded-lg">
        <div class="w-full flex flex-row border-b dark:border-slate-800 p-2 justify-center">
            <div class="w-1/2 flex flex-row items-center"><span v-if="language !== 'bn'">Cookie Policy</span><span v-if="language === 'bn'">কুকি(Cookie) নীতি</span> </div>
            <div class="w-1/2 flex flex-row justify-end">
                <div @click="language = 'bn'" class="cursor-pointer border dark:border-slate-800 rounded-l px-2">বাং</div>
                <div @click="language = 'en'" class="cursor-pointer border dark:border-slate-800 border-l-0 rounded-r px-2">En</div>
            </div>
        </div>
        <div class="p-2">
            <span class="mb-2 text-sm" v-if="language !== 'bn'">
                <p class="mb-2">This website uses cookies to provide you with the most relevant information. If you do not agree to the use of cookies, please click the disagree button. Which will redirect you to google.com.</p>
                <p><RouterLink :to="privacyPolicy" class="text-sky-500">Read more about our Privacy policy</RouterLink></p>
            </span>
            <span class="mb-2 text-sm" v-if="language === 'bn'">
                <p class="mb-2">এই ওয়েবসাইট আপনাকে সবচেয়ে প্রাসঙ্গিক তথ্য দেওয়ার করার জন্য কুকিজ ব্যবহার করে. যদি আপনি কুকিজ ব্যবহারে অসহমত হন, অনুগ্রহ করে অসহমত বোতাম এ ক্লিক করুন। যাহা আপনাকে google.com এ রিডাইরেক্ট করিবে।</p>
                <p><RouterLink :to="privacyPolicy" class="text-sky-500">আমাদের তথ্য গোপনীয়তা নীতি সম্পর্কে আরও পড়ুন</RouterLink></p>
            </span>

        </div>
        <div class="w-full border-t dark:border-slate-800 flex justify-between">
            <button class="w-1/2 border-r dark:border-slate-800 p-2" @click="disagree"><span v-if="language === 'bn'">অসহমত</span><span v-if="language !== 'bn'">Disagree</span></button>
            <button class="w-1/2 p-2 bg-sky-500 text-white" @click="agree"><span v-if="language === 'bn'" >সহমত</span><span v-if="language !== 'bn'">Agree</span></button>
        </div>
    </div>
    </div>
    
</template>
<script setup>
import {ref, onMounted} from 'vue';
import { RouterLink } from 'vue-router';

const language = ref('en');
const showMsg = ref(false);
const privacyPolicy = '/privacy-policy';
function disagree(){
    window.location.href = 'https://google.com';
}

function agree() { 
    try {
        localStorage.setItem('cookiePolicy', 'agree');
        showMsg.value = false;
    } catch (error) {
        console.error('Error setting localStorage:', error);
    }
}

onMounted(()=>{
    
    if(!localStorage.getItem('cookiePolicy')){
        showMsg.value = true;
    }
});

</script>