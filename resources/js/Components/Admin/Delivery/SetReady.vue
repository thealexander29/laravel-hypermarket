<template>
    <a @click.prevent="setReady"
       class="cursor-pointer inline-block py-2 px-3 bg-indigo-800 border border-indigo-900 text-center text-white"
    >Установить готовность</a>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'AdminDeliverySetReadyComponent',
    components: {
        Link,
    },
    emits: [
        'change-delivery'
    ],
    props: {
        routes: Object,
        delivery: Object,
    },
    methods: {
        setReady() {
            axios.post(route(this.routes.deliveries.setReady, this.delivery.id))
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
