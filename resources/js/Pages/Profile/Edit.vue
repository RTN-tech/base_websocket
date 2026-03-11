<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import SendVerificationMail from './Partials/SendVerificationMail.vue';
import Container from '@/Components/Container.vue';
import Alert from '@/Components/Alert.vue';

defineProps({
    mustVerifyEmail: Boolean,
    status: String,
});

</script>

<template>

    <AuthenticatedLayout title="Profile" selected-menu="mon_compte">

        <!--        <container>-->
        <!--            <template #extraTop>-->
        <!--                <send-verification-mail v-if="mustVerifyEmail && $page.props.auth.user?.email_verified_at === null" />-->
        <!--            </template>-->

        <!--&lt;!&ndash;            <template #extraBottom>&ndash;&gt;-->
        <!--&lt;!&ndash;                <DeleteUserForm />&ndash;&gt;-->
        <!--&lt;!&ndash;            </template>&ndash;&gt;-->

        <!--&lt;!&ndash;            <alert class="mb-16" v-if="$page.props.message" v-bind="$page.props.message" />&ndash;&gt;-->
        <!--            <br>-->
        <!--            <br>-->
        <!--            <br>-->
        <!--            <UpdateProfileInformationForm />-->
        <!--            <UpdatePasswordForm />-->
        <!--        </container>-->

<!--        <div class="pt-64 w-full flex flex-col  max-w-3xl md:flex-row gap-4 justify-center">-->
<!--            <div class="flex flex-col gap-4 ">-->
<!--                <UpdateProfileInformationForm/>-->
<!--            </div>-->
<!--            <div class="flex flex-col gap-4">-->
<!--                <UpdatePasswordForm/>-->
<!--            </div>-->
<!--        </div>-->

        <div class="pt-20 flex flex-col md:flex-row gap-4 justify-center">
            <div class="w-full flex flex-col gap-4 max-w-3xl">
                <div class="flex flex-col gap-4 ">
                    <UpdateProfileInformationForm/>
                </div>
                <div class="flex flex-col gap-4">
                    <UpdatePasswordForm/>
                </div>
            </div>
        </div>

    </AuthenticatedLayout>
</template>
