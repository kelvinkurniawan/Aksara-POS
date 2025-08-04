import { useState, useEffect, useRef } from 'react';
import { Head, router } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import {
    MagnifyingGlassIcon,
    ShoppingCartIcon,
    XMarkIcon,
    PlusIcon,
    MinusIcon,
    CreditCardIcon,
    BanknotesIcon,
    DevicePhoneMobileIcon,
    QrCodeIcon,
} from '@heroicons/react/24/outline';

export default function POSIndex({ categories, recentProducts, cashRegister }) {
    const [cart, setCart] = useState([]);
    const [selectedCategory, setSelectedCategory] = useState(null);
    const [searchQuery, setSearchQuery] = useState('');
    const [searchResults, setSearchResults] = useState([]);
    const [isProcessing, setIsProcessing] = useState(false);
    const [showPayment, setShowPayment] = useState(false);
    const [paymentMethod, setPaymentMethod] = useState('cash');
    const [paidAmount, setPaidAmount] = useState('');
    const [customerName, setCustomerName] = useState('');
    const [customerPhone, setCustomerPhone] = useState('');
    const [notes, setNotes] = useState('');
    const searchInputRef = useRef(null);

    // Calculate totals
    const subtotal = cart.reduce((sum, item) => sum + (item.quantity * item.unit_price), 0);
    const taxAmount = subtotal * 0.11; // 11% tax
    const totalAmount = subtotal + taxAmount;
    const changeAmount = parseFloat(paidAmount || 0) - totalAmount;

    // Search products
    useEffect(() => {
        if (searchQuery.length >= 2) {
            fetch(`/pos/search?q=${encodeURIComponent(searchQuery)}`)
                .then(response => response.json())
                .then(data => setSearchResults(data))
                .catch(error => console.error('Search error:', error));
        } else {
            setSearchResults([]);
        }
    }, [searchQuery]);

    // Add product to cart
    const addToCart = (product) => {
        const existingItem = cart.find(item => item.product_id === product.id);
        
        if (existingItem) {
            if (existingItem.quantity < product.current_stock) {
                setCart(cart.map(item =>
                    item.product_id === product.id
                        ? { ...item, quantity: item.quantity + 1 }
                        : item
                ));
            }
        } else {
            const effectivePrice = product.discount_price || product.selling_price;
            setCart([...cart, {
                product_id: product.id,
                name: product.name,
                sku: product.sku,
                unit_price: effectivePrice,
                quantity: 1,
                stock: product.current_stock,
                image: product.image,
            }]);
        }
        
        // Clear search after adding
        setSearchQuery('');
        setSearchResults([]);
        searchInputRef.current?.focus();
    };

    // Update cart item quantity
    const updateQuantity = (productId, newQuantity) => {
        if (newQuantity <= 0) {
            removeFromCart(productId);
            return;
        }

        const item = cart.find(item => item.product_id === productId);
        if (newQuantity <= item.stock) {
            setCart(cart.map(item =>
                item.product_id === productId
                    ? { ...item, quantity: newQuantity }
                    : item
            ));
        }
    };

    // Remove item from cart
    const removeFromCart = (productId) => {
        setCart(cart.filter(item => item.product_id !== productId));
    };

    // Clear cart
    const clearCart = () => {
        setCart([]);
    };

    // Process sale
    const processSale = async () => {
        if (cart.length === 0) return;
        if (parseFloat(paidAmount) < totalAmount) {
            alert('Insufficient payment amount');
            return;
        }

        setIsProcessing(true);

        try {
            const response = await fetch('/pos/process-sale', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    items: cart.map(item => ({
                        product_id: item.product_id,
                        quantity: item.quantity,
                        unit_price: item.unit_price,
                    })),
                    payment_method: paymentMethod,
                    paid_amount: parseFloat(paidAmount),
                    customer_name: customerName,
                    customer_phone: customerPhone,
                    notes: notes,
                }),
            });

            const result = await response.json();

            if (result.success) {
                // Reset form
                setCart([]);
                setShowPayment(false);
                setPaidAmount('');
                setCustomerName('');
                setCustomerPhone('');
                setNotes('');
                
                // Show success message
                alert('Sale completed successfully!');
                
                // Optionally redirect to receipt
                if (confirm('Print receipt?')) {
                    window.open(`/pos/receipt/${result.sale.id}`, '_blank');
                }
            } else {
                alert(result.message || 'Sale failed');
            }
        } catch (error) {
            console.error('Sale error:', error);
            alert('An error occurred while processing the sale');
        } finally {
            setIsProcessing(false);
        }
    };

    // Payment method options
    const paymentMethods = [
        { value: 'cash', label: 'Cash', icon: BanknotesIcon, color: 'bg-green-500' },
        { value: 'card', label: 'Card', icon: CreditCardIcon, color: 'bg-blue-500' },
        { value: 'transfer', label: 'Transfer', icon: DevicePhoneMobileIcon, color: 'bg-purple-500' },
        { value: 'qris', label: 'QRIS', icon: QrCodeIcon, color: 'bg-orange-500' },
    ];

    // Get products to display
    const productsToShow = selectedCategory
        ? categories.find(cat => cat.id === selectedCategory)?.active_products || []
        : searchResults.length > 0
            ? searchResults
            : recentProducts;

    return (
        <AuthenticatedLayout>
            <Head title="Point of Sale" />

            <div className="flex h-screen bg-gray-100 overflow-hidden">
                {/* Left Panel - Products */}
                <div className="flex-1 flex flex-col">
                    {/* Search Bar */}
                    <div className="bg-white p-4 border-b">
                        <div className="relative">
                            <MagnifyingGlassIcon className="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400" />
                            <input
                                ref={searchInputRef}
                                type="text"
                                value={searchQuery}
                                onChange={(e) => setSearchQuery(e.target.value)}
                                placeholder="Search products by name, SKU, or barcode..."
                                className="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                                autoFocus
                            />
                        </div>
                    </div>

                    {/* Categories */}
                    <div className="bg-white p-4 border-b">
                        <div className="flex flex-wrap gap-2">
                            <button
                                onClick={() => setSelectedCategory(null)}
                                className={`px-4 py-2 rounded-lg text-sm font-medium transition-colors ${
                                    selectedCategory === null
                                        ? 'bg-primary-600 text-white'
                                        : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                                }`}
                            >
                                All Products
                            </button>
                            {categories.map((category) => (
                                <button
                                    key={category.id}
                                    onClick={() => setSelectedCategory(category.id)}
                                    className={`px-4 py-2 rounded-lg text-sm font-medium transition-colors ${
                                        selectedCategory === category.id
                                            ? 'bg-primary-600 text-white'
                                            : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                                    }`}
                                    style={{
                                        backgroundColor: selectedCategory === category.id ? category.color : undefined
                                    }}
                                >
                                    {category.name}
                                </button>
                            ))}
                        </div>
                    </div>

                    {/* Products Grid */}
                    <div className="flex-1 overflow-y-auto p-4">
                        <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                            {productsToShow.map((product) => (
                                <div
                                    key={product.id}
                                    onClick={() => addToCart(product)}
                                    className="bg-white rounded-lg shadow-sm border border-gray-200 p-4 cursor-pointer hover:shadow-md transition-shadow"
                                >
                                    {product.image && (
                                        <img
                                            src={product.image}
                                            alt={product.name}
                                            className="w-full h-32 object-cover rounded-md mb-3"
                                        />
                                    )}
                                    <h3 className="font-medium text-gray-900 text-sm mb-1 line-clamp-2">
                                        {product.name}
                                    </h3>
                                    <p className="text-xs text-gray-500 mb-2">{product.sku}</p>
                                    <div className="flex items-center justify-between">
                                        <div>
                                            {product.discount_price ? (
                                                <div>
                                                    <p className="text-sm font-bold text-red-600">
                                                        Rp {product.discount_price?.toLocaleString('id-ID')}
                                                    </p>
                                                    <p className="text-xs text-gray-500 line-through">
                                                        Rp {product.selling_price?.toLocaleString('id-ID')}
                                                    </p>
                                                </div>
                                            ) : (
                                                <p className="text-sm font-bold text-gray-900">
                                                    Rp {product.selling_price?.toLocaleString('id-ID')}
                                                </p>
                                            )}
                                        </div>
                                        <span className="text-xs text-gray-500">
                                            Stock: {product.current_stock}
                                        </span>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>

                {/* Right Panel - Cart */}
                <div className="w-96 bg-white border-l border-gray-200 flex flex-col">
                    {/* Cart Header */}
                    <div className="p-4 border-b">
                        <div className="flex items-center justify-between">
                            <h2 className="text-lg font-semibold text-gray-900 flex items-center">
                                <ShoppingCartIcon className="h-5 w-5 mr-2" />
                                Cart ({cart.length})
                            </h2>
                            {cart.length > 0 && (
                                <button
                                    onClick={clearCart}
                                    className="text-red-600 hover:text-red-700 text-sm"
                                >
                                    Clear All
                                </button>
                            )}
                        </div>
                    </div>

                    {/* Cart Items */}
                    <div className="flex-1 overflow-y-auto p-4">
                        {cart.length === 0 ? (
                            <div className="text-center text-gray-500 py-8">
                                <ShoppingCartIcon className="h-12 w-12 mx-auto mb-4 text-gray-300" />
                                <p>Cart is empty</p>
                                <p className="text-sm">Scan or select products to add</p>
                            </div>
                        ) : (
                            <div className="space-y-3">
                                {cart.map((item) => (
                                    <div key={item.product_id} className="bg-gray-50 rounded-lg p-3">
                                        <div className="flex items-start justify-between mb-2">
                                            <div className="flex-1">
                                                <h4 className="font-medium text-gray-900 text-sm">
                                                    {item.name}
                                                </h4>
                                                <p className="text-xs text-gray-500">{item.sku}</p>
                                            </div>
                                            <button
                                                onClick={() => removeFromCart(item.product_id)}
                                                className="text-red-500 hover:text-red-700"
                                            >
                                                <XMarkIcon className="h-4 w-4" />
                                            </button>
                                        </div>
                                        
                                        <div className="flex items-center justify-between">
                                            <div className="flex items-center space-x-2">
                                                <button
                                                    onClick={() => updateQuantity(item.product_id, item.quantity - 1)}
                                                    className="bg-gray-200 hover:bg-gray-300 rounded-full p-1"
                                                >
                                                    <MinusIcon className="h-4 w-4" />
                                                </button>
                                                <span className="font-medium w-8 text-center">
                                                    {item.quantity}
                                                </span>
                                                <button
                                                    onClick={() => updateQuantity(item.product_id, item.quantity + 1)}
                                                    disabled={item.quantity >= item.stock}
                                                    className="bg-gray-200 hover:bg-gray-300 disabled:opacity-50 rounded-full p-1"
                                                >
                                                    <PlusIcon className="h-4 w-4" />
                                                </button>
                                            </div>
                                            
                                            <div className="text-right">
                                                <p className="text-sm font-bold">
                                                    Rp {(item.quantity * item.unit_price).toLocaleString('id-ID')}
                                                </p>
                                                <p className="text-xs text-gray-500">
                                                    @ Rp {item.unit_price.toLocaleString('id-ID')}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        )}
                    </div>

                    {/* Cart Summary */}
                    {cart.length > 0 && (
                        <div className="border-t p-4">
                            <div className="space-y-2 mb-4">
                                <div className="flex justify-between text-sm">
                                    <span>Subtotal:</span>
                                    <span>Rp {subtotal.toLocaleString('id-ID')}</span>
                                </div>
                                <div className="flex justify-between text-sm">
                                    <span>Tax (11%):</span>
                                    <span>Rp {taxAmount.toLocaleString('id-ID')}</span>
                                </div>
                                <div className="flex justify-between text-lg font-bold border-t pt-2">
                                    <span>Total:</span>
                                    <span>Rp {totalAmount.toLocaleString('id-ID')}</span>
                                </div>
                            </div>

                            <button
                                onClick={() => setShowPayment(true)}
                                className="w-full btn btn-primary text-lg py-3"
                            >
                                Checkout
                            </button>
                        </div>
                    )}
                </div>

                {/* Payment Modal */}
                {showPayment && (
                    <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                        <div className="bg-white rounded-lg p-6 w-full max-w-md max-h-[90vh] overflow-y-auto">
                            <div className="flex items-center justify-between mb-4">
                                <h3 className="text-lg font-semibold">Process Payment</h3>
                                <button
                                    onClick={() => setShowPayment(false)}
                                    className="text-gray-500 hover:text-gray-700"
                                >
                                    <XMarkIcon className="h-6 w-6" />
                                </button>
                            </div>

                            <div className="space-y-4">
                                {/* Total Amount */}
                                <div className="bg-gray-50 rounded-lg p-4 text-center">
                                    <p className="text-sm text-gray-600">Total Amount</p>
                                    <p className="text-2xl font-bold text-primary-600">
                                        Rp {totalAmount.toLocaleString('id-ID')}
                                    </p>
                                </div>

                                {/* Payment Method */}
                                <div>
                                    <label className="block text-sm font-medium text-gray-700 mb-2">
                                        Payment Method
                                    </label>
                                    <div className="grid grid-cols-2 gap-2">
                                        {paymentMethods.map((method) => (
                                            <button
                                                key={method.value}
                                                onClick={() => setPaymentMethod(method.value)}
                                                className={`p-3 rounded-lg border-2 flex flex-col items-center space-y-1 ${
                                                    paymentMethod === method.value
                                                        ? 'border-primary-500 bg-primary-50'
                                                        : 'border-gray-200 hover:border-gray-300'
                                                }`}
                                            >
                                                <method.icon className="h-6 w-6" />
                                                <span className="text-sm font-medium">{method.label}</span>
                                            </button>
                                        ))}
                                    </div>
                                </div>

                                {/* Paid Amount */}
                                <div>
                                    <label className="block text-sm font-medium text-gray-700 mb-1">
                                        Amount Paid
                                    </label>
                                    <input
                                        type="number"
                                        value={paidAmount}
                                        onChange={(e) => setPaidAmount(e.target.value)}
                                        className="input w-full"
                                        placeholder="0"
                                        min={totalAmount}
                                        step="0.01"
                                    />
                                    {changeAmount >= 0 && paidAmount && (
                                        <p className="text-sm text-green-600 mt-1">
                                            Change: Rp {changeAmount.toLocaleString('id-ID')}
                                        </p>
                                    )}
                                </div>

                                {/* Customer Info */}
                                <div className="grid grid-cols-2 gap-3">
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-1">
                                            Customer Name (Optional)
                                        </label>
                                        <input
                                            type="text"
                                            value={customerName}
                                            onChange={(e) => setCustomerName(e.target.value)}
                                            className="input w-full"
                                            placeholder="Customer name"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-1">
                                            Phone (Optional)
                                        </label>
                                        <input
                                            type="tel"
                                            value={customerPhone}
                                            onChange={(e) => setCustomerPhone(e.target.value)}
                                            className="input w-full"
                                            placeholder="Phone number"
                                        />
                                    </div>
                                </div>

                                {/* Notes */}
                                <div>
                                    <label className="block text-sm font-medium text-gray-700 mb-1">
                                        Notes (Optional)
                                    </label>
                                    <textarea
                                        value={notes}
                                        onChange={(e) => setNotes(e.target.value)}
                                        className="input w-full"
                                        rows="2"
                                        placeholder="Additional notes..."
                                    />
                                </div>

                                {/* Action Buttons */}
                                <div className="flex space-x-3 pt-4">
                                    <button
                                        onClick={() => setShowPayment(false)}
                                        className="flex-1 btn btn-secondary"
                                    >
                                        Cancel
                                    </button>
                                    <button
                                        onClick={processSale}
                                        disabled={isProcessing || !paidAmount || parseFloat(paidAmount) < totalAmount}
                                        className="flex-1 btn btn-primary"
                                    >
                                        {isProcessing ? 'Processing...' : 'Complete Sale'}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                )}
            </div>
        </AuthenticatedLayout>
    );
}
