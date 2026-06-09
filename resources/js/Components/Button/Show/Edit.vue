<template>
    <div class="mb-4 mr-4">
        <Link class="inline-block py-2 px-3 bg-emerald-600 border border-emerald-700 text-white"
              :href="route(routeName, entity.id)"
        >Редактировать</Link>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ButtonShowEditComponent',
    components: {
        Link
    },
    props: {
        routeName: String,
        entity: Object,
    }
}
</script>

<style scoped>

</style>
