<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    cartItems: Array,
    total: String,
});

const updateQuantity = (cartItemId, newQuantity) => {
    if (newQuantity < 1) return;

    const form = useForm({
        quantity: newQuantity,
    });

    form.patch(route('cart.update', cartItemId), {
        preserveScroll: true,
    });
};

const removeItem = (cartItemId) => {
    if (confirm('Are you sure you want to remove this item from your cart?')) {
        router.delete(route('cart.destroy', cartItemId), {
            preserveScroll: true,
        });
    }
};

const checkout = () => {
    if (confirm('Proceed to checkout?')) {
        router.post(route('checkout.store'));
    }
};
</script>

<template>
    <Head title="Shopping Cart" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Shopping Cart</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div v-if="cartItems.length > 0">
                            <!-- Cart Items -->
                            <div class="space-y-4 mb-6">
                                <div
                                    v-for="item in cartItems"
                                    :key="item.id"
                                    class="flex items-center gap-4 border-b pb-4"
                                >
                                    <img
                                        :src="item.product.image_url"
                                        :alt="item.product.name"
                                        class="w-24 h-24 object-cover rounded"
                                    />
                                    <div class="flex-1">
                                        <h3 class="font-semibold text-lg text-gray-800">
                                            {{ item.product.name }}
                                        </h3>
                                        <p class="text-gray-600 text-sm">
                                            ${{ item.product.price }} each
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            Available: {{ item.product.stock_quantity }}
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button
                                            @click="updateQuantity(item.id, item.quantity - 1)"
                                            :disabled="item.quantity <= 1"
                                            class="px-3 py-1 bg-gray-200 hover:bg-gray-300 disabled:bg-gray-100 disabled:cursor-not-allowed rounded"
                                        >
                                            -
                                        </button>
                                        <span class="w-12 text-center font-medium">
                                            {{ item.quantity }}
                                        </span>
                                        <button
                                            @click="updateQuantity(item.id, item.quantity + 1)"
                                            :disabled="item.quantity >= item.product.stock_quantity"
                                            class="px-3 py-1 bg-gray-200 hover:bg-gray-300 disabled:bg-gray-100 disabled:cursor-not-allowed rounded"
                                        >
                                            +
                                        </button>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-lg">
                                            ${{ (item.product.price * item.quantity).toFixed(2) }}
                                        </p>
                                        <button
                                            @click="removeItem(item.id)"
                                            class="text-red-600 hover:text-red-800 text-sm mt-2"
                                        >
                                            Remove
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Cart Summary -->
                            <div class="border-t pt-4">
                                <div class="flex justify-between items-center mb-6">
                                    <span class="text-xl font-semibold">Total:</span>
                                    <span class="text-2xl font-bold text-gray-900">${{ total }}</span>
                                </div>
                                <div class="flex gap-4">
                                    <a
                                        :href="route('products.index')"
                                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-3 px-6 rounded text-center transition-colors"
                                    >
                                        Continue Shopping
                                    </a>
                                    <button
                                        @click="checkout"
                                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-6 rounded transition-colors"
                                    >
                                        Proceed to Checkout
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Empty Cart -->
                        <div v-else class="text-center py-12">
                            <svg
                                class="mx-auto h-24 w-24 text-gray-400"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"
                                />
                            </svg>
                            <h3 class="mt-4 text-xl font-semibold text-gray-900">Your cart is empty</h3>
                            <p class="mt-2 text-gray-500">Start adding some products to your cart!</p>
                            <a
                                :href="route('products.index')"
                                class="inline-block mt-6 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-6 rounded transition-colors"
                            >
                                Browse Products
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
