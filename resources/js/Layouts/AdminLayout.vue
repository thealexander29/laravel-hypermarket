<template>
    <section class="w-full p-4 border-b border-gray-100">
        <header>
            <div>
                <h1>
                    <Link :href="route(routes.admin.dashboard)">Панель управления</Link>
                </h1>
            </div>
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
        <article class="w-3/4 bg-gray-50 p-4">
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
            routes: {
                admin: {
                    dashboard: 'admin.dashboard',
                },
            },
            menus: [
                {
                    route: 'admin.orders.index',
                    title: 'Заказы'
                },
                {
                    route: 'admin.product-groups.index',
                    title: 'Группы продуктов'
                },
                {
                    route: 'admin.products.index',
                    title: 'Продукты'
                },
                {
                    route: 'admin.categories.index',
                    title: 'Категории'
                },
                {
                    route: 'admin.parameters.index',
                    title: 'Параметры'
                },
                {
                    route: 'admin.warehouses.index',
                    title: 'Склады'
                },
                {
                    route: 'admin.users.index',
                    title: 'Пользователи'
                },
            ],
        }
    },
}
</script>

<style scoped>

</style>
