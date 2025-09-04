/** @type {import('tailwindcss').Config} */
module.exports = {
	darkMode: "class",
	content: ["./src/**/*.js", "./src/**/*.vue"],
	theme: {
		extend: {
			typography: {
				DEFAULT: {
					css: {},
				},
			},
		},
	},
	plugins: [require("@tailwindcss/typography")],
};
