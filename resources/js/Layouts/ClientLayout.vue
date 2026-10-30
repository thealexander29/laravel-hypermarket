<template>
    <section class="w-full p-4 border-b border-gray-100">
        <header class="w-3/4 mx-auto flex justify-between">
            <div>
                <h1>
                    <Link :href="route(routes.dashboard)">Гипермаркет</Link>
                </h1>
            </div>
            <div v-if="this.$page.props.auth?.user">
                <ClientRegionSearchComponent :user="this.$page.props.auth.user"></ClientRegionSearchComponent>
            </div>
            <div class="flex justify-between">
                <div class="mr-8">
                    <template v-if="this.$page.props.auth?.user">
                        <Link :href="route(routes.profile.edit)" class="flex">
                            {{ this.$page.props.auth.user.name }}
                        </Link>
                    </template>
                    <template v-else>
                        <Link :href="route(routes.login)" class="flex">
                            Войти
                        </Link>
                    </template>
                </div>
                <div>
                    <Link :href="route(routes.cart.index)" class="flex">
                        <span class="mr-2">{{ this.$page.props.auth?.user?.carts_total_sum }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                    </Link>
                </div>
            </div>
        </header>
    </section>
    <section class="flex">
        <slot/>
    </section>
    <section>
        <footer></footer>
    </section>
</template>

<script>
import ClientRegionSearchComponent from "@/Components/Client/Region/Search.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientLayout',
    components: {
        ClientRegionSearchComponent,
        Link
    },
    data() {
        return {
            routes: {
                dashboard: 'dashboard',
                login: 'login',
                profile: {
                    edit: 'profile.edit',
                },
                cart: {
                    index: 'client.carts.index',
                },
            },
        }
    }
}
</script>

<style scoped>

</style>
