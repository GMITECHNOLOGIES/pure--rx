let cartItems = [];

function updateMedicinePrice() {
    const select = document.getElementById('medicine_select');
    const selected = select.options[select.selectedIndex];
    if(selected.value) {
        const price = selected.dataset.price;
        document.getElementById('item_price').value = '₹' + price;
    } else {
        document.getElementById('item_price').value = '';
    }
}

document.getElementById('medicine_select').addEventListener('change', updateMedicinePrice);

function addItem() {
    const select = document.getElementById('medicine_select');
    const quantity = document.getElementById('quantity').value;
    
    if(!select.value) {
        alert('Please select a medicine');
        return;
    }
    
    if(quantity < 1) {
        alert('Please enter valid quantity');
        return;
    }
    
    const selected = select.options[select.selectedIndex];
    const medicineId = select.value;
    const medicineName = selected.dataset.name;
    const price = parseFloat(selected.dataset.price);
    const availableStock = parseInt(selected.dataset.stock);
    
    if(quantity > availableStock) {
        alert('Insufficient stock! Available: ' + availableStock);
        return;
    }
    
    // Check if medicine already in cart
    const existingItem = cartItems.find(item => item.id === medicineId);
    if(existingItem) {
        if((existingItem.quantity + parseInt(quantity)) > availableStock) {
            alert('Total quantity exceeds available stock!');
            return;
        }
        existingItem.quantity += parseInt(quantity);
        existingItem.total = existingItem.quantity * existingItem.price;
    } else {
        cartItems.push({
            id: medicineId,
            name: medicineName,
            quantity: parseInt(quantity),
            price: price,
            total: quantity * price
        });
    }
    
    updateCartTable();
    clearMedicineSelection();
}

function removeItem(index) {
    cartItems.splice(index, 1);
    updateCartTable();
}

function updateCartTable() {
    const tbody = document.getElementById('cart_items');
    const cartData = document.getElementById('cart_data');
    let html = '';
    let hiddenInputs = '';
    let subtotal = 0;
    
    cartItems.forEach((item, index) => {
        html += `<tr>
            <td>${item.name}</td>
            <td>${item.quantity}</td>
            <td>₹${item.price.toFixed(2)}</td>
            <td>₹${item.total.toFixed(2)}</td>
            <td><button type="button" onclick="removeItem(${index})" style="background: #e74c3c; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer;">Remove</button></td>
        </tr>`;
        
        hiddenInputs += `<input type="hidden" name="medicine_id[]" value="${item.id}">
                        <input type="hidden" name="quantity[]" value="${item.quantity}">
                        <input type="hidden" name="price[]" value="${item.price}">
                        <input type="hidden" name="total[]" value="${item.total}">`;
        
        subtotal += item.total;
    });
    
    if(cartItems.length === 0) {
        html = '<tr><td colspan="5" style="text-align: center;">No items added</td></tr>';
    }
    
    tbody.innerHTML = html;
    cartData.innerHTML = hiddenInputs;
    document.getElementById('subtotal').textContent = subtotal.toFixed(2);
    calculateTotal();
}

function calculateTotal() {
    const subtotal = parseFloat(document.getElementById('subtotal').textContent) || 0;
    const discount = parseFloat(document.getElementById('discount').value) || 0;
    const grandTotal = subtotal - discount;
    document.getElementById('grand_total').textContent = grandTotal.toFixed(2);
    
    // Update hidden total fields
    let totalAmount = document.querySelector('input[name="total_amount"]');
    let netAmount = document.querySelector('input[name="net_amount"]');
    
    if(!totalAmount) {
        totalAmount = document.createElement('input');
        totalAmount.type = 'hidden';
        totalAmount.name = 'total_amount';
        document.getElementById('billingForm').appendChild(totalAmount);
    }
    totalAmount.value = subtotal;
    
    if(!netAmount) {
        netAmount = document.createElement('input');
        netAmount.type = 'hidden';
        netAmount.name = 'net_amount';
        document.getElementById('billingForm').appendChild(netAmount);
    }
    netAmount.value = grandTotal;
}

function clearMedicineSelection() {
    document.getElementById('medicine_select').value = '';
    document.getElementById('quantity').value = '1';
    document.getElementById('item_price').value = '';
}

function validateCart() {
    if(cartItems.length === 0) {
        alert('Please add at least one medicine to the bill');
        return false;
    }
    
    const customerName = document.getElementById('customer_name').value;
    if(!customerName) {
        alert('Please enter customer name');
        return false;
    }
    
    return true;
}

// Initialize
updateMedicinePrice();