<template>
    <article class="w-3/4 mx-auto bg-gray-50 p-4 min-h-screen">
        <ClientProfileEditComponent :user="user"
                                    :mustVerifyEmail="mustVerifyEmail"
                                    :status="status"
        ></ClientProfileEditComponent>
        <AuthLogoutComponent></AuthLogoutComponent>
        <ClientProfileDestroyComponent></ClientProfileDestroyComponent>
    </article>
</template>

<script>
import ClientLayout from "@/Layouts/ClientLayout.vue";
import AuthLogoutComponent from "@/Components/Auth/Logout.vue";
import ClientProfileDestroyComponent from "@/Components/Client/Profile/Destroy.vue";
import ClientProfileEditComponent from "@/Components/Client/Profile/Edit.vue";

export default {
    name: 'ProfileEdit',
    components: {
        AuthLogoutComponent,
        ClientProfileDestroyComponent,
        ClientProfileEditComponent,
    },
    layout: ClientLayout,
    props: {
        user: Object,
        mustVerifyEmail: Boolean,
        status: String,
    }
}
</script>

<style scoped>

</style>
