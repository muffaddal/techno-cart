<script setup>
import { ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    product: {
        type: Object,
        default: null,
    },
    show: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['close']);

const quantity = ref(1);

const addToCart = () => {
    const form = useForm({
        product_id: props.product.id,
        quantity: quantity.value,
    });

    form.post(route('cart.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            quantity.value = 1;
            emit('close');
        },
    });
};

const incrementQuantity = () => {
    if (quantity.value < props.product.stock_quantity) {
        quantity.value++;
    }
};

const decrementQuantity = () => {
    if (quantity.value > 1) {
        quantity.value--;
    }
};

// Reset quantity when modal opens/closes
watch(() => props.show, (newVal) => {
    if (newVal) {
        quantity.value = 1;
    }
});
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="show && product"
                class="fixed inset-0 z-50 overflow-y-auto"
                @click="$emit('close')"
            >
                <!-- Backdrop -->
                <div class="fixed inset-0 bg-black bg-opacity-50"></div>

                <!-- Modal Content -->
                <div class="flex min-h-full items-center justify-center p-4">
                    <Transition
                        enter-active-class="transition ease-out duration-200"
                        enter-from-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        enter-to-class="opacity-100 translate-y-0 sm:scale-100"
                        leave-active-class="transition ease-in duration-150"
                        leave-from-class="opacity-100 translate-y-0 sm:scale-100"
                        leave-to-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    >
                        <div
                            v-if="show"
                            class="relative bg-white rounded-lg shadow-xl max-w-4xl w-full"
                            @click.stop
                        >
                            <!-- Close Button -->
                            <button
                                @click="$emit('close')"
                                class="absolute top-4 right-4 text-gray-400 hover:text-gray-500 z-10"
                            >
                                <svg
                                    class="h-6 w-6"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>

                            <!-- Modal Body -->
                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <!-- Product Image -->
                                    <div class="aspect-square rounded-lg overflow-hidden bg-gray-100">
                                        <img
                                            :src="product.image_url"
                                            :alt="product.name"
                                            class="w-full h-full object-cover"
                                        />
                                    </div>

                                    <!-- Product Details -->
                                    <div class="flex flex-col">
                                        <h2 class="text-3xl font-bold text-gray-900 mb-4">
                                            {{ product.name }}
                                        </h2>

                                        <div class="mb-6">
                                            <p class="text-4xl font-bold text-indigo-600">
                                                ${{ product.price }}
                                            </p>
                                        </div>

                                        <div class="mb-6">
                                            <h3 class="text-sm font-medium text-gray-900 mb-2">
                                                Description
                                            </h3>
                                            <p class="text-gray-600 leading-relaxed">
                                                {{ product.description }}
                                            </p>
                                        </div>

                                        <!-- Stock Status -->
                                        <div class="mb-6">
                                            <div class="flex items-center gap-2">
                                                <span class="text-sm font-medium text-gray-900">
                                                    Availability:
                                                </span>
                                                <span
                                                    :class="{
                                                        'text-red-600': product.stock_quantity <= 1,
                                                        'text-green-600': product.stock_quantity > 10,
                                                        'text-yellow-600':
                                                            product.stock_quantity > 1 &&
                                                            product.stock_quantity <= 10,
                                                    }"
                                                    class="text-sm font-semibold"
                                                >
                                                    {{ product.stock_quantity > 0
                                                        ? `${product.stock_quantity} in stock`
                                                        : 'Out of stock'
                                                    }}
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Quantity Selector -->
                                        <div v-if="product.stock_quantity > 0" class="mb-6">
                                            <label class="text-sm font-medium text-gray-900 block mb-2">
                                                Quantity
                                            </label>
                                            <div class="flex items-center gap-4">
                                                <button
                                                    @click="decrementQuantity"
                                                    :disabled="quantity <= 1"
                                                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 disabled:bg-gray-100 disabled:cursor-not-allowed rounded-lg font-semibold"
                                                >
                                                    -
                                                </button>
                                                <span class="text-xl font-semibold w-12 text-center">
                                                    {{ quantity }}
                                                </span>
                                                <button
                                                    @click="incrementQuantity"
                                                    :disabled="quantity >= product.stock_quantity"
                                                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 disabled:bg-gray-100 disabled:cursor-not-allowed rounded-lg font-semibold"
                                                >
                                                    +
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Add to Cart Button -->
                                        <div class="mt-auto">
                                            <button
                                                @click="addToCart"
                                                :disabled="product.stock_quantity === 0"
                                                class="w-full bg-indigo-600 hover:bg-indigo-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-bold py-4 px-6 rounded-lg text-lg transition-colors shadow-lg hover:shadow-xl"
                                            >
                                                {{ product.stock_quantity > 0 
                                                    ? 'Add to Cart' 
                                                    : 'Out of Stock' 
                                                }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </Transition>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
