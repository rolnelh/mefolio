import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
        "./resources/**/*.js",
    ],

    theme: {
        extend: {
            fontFamily: {
                jakarta: ["Plus Jakarta Sans", ...defaultTheme.fontFamily.sans],
                // Italique d'accent des titres (fin du titre du hero) et
                // police des titres du hero, d'après la maquette fournie.
                accent: ["Playfair Display", ...defaultTheme.fontFamily.serif],
                poppins: ["Poppins", ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
