<template>
    <div class="mb-4 border-b border-gray-500">
        <div class="mb-2">
            Отгрузки:
        </div>
        <div v-for="delivery in order.deliveries"
             class="mb-2 flex mx-auto"
             :class="getColorClass(delivery)"
        >
            <div class="mr-4 my-2">
                <span>
                    {{ delivery.shipping_method.title }}
                    <strong>{{ delivery.shipping_name }}</strong>
                    сроком от <strong>{{ delivery.min_term }}</strong>
                    <template v-if="delivery.max_term > delivery.min_term">
                        до <strong>{{ delivery.max_term }}</strong>
                    </template>
                    дней
                    <template v-if="delivery.cost > 0">
                        на сумму <strong>{{ delivery.cost }}</strong>
                    </template>
                    - {{ delivery.status_title }}
                </span>
            </div>
        </div>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientOrderDeliveryIndexComponent',
    components: {
        Link,
    },
    props: {
        order: Object,
    },
    methods: {
        getColorClass(delivery) {
            if (delivery.is_delivered || delivery.is_ready) {
                return 'text-green-600';
            }
            if (delivery.is_canceled || delivery.is_invalided) {
                return 'text-red-600';
            }
            return '';
        }
    }
}
</script>

<style scoped>

</style>
