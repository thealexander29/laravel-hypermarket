<template>
    <a @click.prevent="send"
       class="cursor-pointer inline-block py-2 px-3 bg-indigo-800 border border-indigo-900 text-center text-white"
    >Отправить</a>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'AdminDeliverySendComponent',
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
        send() {
            axios.post(route(this.routes.deliveries.send, this.delivery.id))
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
