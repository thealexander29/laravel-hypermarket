<template>
    <article class="w-full bg-gray-50 p-4 min-h-screen">
        <div class="w-3/4 mx-auto">
            <ClientOrderShowComponent :order="order"></ClientOrderShowComponent>
        </div>
    </article>
</template>

<script>
import ClientLayout from "@/Layouts/ClientLayout.vue";
import ClientOrderShowComponent from "@/Components/Client/Order/Show.vue";

export default {
    name: 'ClientOrderShow',
    components: {
        ClientOrderShowComponent,
    },
    layout: ClientLayout,
    props: {
        order: Object,
    }
}
</script>

<style scoped>

</style>
