<template>
    <a @click.prevent="updateDelivery"
       class="cursor-pointer inline-block py-2 px-3 bg-indigo-800 border border-indigo-900 text-center text-white"
    >Отправить</a>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'AdminDeliveryUpdateComponent',
    components: {
        Link,
    },
    emits: [
        'change-delivery'
    ],
    props: {
        routes: Object,
        order: Object,
        delivery: Object,
    },
    methods: {
        updateDelivery() {
            axios.post(route(this.routes.delivery.update, [this.order.id, this.delivery.id]))
            .then(result => {
                console.log(result);
                this.$emit('change-deliveries', result.data.data.deliveries);
            })
            .catch(error => {
                console.log(error.response);
            });
        }
    }
}
</script>

<style scoped>

</style>
