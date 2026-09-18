<template>
    <Link :href="route(routes.orders.index)"
          class="inline-block py-2 px-3 bg-gray-500 border border-gray-900 text-center text-white"
    >Вернуться к списку заказов</Link>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientOrderButtonBackComponent',
    components: {
        Link,
    },
    props: {
        routes: Object,
    }
}
</script>

<style scoped>

</style>
