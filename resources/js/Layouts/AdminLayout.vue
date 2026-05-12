<template>
    <section class="w-full p-4 border-b border-gray-100">
        <header>
            Market Admin
        </header>
    </section>
    <section class="flex">
        <aside class="w-1/4 bg-gray-900 min-h-screen">
            <nav>
                <template v-for="menu in menus">
                    <Link :href="route(menu.route)"
                          class="block p-4 text-gray-200 border-b border-gray-600"
                    >{{ menu.title }}</Link>
                </template>
            </nav>
        </aside>
        <article class="w-3/4 bg-gray-50">
            <slot/>
        </article>
    </section>
    <section>
        <footer></footer>
    </section>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'AdminLayout',
    components: {
        Link
    },
    data() {
        return {
            menus: [
                {
                    'route': 'dashboard',
                    'title': 'Рабочий стол'
                },
                {
                    'route': 'admin.product-parents.index',
                    'title': 'Группы продуктов'
                },
                {
                    'route': 'admin.products.index',
                    'title': 'Продукты'
                },
                {
                    'route': 'admin.categories.index',
                    'title': 'Категории'
                },
                {
                    'route': 'admin.parameters.index',
                    'title': 'Параметры'
                },
            ],
        }
    },
}
</script>

<style scoped>

</style>
