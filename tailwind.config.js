/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            fontFamily: {
                opensans: ["Open Sans", "sans-serif"],
                poppins: ["Poppins", "sans-serif"],
                Instrument: ["Instrument Sans", "sans-serif"],
            },
            colors: {
                transparent: "transparent",
                current: "currentColor",
                colorPeach: "#FFCE8B",
                colorWood: "#C68A48",
                colorSealBrown: "#552E10",
                colorZinnwal: "#230902",
            },
        },
    },
    plugins: [],
};
