<template>
    <div class="bg-white border-gray-200 border p-4">
        <span>Добавьте товары в корзину, перейдите в </span>
        <Link :href="route(routes.categories.index)"
              class="text-indigo-600"
        >каталог</Link>
        <span>.</span>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientCartEmptyComponent',
    components: {
        Link,
    },
    data() {
        return {
            routes: {
                categories: {
                    index: 'client.categories.index',
                },
            },
        }
    }
}
</script>

<style scoped>

</style>
