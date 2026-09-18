<template>
    <div class="w-3/4 mx-auto">
        <template v-if="orders.length > 0">
            <div class="mb-4">
                <table class="border-collapse border border-gray-200 table-auto w-full text-sm">
                    <thead class="bg-gray-100 dark:bg-slate-800">
                        <tr>
                            <template v-for="column in columns">
                                <th :class="defaultColumnTitleClass">{{ column.title }}</th>
                            </template>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-slate-800">
                        <tr v-for="order in orders">
                            <template v-for="column in columns">
                                <td :class="defaultColumnClass">
                                    <template v-if="column.is_link">
                                        <Link :href="route(routes.orders.show, order.id)">
                                            {{ order[column.key] }}
                                        </Link>
                                    </template>
                                    <template v-else>
                                        {{ order[column.key] }}
                                    </template>
                                </td>
                            </template>
                        </tr>
                    </tbody>
                </table>
            </div>
        </template>
        <template v-else>
            <div class="bg-white border-gray-200 border p-4">
                <span>У Вас пока нет заказов, перейдите в </span>
                <Link :href="route(routes.categories.index)"
                      class="text-indigo-600"
                >каталог</Link>
                <span>.</span>
            </div>
        </template>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientOrderIndexComponent',
    components: {
        Link,
    },
    props: {
        orders: Array,
    },
    data() {
        return {
            routes: {
                categories: {
                    index: 'client.categories.index',
                },
                orders: {
                    show: 'client.orders.show',
                },
            },
            defaultColumnTitleClass: 'border-b dark:border-slate-600 font-medium p-4 pb-3'
                + ' text-slate-400 dark:text-slate-200 text-center',
            defaultColumnClass: 'border-b border-slate-100 dark:border-slate-700 p-4'
                + ' text-slate-500 dark:text-slate-400 text-center ',
            columns: [
                {
                    key: 'id',
                    title: 'ID',
                    type: 'text',
                    is_link: true,
                },
                {
                    key: 'date_added',
                    title: 'Дата создания',
                    type: 'text',
                },
                {
                    key: 'status_title',
                    title: 'Статус заказа',
                    type: 'text',
                },
                {
                    key: 'total_sum',
                    title: 'Стоимость заказа',
                    type: 'text',
                },
                {
                    key: 'paid_amount',
                    title: 'Оплачено',
                    type: 'text',
                },
                {
                    key: 'need_to_pay_amount',
                    title: 'К оплате',
                    type: 'text',
                },
            ],
        }
    },
}
</script>

<style scoped>

</style>
