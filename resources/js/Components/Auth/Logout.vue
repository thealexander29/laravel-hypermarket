<template>
    <div class="mb-4">
        <Link :href="route(routes.auth.logout)"
              method="post"
              class="inline-block py-2 px-3 bg-indigo-800 border border-indigo-900 text-center text-white"
        >Выйти</Link>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'AuthLogoutComponent',
    components: {
        Link
    },
    data() {
        return {
            routes: {
                auth: {
                    logout: 'logout',
                },
            },
        }
    }
}
</script>

<style scoped>

</style>
