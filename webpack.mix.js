let mix = require("laravel-mix");
//required for font caching and font destination
mix.setResourceRoot("../dist");
//ends
mix.js("src/main.js", "dist").vue();
mix.postCss("src/app.css", "dist", [require("tailwindcss")]);
