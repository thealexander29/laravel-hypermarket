<template>
    <div class="p-4">
        <div class="mb-4">Отгрузки</div>
        <div v-for="delivery in deliveries" class="flex items-center mb-2">
            <div class="mr-2"
                 :class="getColorClass(delivery)"
                 :data-delivery-id="delivery.id"
            >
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
export default {
    name: 'AdminDeliveryIndexComponent',
    props: {
        deliveries: Array,
    },
    methods: {
        getColorClass(delivery) {
            if (delivery.is_delivered) {
                return 'text-green-600';
            }
            if (delivery.is_canceled) {
                return 'text-red-600';
            }
            return '';
        }
    }
}
</script>

<style scoped>

</style>
