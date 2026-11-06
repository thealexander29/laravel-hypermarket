<template>
    <Link :href="route(routes.carts.index)"
          class="mb-4 inline-block py-2 px-3 bg-gray-500 border border-gray-900 text-center text-white"
    >Вернуться к корзине</Link>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientOrderCreateBackComponent',
    components: {
        Link,
    },
    data() {
        return {
            routes: {
                carts: {
                    index: 'client.carts.index',
                },
            },
        }
    }
}
</script>

<style scoped>

</style>
