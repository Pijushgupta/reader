import { createRouter, createWebHistory } from "vue-router";
import Home from "../src/components/Home.vue";
import Single from "../src/components/Single.vue";
import Pagenotfound from "../src/components/Pagenotfound.vue";

const router = createRouter({
	history: createWebHistory(),
	routes: [
		{
			path: "/",
			name: "home",
			component: Home,
		},
		{
			path: "/:pageslug",
			name: "Single",
			component: Single,
			props: true,
		},
		{
			path: "/404",
			name: "404",
			component: Pagenotfound,
			props: true,
		},
	],
});
export default router;
