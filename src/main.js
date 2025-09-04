//vue
import { createApp } from "vue";
//state manager for vue
import { createPinia } from "pinia";
//google analytics
import VueGtag from "vue-gtag";
//main app file
import App from "./App";
//client side router
import Router from "../router/index.js";
//main css, will get compiled to dist
import "./app.css";
//init Pinia: state management
const pinia = createPinia();
//creating app instance
const app = createApp(App);
//adding pinia
app.use(pinia);
//adding router
app.use(Router);

app.use(VueGtag, {
    config: { id: "G-QZCYRKMMP0" }
  },Router);
//finally mounting the app DOM
app.mount("#app");
