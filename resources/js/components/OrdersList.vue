<template>
  <div class="receipt-container">
    <div class="receipt-header">
      <h2 class="receipt-title">POS Receipt</h2>
      <div class="receipt-info">
      
      </div>
    </div>

    <div class="receipt-items">
      <div v-if="cartItems.length === 0" class="empty-cart">
        <p>No items in cart</p>
        <p class="empty-cart-subtitle">Add products to start a transaction</p>
      </div>
      
      <div v-else>
        <div class="receipt-item header-row">
          <span class="item-name">Item</span>
          <span></span>
          <span class="item-qty">Qty</span>
          <span class="item-price">Price</span>
          <!-- <span class="item-total">Total</span> -->
        </div>
        
        <div v-for="item in cartItems" :key="item.id" class="receipt-item">
          <span class="item-name">{{ item.product.name }}</span>
          <span></span>
          <span class="item-qty">{{ item.quantity }}</span>
          <span class="item-price">₱{{ item.product.price || 0 }}</span>
          <!-- <span class="item-total">₱{{ (item.quantity * (item.product.price || 0)).toFixed(2) }}</span> -->
        </div>
      </div>
    </div>

    <div v-if="cartItems.length > 0" class="receipt-totals">
      <div class="total-row">
        <span>Total:</span>
        <span>₱{{ subtotal.toFixed(2) }}</span>
      </div>
      <!-- <div class="total-row">
        <span>Tax (8.25%):</span>
        <span>₱{{ tax.toFixed(2) }}</span>
      </div> -->
      <!-- <div class="total-row total-final">
        <span>Total:</span>
        <span>₱{{ total.toFixed(2) }}</span>
      </div> -->
    </div>

    <div v-if="cartItems.length > 0" class="receipt-actions">
      <button @click="clearCart" class="clear-btn">Clear Cart</button>
      <button @click="finalizeTransaction" class="checkout-btn">Complete Sale</button>
    </div>

    <div v-if="message" class="receipt-message">{{ message }}</div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import axios from 'axios'

interface CartItem {
  id: number
  product: {
    id: number
    name: string
    stock: number
    price?: number
  }
  quantity: number
}

const cartItems = ref<CartItem[]>([])
const message = ref('')


// Computed properties for receipt calculations
const subtotal = computed(() => {
  return cartItems.value.reduce((sum, item) => {
    return sum + (item.quantity * (item.product.price || 0))
  }, 0)
})

const tax = computed(() => {
  return subtotal.value * 0.0825 // 8.25% tax rate
})

const total = computed(() => {
  return subtotal.value + tax.value
})







const clearCart = () => {
  cartItems.value = []
  message.value = 'Cart cleared'
}

const finalizeTransaction = async () => {
  try {
    // Prepare items for the API
    const items = cartItems.value.map(item => ({
      product_id: item.product.id,
      quantity: item.quantity
    }))

    // Send transaction to backend
    const res = await axios.post('http://localhost:8000/api/finalize-transaction', {
      items: items
    })

    message.value = res.data.message + ' Total: $' + total.value.toFixed(2)
    
    // Clear the cart after successful transaction
    setTimeout(() => {
      cartItems.value = []
      message.value = ''
    }, 10000)

    // Refresh products to update stock
    window.location.reload()
  } catch (err: any) {
    message.value = err.response?.data?.error || 'Transaction failed. Please try again.'
  }
}

// Expose cart items for parent components to access
defineExpose({
  cartItems,
  addToCart: (item: CartItem) => {
    const existingItem = cartItems.value.find(cartItem => cartItem.product.id === item.product.id)
    if (existingItem) {
      existingItem.quantity += item.quantity
    } else {
      cartItems.value.push(item)
    }
  }
})
</script>

<style>
.receipt-container {
  padding: 24px;
  background: #ffffff;
  border-radius: 12px;
  max-width: 480px;
  margin: 40px auto;
  box-shadow: 0 4px 24px rgba(7,28,43,0.12);
  color: #071c2b;
  border: 2px solid #e0e0e0;
}

.receipt-header {
  text-align: center;
  border-bottom: 2px dashed #e0e0e0;
  padding-bottom: 16px;
  margin-bottom: 20px;
}

.receipt-title {
  font-size: 1.5rem;
  font-weight: bold;
  margin-bottom: 8px;
  color: #071c2b;
  letter-spacing: 0.5px;
}

.receipt-info {
  display: flex;
  justify-content: space-between;
  font-size: 0.9rem;
  color: #666;
}

.receipt-items {
  margin-bottom: 20px;
}

.empty-cart {
  text-align: center;
  padding: 40px 20px;
  color: #999;
}

.empty-cart-subtitle {
  font-size: 0.9rem;
  margin-top: 8px;
}

.header-row {
  font-weight: bold;
  border-bottom: 1px solid #e0e0e0;
  padding-bottom: 8px;
  margin-bottom: 8px;
  color: #333;
}

.receipt-item {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 1fr;
  gap: 8px;
  padding: 8px 0;
  border-bottom: 1px solid #f0f0f0;
  font-size: 0.95rem;
}

.receipt-item:last-child {
  border-bottom: none;
}

.item-name {
  font-weight: 500;
}

.item-qty, .item-price, .item-total {
  text-align: right;
}

.receipt-totals {
  border-top: 2px dashed #e0e0e0;
  padding-top: 16px;
  margin-bottom: 20px;
}

.total-row {
  display: flex;
  justify-content: space-between;
  padding: 4px 0;
  font-size: 1rem;
}

.total-final {
  font-weight: bold;
  font-size: 1.2rem;
  border-top: 1px solid #e0e0e0;
  padding-top: 8px;
  margin-top: 8px;
  color: #20c98e;
}

.receipt-actions {
  display: flex;
  gap: 12px;
  margin-bottom: 16px;
}

.clear-btn, .checkout-btn {
  flex: 1;
  padding: 12px;
  border: none;
  border-radius: 6px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
}

.clear-btn {
  background: #f8f9fa;
  color: #6c757d;
  border: 1px solid #dee2e6;
}

.clear-btn:hover {
  background: #e9ecef;
}

.checkout-btn {
  background: #20c98e;
  color: #fff;
  box-shadow: 0 2px 8px rgba(32,201,142,0.2);
}

.checkout-btn:hover {
  background: #16a370;
  transform: translateY(-1px);
}

.receipt-message {
  text-align: center;
  padding: 12px;
  background: #d4edda;
  color: #155724;
  border-radius: 6px;
  font-weight: 600;
  margin-top: 16px;
}
</style>
