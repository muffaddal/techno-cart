<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    order: Object,
});
</script>

<template>
    <Head title="Order Successful" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Order Confirmation</h2>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <!-- Success Message -->
                        <div class="text-center mb-8">
                            <div class="mx-auto w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-4">
                                <svg
                                    class="w-10 h-10 text-green-600"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M5 13l4 4L19 7"
                                    />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">
                                Order Placed Successfully!
                            </h3>
                            <p class="text-gray-600">
                                Thank you for your order. Your order number is
                                <span class="font-semibold">#{{ order.id }}</span>
                            </p>
                        </div>

                        <!-- Order Details -->
                        <div class="border-t border-b py-6 mb-6">
                            <h4 class="font-semibold text-lg mb-4">Order Details</h4>
                            <div class="space-y-3">
                                <div
                                    v-for="item in order.order_items"
                                    :key="item.id"
                                    class="flex justify-between items-center"
                                >
                                    <div class="flex-1">
                                        <p class="font-medium">{{ item.product_name }}</p>
                                        <p class="text-sm text-gray-600">
                                            Quantity: {{ item.quantity }} × ${{ item.price_at_purchase }}
                                        </p>
                                    </div>
                                    <p class="font-semibold">
                                        ${{ (item.quantity * item.price_at_purchase).toFixed(2) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Order Summary -->
                        <div class="mb-6">
                            <div class="flex justify-between items-center text-lg font-bold">
                                <span>Total Amount:</span>
                                <span class="text-2xl">${{ order.total_amount }}</span>
                            </div>
                            <p class="text-sm text-gray-600 mt-2">
                                Order Date: {{ new Date(order.created_at).toLocaleDateString() }}
                            </p>
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-4">
                            <a
                                :href="route('products.index')"
                                class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-6 rounded text-center transition-colors"
                            >
                                Continue Shopping
                            </a>
                            <a
                                :href="route('dashboard')"
                                class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-3 px-6 rounded text-center transition-colors"
                            >
                                Go to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
