<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import CheckoutForm from '@/components/CheckoutForm.vue'
import OrdersList from '@/components/OrdersList.vue'
import { ref } from 'vue'

// Reference to the receipt component
const receiptRef = ref()

// Handle adding items to cart
const handleAddToCart = (item: any) => {
  if (receiptRef.value) {
    receiptRef.value.addToCart(item)
  }
}
</script>

<template>
  <AppLayout>
    <div class="p-6">
      <h1 class="text-2xl font-bold text-foreground mb-6">POS System</h1>
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <CheckoutForm @addToCart="handleAddToCart" />
        <OrdersList ref="receiptRef" />
      </div>
    </div>
  </AppLayout>
</template>
