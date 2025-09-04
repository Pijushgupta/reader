<template>
    <Search />
    <nav
        class="relative px-5 flex w-full border-b dark:border-b-slate-800 sticky top-0 backdrop-blur bg-white/70 dark:bg-slate-900/75 z-20"
    >
        <div
            class="container max-w-screen-xl mx-auto flex items-center justify-between py-4"
        >
            <!-- Left hand side controls -->
            <div class="font-semibold text-slate-600 dark:text-slate-200">
                <RouterLink to="/"
                    ><h2 class="inline text-2xl">গল্পসল্প</h2></RouterLink
                >
            </div>

            <!-- Right hand side controls -->
            <div class="flex flex-row justify-end items-center text-sm">
                <div
                    class="relative mr-4"
                    @click="changeMenu.toogleSearchModal"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.5"
                        stroke="currentColor"
                        class="w-6 h-6 stroke-sky-500 cursor-pointer"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"
                        />
                    </svg>
                </div>
                <div
                    v-if="changeMenu.fontController != false"
                    class="relative mr-4"
                >
                    <span
                        class="hover:cursor-pointer text-xl text-sky-500"
                        @click="fontMenu = !fontMenu"
                        >অ</span
                    >
                    <div
                        class="backdrop-blur rounded-lg border dark:border-slate-700 py-2 dark:bg-slate-800/75 dark:text-slate-200 bg-white/70 shadow-md font-semibold text-sm text-slate-600 right-3 top-12 flex flex-row justify-between items-center px-4"
                        v-bind:class="fontMenu == 1 ? 'absolute' : 'hidden'"
                    >
                        <span class="text-xs mr-2">অ</span>
                        <input
                            type="range"
                            min="1.0"
                            max="2.0"
                            step="0.01"
                            v-model="fontsize"
                            @click="fontMenu = !fontMenu"
                            class="cursor-pointer"
                        />
                        <span class="text-xl ml-2">অ</span>
                    </div>
                </div>
                <div class="relative mr-4 md:m-0">
                    <span class="hover:cursor-pointer">
                        <template v-if="mode == 'white'">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                                class="w-5 h-5 stroke-2 stroke-sky-500"
                                @click="(mode = 'dark'), $emit('mode', 'dark')"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"
                                />
                            </svg>
                        </template>
                        <template v-if="mode == 'dark'">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                                class="w-5 h-5 stroke-2 stroke-sky-500"
                                @click="
                                    (mode = 'white'), $emit('mode', 'white')
                                "
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"
                                />
                            </svg>
                        </template>
                    </span>
                </div>
                <div class="md:hidden" @click="changeMenu.toggleMenu">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.5"
                        stroke="currentColor"
                        class="w-6 h-6 stroke-sky-500 cursor-pointer"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M3.75 6.75h16.5M3.75 12h16.5M12 17.25h8.25"
                        />
                    </svg>
                </div>
            </div>
        </div>
    </nav>
</template>
<script setup>
import { ref, watch, onMounted } from "vue";
import { menuStatus } from "../stores/navigation";
import Search from "./Search.vue";
//import DisableDevtool from "disable-devtool";

const changeMenu = menuStatus();
// console.log(changeMenu);
const mode = ref(localStorage.getItem("mode"));
const fontMenu = ref(0);
const fontsize = ref(0);
if (localStorage.getItem("fontsize") !== null) {
    fontsize.value = localStorage.getItem("fontsize");
} else {
    fontsize.value = 1.25;
}
watch(fontsize, (newVal, oldval) => {
    changeFontSize();
});
function changeFontSize() {
    if (document.querySelectorAll("style")) {
        let styles = document.querySelectorAll("style");
        styles.forEach((style) => {
            if (style.id === "prosecontrol") {
                style.remove();
            }
        });
    }
    let style = document.createElement("style");
    style.setAttribute("id", "prosecontrol");
    style.setAttribute("type", "text/css");
    let css = document.createTextNode(
        ".prose{font-size:" + fontsize.value + "rem;}",
    );
    style.appendChild(css);
    document.head.appendChild(style);
    localStorage.setItem("fontsize", fontsize.value);
}
changeFontSize();
onMounted(() => {
    // DisableDevtool({
    //     disableCopy: false,
    //     disableCut: true,
    // });
});
</script>
