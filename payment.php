<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin: 20px; }
        .container { max-width: 600px; margin: auto; border: 1px solid #ddd; padding: 20px; border-radius: 8px; background: #fff; }
        .input-group { margin-bottom: 15px; text-align: left; }
        label { display: block; font-weight: bold; }
        input { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; }
        .cart-summary { margin-top: 20px; }
        .cart-item { display: flex; justify-content: space-between; margin-bottom: 10px; }
        .pay-btn { background: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-top: 20px; }
        .pay-btn:hover { background: #45a049; }
    </style>
</head>
<body>

    <h2>Payment Page</h2>

    <div class="container">
        <h3>Enter Your Details</h3>
        <div class="input-group">
            <label for="name">Full Name:</label>
            <input type="text" id="name" required>
        </div>
        <div class="input-group">
            <label for="phone">Phone Number:</label>
            <input type="text" id="phone" required>
        </div>
        <div class="input-group">
            <label for="address">Address:</label>
            <input type="text" id="address" required>
        </div>

        <h3>Order Summary</h3>
        <div id="cartDetails"></div>
        <p id="totalAmount">Total Amount: ₹0.00</p>
        <button class="pay-btn" id="payButton" onclick="confirmPayment()">Proceed to Pay</button>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let cart = JSON.parse(localStorage.getItem("cart")) || [];
            let cartContainer = document.getElementById("cartDetails");
            let totalAmount = 0;
            let payBtn = document.getElementById("payButton");

            if (cart.length === 0) {
                cartContainer.innerHTML = "<p>Your cart is empty!</p>";
                payBtn.disabled = true;
            } else {
                cart.forEach(item => {
                    totalAmount += item.price * item.quantity;
                    cartContainer.innerHTML += `
                        <div class="cart-item">
                            <p>${item.name} (Qty: ${item.quantity})</p>
                            <p>₹${(item.price * item.quantity).toFixed(2)}</p>
                        </div>
                    `;
                });
                payBtn.disabled = false;
            }

            document.getElementById("totalAmount").textContent = `Total Amount: ₹${totalAmount.toFixed(2)}`;
        });

        function confirmPayment() {
            let cart = JSON.parse(localStorage.getItem("cart")) || [];
            let name = document.getElementById("name").value;
            let phone = document.getElementById("phone").value;
            let address = document.getElementById("address").value;

            if (!name || !phone || !address) {
                alert("Please fill in all details.");
                return;
            }

            fetch('place_order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ name, phone, address, cart })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert("Order Placed Successfully!");
                    localStorage.removeItem("cart");
                    window.location.href = `tracking.php?order_id=${data.order_id}`;
                } else {
                    alert("Error: " + data.message);
                }
            })
            .catch(error => {
                alert("Error: " + error.message);
            });
        }
    </script>

</body>
</html>
