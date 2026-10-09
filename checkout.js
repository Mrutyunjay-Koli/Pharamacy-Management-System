document.addEventListener('DOMContentLoaded', () => {
    // Retrieve cart data from local storage
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
  
    let totalQuantity = 0;
    let totalPrice = 0;
  
    // Calculate total quantity and price
    cart.forEach(item => {
      totalQuantity += item.quantity;
      totalPrice += item.price * item.quantity;
    });
  
    // Update the DOM with the total quantity and price
    document.getElementById('total-quantity').textContent = `Total Quantity: ${totalQuantity}`;
    document.getElementById('total-price').textContent = `Total Price: $${totalPrice.toFixed(2)}`;
  });
  