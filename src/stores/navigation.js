import { defineStore } from "pinia";

export const menuStatus = defineStore("menuchange", {
	state: () => ({ menuOpen: false, fontController: false, searchModal: false }),
	getters: {},
	actions: {
		toggleMenu() {
			this.menuOpen = !this.menuOpen;
		},
		toggleFontController() {
			this.fontController = !this.fontController;
		},
		toogleSearchModal() {
			this.searchModal = !this.searchModal;
		},
	},
});
