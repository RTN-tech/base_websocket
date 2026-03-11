<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import {Link, useForm} from '@inertiajs/vue3';
import {onMounted, ref} from 'vue';
import AOS from 'aos';
import FormItem from "@/Components/FormItem.vue";
import ButtonGradient from "@/Components/Buttons/ButtonGradient.vue";

onMounted(() => {
    AOS.init({
        duration: 800,
        offset: 50,
        once: true,
        easing: 'ease-in-out'
    });
});

const nameFocused = ref(false);
const pseudoFocused = ref(false);
const emailFocused = ref(false);
const passwordFocused = ref(false);
const passwordConfirmationFocused = ref(false);

const form = useForm({
    nom: '',
    pseudo: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout title="Inscription">
        <!-- Form container -->
        <div class="w-full max-w-md mx-auto" data-aos="fade-up">
            <div class="flex flex-col items-start" data-aos="fade-up" data-aos-delay="100">
                <!-- Logo -->
                <div class="text-left mb-8" data-aos="zoom-in" data-aos-delay="150">
                    <img class="h-24 mx-auto" src="/img/Logo_mps.png" alt="logo">
                </div>

                <!-- Title -->
                <h1 class="text-3xl font-medium text-center text-gray-800 mb-2" data-aos="fade-up" data-aos-delay="200">Créer un compte</h1>
                <p class="text-center text-gray-500 text-sm mb-8" data-aos="fade-up" data-aos-delay="250">Inscrivez-vous pour accéder à votre espace collaboratif</p>
            </div>

            <a-form layout="vertical" class="space-y-4" @submit.prevent="submit" data-aos="fade-up" data-aos-delay="300">

                <!-- Name field -->
                <form-item has-feedback :help="form.errors.nom" class="form-input-parent">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom Complet</label>
                    <a-input 
                        placeholder="Votre nom" 
                        v-model:value="form.nom"
                        size="large"
                        @focus="nameFocused = true"
                        @blur="nameFocused = false"
                        class="!rounded-lg !border-gray-300 !border !bg-white transition-all duration-300 hover:!border-primary/40 focus:!border-primary !shadow-sm hover:!shadow-md focus:!shadow-lg focus:!shadow-primary/20"
                    >
                        <template #prefix>
                            <font-awesome-icon 
                                icon="user" 
                                :class="['me-2 transition-colors duration-300', nameFocused ? 'text-primary' : 'text-gray-300']"
                            />
                        </template>
                    </a-input>
                </form-item>

                <!-- Pseudo field -->
                <form-item has-feedback :help="form.errors.pseudo" class="form-input-parent">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pseudo</label>
                    <a-input 
                        placeholder="Votre pseudo" 
                        v-model:value="form.pseudo"
                        size="large"
                        @focus="pseudoFocused = true"
                        @blur="pseudoFocused = false"
                        class="!rounded-lg !border-gray-300 !border !bg-white transition-all duration-300 hover:!border-primary/40 focus:!border-primary !shadow-sm hover:!shadow-md focus:!shadow-lg focus:!shadow-primary/20"
                    >
                        <template #prefix>
                            <font-awesome-icon 
                                icon="at" 
                                :class="['me-2 transition-colors duration-300', pseudoFocused ? 'text-primary' : 'text-gray-300']"
                            />
                        </template>
                    </a-input>
                </form-item>

                <!-- Email field -->
                <form-item has-feedback :help="form.errors.email" class="form-input-parent">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Adresse Email</label>
                    <a-input 
                        placeholder="exemple@gmail.com" 
                        v-model:value="form.email"
                        size="large"
                        @focus="emailFocused = true"
                        @blur="emailFocused = false"
                        class="!rounded-lg !border-gray-300 !border !bg-white transition-all duration-300 hover:!border-primary/40 focus:!border-primary !shadow-sm hover:!shadow-md focus:!shadow-lg focus:!shadow-primary/20"
                    >
                        <template #prefix>
                            <font-awesome-icon 
                                icon="envelope" 
                                :class="['me-2 transition-colors duration-300', emailFocused ? 'text-primary' : 'text-gray-300']"
                            />
                        </template>
                    </a-input>
                </form-item>

                <!-- Password field -->
                <form-item has-feedback :help="form.errors.password" class="form-input-parent">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Mot de passe</label>
                    <a-input-password 
                        name="password" 
                        placeholder="Créer un mot de passe"
                        v-model:value="form.password" 
                        size="large"
                        @focus="passwordFocused = true"
                        @blur="passwordFocused = false"
                        class="!rounded-lg !border-gray-300 !border !bg-white transition-all duration-300 hover:!border-primary/40 focus:!border-primary !shadow-sm hover:!shadow-md focus:!shadow-lg focus:!shadow-primary/20"
                    >
                        <template #prefix>
                            <font-awesome-icon 
                                icon="lock" 
                                :class="['me-2 transition-colors duration-300', passwordFocused ? 'text-primary' : 'text-gray-300']"
                            />
                        </template>
                    </a-input-password>
                </form-item>

                <!-- Password Confirmation field -->
                <form-item has-feedback :help="form.errors.password_confirmation" class="form-input-parent">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Confirmer le mot de passe</label>
                    <a-input-password 
                        name="password_confirmation" 
                        placeholder="Confirmez votre mot de passe"
                        v-model:value="form.password_confirmation" 
                        size="large"
                        @focus="passwordConfirmationFocused = true"
                        @blur="passwordConfirmationFocused = false"
                        class="!rounded-lg !border-gray-300 !border !bg-white transition-all duration-300 hover:!border-primary/40 focus:!border-primary !shadow-sm hover:!shadow-md focus:!shadow-lg focus:!shadow-primary/20"
                    >
                        <template #prefix>
                            <font-awesome-icon 
                                icon="lock" 
                                :class="['me-2 transition-colors duration-300', passwordConfirmationFocused ? 'text-primary' : 'text-gray-300']"
                            />
                        </template>
                    </a-input-password>
                </form-item>

                <!-- Submit button -->
                <button-gradient
                    html-type="submit"
                    :disabled="form.processing"
                    :loading="form.processing"
                    class="!mt-8 w-full"
                >
                    S'inscrire
                </button-gradient>
            </a-form>

            <!-- Divider -->
            <div class="flex items-center gap-4 my-6" data-aos="fade-up" data-aos-delay="350">
                <div class="flex-1 border-t border-gray-300"></div>
                <span class="text-sm text-gray-500">Ou</span>
                <div class="flex-1 border-t border-gray-300"></div>
            </div>

            <!-- Social login buttons -->
            <div class="flex gap-3 mb-8" data-aos="fade-up" data-aos-delay="400">
                <button class="flex-1 flex items-center justify-center gap-2 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50 transition font-medium text-gray-700">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                    </svg>
                    <span>Google</span>
                </button>
                <button class="flex-1 flex items-center justify-center gap-2 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50 transition font-medium text-gray-700">
                    <font-awesome-icon :icon="['fab', 'facebook-f']" class="w-5 h-5" style="color: #1877F2"/>
                    <span>Facebook</span>
                </button>
            </div>

            <!-- Sign in link -->
            <p class="text-center text-sm text-gray-600" data-aos="fade-up" data-aos-delay="450">
                Vous avez déjà un compte ? <Link :href="route('login')" class="text-primary hover:text-green-600 font-semibold">Connectez-vous.</Link>
            </p>
        </div>

    </GuestLayout>
</template>

<style scoped>
.checkbox-primary :deep(.ant-checkbox-inner) {
    @apply transition-all duration-300;
}

.checkbox-primary :deep(.ant-checkbox-checked .ant-checkbox-inner) {
    @apply !border-primary !bg-primary;
}

.checkbox-primary :deep(.ant-checkbox:hover .ant-checkbox-inner) {
    @apply !border-primary shadow-[0_0_0_2px_rgba(52,168,83,0.2)];
}

.checkbox-primary :deep(.ant-checkbox-checked:hover .ant-checkbox-inner) {
    @apply !bg-primary !border-primary shadow-[0_0_0_2px_rgba(52,168,83,0.3)];
}

.checkbox-primary :deep(.ant-checkbox-wrapper:hover) {
    @apply !text-primary;
}
</style>
