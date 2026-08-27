<template>
    <article class="w-3/4 mx-auto flex justify-between bg-gray-50 p-4 min-h-screen">
        <div>
            <h1  class="text-lg">Добро пожаловать в Гипермаркет!</h1>
            <p>Это демонстрационный сайт интернет-магазина на Laravel.</p>
            <p>Перейти в <Link :href="route(routes.categories.index)">каталог</Link>.</p>
        </div>
    </article>
</template>

<script>
import ClientLayout from "@/Layouts/ClientLayout.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientHomeIndex',
    components: {
        Link,
    },
    layout: ClientLayout,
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
