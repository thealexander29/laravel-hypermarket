<template>
    <div class="mb-4">
        <h2 class="text-lg">Заказ успешно создан!</h2>
    </div>
    <ClientOrderShowComponent :order="order"></ClientOrderShowComponent>
</template>

<script>
import ClientOrderShowComponent from "@/Components/Client/Order/Show.vue";

export default {
    name: 'ClientOrderCreateSuccessComponent',
    components: {
        ClientOrderShowComponent,
    },
    props: {
        order: Object,
    }
}
</script>

<style scoped>

</style>
