<template>
    <Link :href="route(routeName, entity.id)"
          class="mr-2"
    >
        <svg xmlns="http://www.w3.org/2000/svg"
             fill="none"
             viewBox="0 0 24 24"
             stroke-width="1.5"
             stroke="currentColor"
             class="text-emerald-600 size-4 cursor-pointer"
        >
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125"
            />
        </svg>
    </Link>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ButtonIndexEditComponent',
    components: {
        Link
    },
    props: {
        routeName: String,
        entity: Object,
    },
}
</script>

<style scoped>

</style>
