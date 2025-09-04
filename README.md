# POS System

A modern Point of Sale (POS) system built with Laravel and Vue.js.

## Features

- **POS Interface**: Add products to cart with quantity controls
- **Live Receipt**: Real-time cart display with totals and tax calculations
- **Stock Management**: Automatic stock validation and updates
- **Transaction Processing**: Complete sales with backend integration

## How to Use

1. **Start the Application**:
   ```bash
   php artisan serve
   npm run dev
   ```

2. **Using the POS System**:
   - Select a product from the dropdown
   - Use +/- buttons or type to set quantity
   - Click "Add to Cart" to add items
   - View the receipt on the right side
   - Click "Complete Sale" to finalize the transaction

3. **Receipt Features**:
   - Real-time date and time
   - Itemized list with quantities and prices
   - Subtotal, tax (8.25%), and total calculations
   - Clear cart functionality
   - Transaction completion

## Database Setup

The system includes:
- Products table with name, stock, and price
- Orders table for completed transactions
- Automatic stock deduction on sales

## API Endpoints

- `GET /api/products` - Get all products
- `GET /api/orders` - Get all orders
- `POST /api/checkout` - Legacy single item checkout
- `POST /api/finalize-transaction` - Complete POS transaction

## Technology Stack

- **Backend**: Laravel 11 with SQLite
- **Frontend**: Vue.js 3 with TypeScript
- **Styling**: Custom CSS with modern design
- **State Management**: Vue Composition API
