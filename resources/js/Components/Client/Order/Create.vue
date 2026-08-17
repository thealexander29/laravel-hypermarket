<template>
    <div class="text-right">
        <div class="mb-4">
            Итого: {{ this.$page.props.auth?.user?.carts_total_sum }}
        </div>
        <div>
            <Link method="post"
                  :href="route(routes.orders.store)"
                  class="inline-block py-2 px-3 bg-indigo-800 border border-indigo-900 text-center text-white"
            >Оформить</Link>
        </div>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientOrderCreateComponent',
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
