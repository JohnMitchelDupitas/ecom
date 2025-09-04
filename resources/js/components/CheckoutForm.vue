<template>
  <div class="pos-container">
    <h2 class="pos-title">POS System</h2>

    <div class="form-group">
      <label class="form-label">Choose Product:</label>
      <select v-model="product_id" class="form-select">
        <option v-for="p in products" :key="p.id" :value="p.id">
          {{ p.name }} (Stock: {{ p.stock }}) - ₱{{ p.price || 0 }}
        </option>
      </select>
    </div>

    <div class="form-group">
      <label class="form-label">Quantity:</label>
      <div class="quantity-controls">
        <button @click="decreaseQuantity" class="qty-btn" :disabled="quantity <= 1">-</button>
        <input v-model="quantity" type="number" min="1" class="form-input qty-input" />
        <button @click="increaseQuantity" class="qty-btn">+</button>
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">Item Total:</label>
      <div class="item-total-display">
        ₱{{ itemTotal.toFixed(2) }}
      </div>
    </div>

    <button @click="addToCart" class="add-to-cart-btn" :disabled="!product_id || quantity < 1">
      Add to Cart
    </button>

    <p v-if="message" class="pos-message">{{ message }}</p>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'

interface Product {
  id: number
  name: string
  stock: number
  price?: number
}

const products = ref<Product[]>([])
const product_id = ref<number | string>('')
const quantity = ref(1)
const message = ref('')

// Computed property for item total
const itemTotal = computed(() => {
  if (!product_id.value) return 0
  const product = products.value.find(p => p.id === product_id.value)
  return (product?.price || 0) * quantity.value
})

onMounted(async () => {
  try {
    const res = await axios.get('http://localhost:8000/api/products')
    products.value = res.data
    if (products.value.length > 0) {
      product_id.value = products.value[0].id
    }
  } catch (error) {
    console.error('Error loading products:', error)
    message.value = 'Failed to load products'
  }
})

const decreaseQuantity = () => {
  if (quantity.value > 1) {
    quantity.value--
  }
}

const increaseQuantity = () => {
  quantity.value++
}

const addToCart = async () => {
  if (!product_id.value || quantity.value < 1) {
    message.value = 'Please select a product and quantity'
    return
  }

  try {
    // Check stock availability
    const product = products.value.find(p => p.id === product_id.value)
    if (!product) {
      message.value = 'Product not found'
      return
    }

    if (product.stock < quantity.value) {
      message.value = `Not enough stock. Available: ${product.stock}`
      return
    }

    // Create a cart item (this would typically be sent to a cart service)
    const cartItem = {
      id: Date.now(), // Temporary ID for demo
      product: product,
      quantity: quantity.value
    }

    // Emit the cart item to parent component
    emit('addToCart', cartItem)
    
    message.value = `${quantity.value}x ${product.name} added to cart`
    
    // Reset quantity
    quantity.value = 1
    
    // Clear message after 2 seconds
    setTimeout(() => {
      message.value = ''
    }, 2000)

  } catch (err: any) {
    message.value = err.response?.data?.error || 'Failed to add to cart'
  }
}

// Define emits
const emit = defineEmits<{
  addToCart: [item: any]
}>()
</script>

<style>
.pos-container {
  max-width: 480px;
  margin: 40px auto;
  padding: 24px;
  background: #f0f2f3;
  border-radius: 12px;
  box-shadow: 0 4px 24px rgba(7,28,43,0.12);
  color: #071c2b;
}
.pos-title {
  font-size: 1.5rem;
  font-weight: bold;
  margin-bottom: 20px;
  color: #071c2b;
  letter-spacing: 0.5px;
  text-align: center;
}
.form-group {
  margin-bottom: 18px;
}
.form-label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #071c2b;
}
.form-select, .form-input {
  width: 100%;
  padding: 10px;
  border: 1px solid #cfd8dc;
  border-radius: 6px;
  font-size: 1rem;
  box-sizing: border-box;
  background: #fff;
  color: #071c2b;
}
.form-select:focus, .form-input:focus {
  outline: none;
  border-color: #20c98e;
}

.quantity-controls {
  display: flex;
  align-items: center;
  gap: 8px;
}

.qty-btn {
  background: #e9ecef;
  color: #495057;
  border: 1px solid #ced4da;
  border-radius: 6px;
  width: 40px;
  height: 40px;
  font-size: 1.2rem;
  font-weight: bold;
  cursor: pointer;
  transition: all 0.2s;
}

.qty-btn:hover:not(:disabled) {
  background: #dee2e6;
}

.qty-btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.qty-input {
  flex: 1;
  text-align: center;
  font-weight: 600;
}

.item-total-display {
  background: #20c98e;
  color: #fff;
  padding: 12px;
  border-radius: 6px;
  text-align: center;
  font-size: 1.2rem;
  font-weight: bold;
}

.add-to-cart-btn {
  background: #20c98e;
  color: #fff;
  padding: 12px 24px;
  border: none;
  border-radius: 6px;
  font-size: 1.1rem;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.2s, box-shadow 0.2s;
  box-shadow: 0 2px 8px rgba(32,201,142,0.08);
  width: 100%;
}

.add-to-cart-btn:hover:not(:disabled) {
  background: #16a370;
}

.add-to-cart-btn:disabled {
  background: #6c757d;
  cursor: not-allowed;
  opacity: 0.7;
}

.pos-message {
  margin-top: 18px;
  color: #20c98e;
  font-weight: 600;
  font-size: 1rem;
  text-align: center;
}
</style>
