/** @type {import('tailwindcss').Config} */
export default {
    darkMode: "class", // Wajib 'class' agar tombol toggle berfungsi
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            fontFamily: {
                // Kita prioritaskan Plus Jakarta Sans agar terlihat modern seperti startup
                sans: ['"Plus Jakarta Sans"', '"Inter"', "sans-serif"],
                // Font mono untuk Jam Digital & Terminal
                mono: ['"JetBrains Mono"', '"Fira Code"', "monospace"],
            },
            // Menambahkan Animasi Custom agar bisa pakai class 'animate-blob', 'animate-float', dll
            animation: {
                blob: "blob 7s infinite",
                float: "float 6s ease-in-out infinite",
                "fade-in-up": "fadeInUp 0.8s ease-out forwards",
                "spin-slow": "spin 15s linear infinite",
                "bounce-slow": "bounce 3s infinite",
            },
            // Definisi Gerakan Animasi (Keyframes)
            keyframes: {
                blob: {
                    "0%": { transform: "translate(0px, 0px) scale(1)" },
                    "33%": { transform: "translate(30px, -50px) scale(1.1)" },
                    "66%": { transform: "translate(-20px, 20px) scale(0.9)" },
                    "100%": { transform: "translate(0px, 0px) scale(1)" },
                },
                float: {
                    "0%, 100%": { transform: "translateY(0)" },
                    "50%": { transform: "translateY(-20px)" },
                },
                fadeInUp: {
                    "0%": { opacity: "0", transform: "translateY(20px)" },
                    "100%": { opacity: "1", transform: "translateY(0)" },
                },
            },
        },
    },
    plugins: [require("@tailwindcss/typography")],
};
