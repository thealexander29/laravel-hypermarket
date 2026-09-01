<template>
    <article class="w-3/4 mx-auto flex justify-between bg-gray-50 p-4 min-h-screen">
        <ClientProfileEditComponent :user="user"
                                    :mustVerifyEmail="mustVerifyEmail"
                                    :status="status"
        ></ClientProfileEditComponent>
    </article>
</template>

<script>
import ClientLayout from "@/Layouts/ClientLayout.vue";
import ClientProfileEditComponent from "@/Components/Client/Profile/Edit.vue";

export default {
    name: 'ClientProfileEdit',
    components: {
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
