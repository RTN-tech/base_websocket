<script setup>
import {Head} from '@inertiajs/vue3';
import {onMounted} from 'vue';
import AOS from 'aos';
import 'aos/dist/aos.css';

import "swiper/css";
import "swiper/css/pagination";
import ButtonCircle from "@/Components/Buttons/ButtonCircle.vue";

onMounted(() => {
    AOS.init({
        duration: 1000,
        offset: 100,
        once: true,
        easing: 'ease-in-out'
    });
    // Refresh AOS pour détecter les éléments dynamiques
    setTimeout(() => AOS.refresh(), 100);
});


const socialLinks = [
    { icon: ['fab', 'facebook-f'], title: 'Facebook', href: '#' },
    { icon: ['fab', 'whatsapp'], title: 'Whatsapp', href: '#' },
    { icon: ['fab', 'twitter'], title: 'Twitter', href: '#' },
    { icon: ['fab', 'google'], title: 'Google', href: '#' }
];

defineProps({
    title: {
        type: String,
        default: 'Mon Litchis - by DNA Webhosting'
    },
    singin: {
        type: Boolean,
        default: false
    },
    login: {
        type: Boolean,
        default: false
    },
    logout: {
        type: Boolean,
        default: false
    }
})

</script>

<template>
    <Head :title="title"/>
    <div class="flex flex-col lg:flex-row min-h-screen relative">
        <!-- Left side with curved shape - Hidden on mobile -->
        <div class="hidden lg:flex md:w-1/2 lg:w-7/12 relative overflow-hidden p-0 m-0 md:h-64 lg:h-screen items-end justify-center">
            <!-- <div class="absolute inset-0 w-full h-full bg-cover bg-center" style="background-image: url('/img/bg_login.jpg');"></div> -->

            <!-- Curved divider with SVG - Fixed responsive -->
            <svg class="absolute inset-0 w-full h-full" viewBox="0 0 1143 1080" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
                <path d="M768.876 241.59C1018.5 300 1101.63 78.7434 1143.63 -0.0899658L1143 1080.09H-0.624268L-0.625732 631C80.0409 629.333 287.5 631 326.5 476C359.412 345.195 525.411 184.621 768.876 241.59Z" fill="#34A853" style="mix-blend-mode:multiply"/>
            </svg>

            <!-- Content visible on desktop only -->
            <div class="relative z-10 text-white text-left p-4 md:p-6 lg:p-8 max-w-3xl hidden md:block">
                <h2 class="text-3xl md:text-5xl lg:text-6xl font-normal mb-4 md:mb-6 text-white font-['Poppins']" data-aos="fade-up" data-aos-delay="100">Vous avez déjà un compte ?<br>Connectez-vous.</h2>
                <p class="text-sm md:text-lg lg:text-xl mb-6 md:mb-8 leading-relaxed" data-aos="fade-up" data-aos-delay="200">
                    Accédez rapidement à toutes vos applications et fonctionnalités pour une gestion efficace de vos projets,
                </p>

                <!-- Social icons -->
                <div class="flex gap-4 mb-8">
                    <div
                        v-for="(social, index) in socialLinks"
                        :key="social.title"
                        :data-aos="`fade-up`"
                        :data-aos-delay="`${300 + index * 50}`"
                        class="transition-all duration-300"
                    >
                        <button-circle
                            :icon="social.icon"
                            :title="social.title"
                            :href="social.href"
                        />
                    </div>
                </div>
            </div>
        </div>

        <!-- Right side - Login form -->
        <div class="w-full lg:w-1/2 lg:w-5/12 min-h-screen bg-white p-4 lg:p-8 flex flex-col justify-center relative bg-cover bg-center" style="background-image: url('/img/bg_login.jpg'); background-attachment: fixed;">
            <!-- Overlay semi-transparent pour améliorer la lisibilité du texte - Hidden on mobile -->
            <div class="hidden lg:block absolute inset-0 bg-white"></div>

            <div class="relative z-10 lg:bg-transparent bg-white rounded-2xl lg:rounded-none p-6 lg:p-0">
                <slot/>

                <!-- Social icons for mobile/tablet -->
                <div class="lg:hidden mt-6">
                    <p class="text-center text-gray-600 mb-4 text-sm">Ou connectez-vous via</p>
                    <div class="flex gap-4 justify-center">
                        <div
                            v-for="(social, index) in socialLinks"
                            :key="social.title"
                            class="transition-all duration-300"
                        >
                            <button-circle
                                :icon="social.icon"
                                :title="social.title"
                                :href="social.href"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style>

</style>
