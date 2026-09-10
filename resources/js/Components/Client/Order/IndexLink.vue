<template>
    <div class="mb-4">
        <Link :href="route(routes.orders.index)"
        >Перейти в список заказов</Link>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientOrderIndexLinkComponent',
    components: {
        Link
    },
    data() {
        return {
            routes: {
                orders: {
                    index: 'client.orders.index',
                },
            },
        }
    }
}
</script>

<style scoped>

</style>
