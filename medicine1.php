<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy</title>
    <link rel="stylesheet" href="medicines.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        /* Navigation bar styling */
        .header {
            width: 100%;
            height: 80px;

            display: flex;
            align-items: center;

            padding: 0 6%;

            background: black;

            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);

            position: relative;
            z-index: 1000;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;

            text-decoration: none;

            min-width: 200px;
        }

        .logo img {
            width: 40px;
            height: 40px;

            object-fit: cover;

            border-radius: 50%;

            border: 2px solid #0b9ed8;
        }

        .logo span {
            font-size: 24px;
            font-weight: 700;

            color: #087ea4;
        }

        .headbar {
            display: flex;
            justify-content: space-around;
            align-items: center;
            list-style: none;
        }

        .headbar a {
            text-decoration: none;
            color: #fff;
            padding: 10px;
        }

        .cart-logo {
            color: white;
            font-size: 24px;
            cursor: pointer;
        }

        .cart-logo:hover {
            color: #45a049;
        }

        .search-container {
            display: flex;
            align-items: center;
        }

        .search-input {
            padding: 8px;
            border: none;
            border-radius: 4px;
            width: 200px;
        }

        .search-button {
            padding: 8px 16px;
            border: none;
            background-color: #4CAF50;
            color: white;
            border-radius: 4px;
            cursor: pointer;
            margin-left: 5px;
        }

        .search-button:hover {
            background-color: #45a049;
        }

        .image-grid {
            margin-top: 80px;
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 10px;
        }

        .image-item {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            border: 1px solid #ddd;
            padding: 10px;
        }

        .image-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .image-info {
            text-align: center;
            margin-top: 10px;
        }

        .image-info p {
            margin: 5px 0;
            font-size: 14px;
        }

        .cart-btn, .order-btn {
            padding: 8px 16px;
            margin: 10px 5px 0;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .cart-btn:hover, .order-btn:hover {
            background-color: #45a049;
        }

        /* Cart overlay styling */
        .cart-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            color: #fff;
            z-index: 2000;
            overflow-y: auto;
            padding: 20px;
        }

        .cart-content {
            background: #333;
            border-radius: 10px;
            padding: 20px;
            position: relative;
        }

        .cart-content h2 {
            margin-top: 0;
        }

        .cart-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .cart-item img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            margin-right: 10px;
        }

        .cart-item p {
            margin: 0;
        }

        .cart-item .quantity-controls {
            display: flex;
            align-items: center;
            margin-left: auto;
        }

        .cart-item .quantity-controls button {
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart-item .quantity-controls span {
            margin: 0 10px;
            font-size: 16px;
        }

        .cart-close {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 24px;
            cursor: pointer;
        }

        .cart-summary {
            margin-top: 20px;
        }

        .cart-summary p {
            margin: 5px 0;
        }

        .order-now-btn {
            background-color: #007bff; /* Blue color for the button */
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            font-size: 16px;
            padding: 10px 20px;
            margin-top: 20px;
            display: block;
            text-align: center;
        }

        .order-now-btn:hover {
            background-color: #0056b3; /* Darker blue on hover */
        }

        #searchResults {
            margin-top: 90px;
        }
        .cart-count {
    position: absolute;
    top: 10px;
    right: 15px;
    background: red;
    color: white;
    font-size: 14px;
    font-weight: bold;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    visibility: hidden;
}

    </style>
</head>
<body>
    <header class="header">
        <a href="#" class="logo">
            <img src="logo.jpg" alt="Pharmacy Logo">
        </a>
        <nav class="headbar">
            <a href="landing.html">Home</a>
            <a href="#">Medicines</a>
            <a href="contact.html">Contacts</a>
            <a href="faq.html">FAQ</a>
            <a href="track_order.php">Track Order</a>
        </nav>
        <div class="search-container">
            <input type="text" id="searchInput" class="search-input" placeholder="Search for medicines...">
            <button class="search-button" onclick="searchMedicines()">Search</button>
        </div>
        <div class="cart-logo" onclick="toggleCart()">
            <i class="fa fa-shopping-cart"></i>
            <span id="cart-count" class="cart-count">0</span>
        </div>
    </header>

    <div class="cart-overlay" id="cartOverlay">
        <div class="cart-content">
            <span class="cart-close" onclick="toggleCart()">&times;</span>
            <h2>Your Cart</h2>
            <div id="cartItems"></div>
            <div class="cart-summary">
                <p id="totalQuantity">Total Quantity: 0</p>
                <p id="totalPrice">Total Price: $0.00</p>
                <button class="order-now-btn" onclick="placeOrder()">Order Now</button>
            </div>
        </div>
    </div>

    <div id="searchResults"></div>

    <?php
    // Connect to the database
    $conn = new mysqli('localhost', 'root', '', 'image');

    // Check for connection errors
    if ($conn->connect_error) {
        echo "<p>Connection failed: " . $conn->connect_error . "</p>";
        exit();
    }

    // Fetch all image paths, prices, and names from the database
   $stmt = $conn->prepare("SELECT images AS images, price, name FROM upload"); //[cite: 18]

    if ($stmt === false) {
    die("SQL Error: " . $conn->error); // Displays the exact MySQL reason for failure
}

$stmt->execute(); //[cite: 18]
$result = $stmt->get_result(); //[cite: 18]

    if ($result->num_rows > 0) {
        echo "<div class='image-grid'>";
        while ($row = $result->fetch_assoc()) {
            $imagePath = '/pharmacy website/images/' . $row['images'];
            $price = htmlspecialchars($row['price']);
            $name = htmlspecialchars($row['name']);
            
            if (!empty($row['images']) && file_exists($imagePath)) {
                echo "<div class='image-item'>";
                echo "<img src='$imagePath' alt='$name' />";
                echo "<div class='image-info'>";
                echo "<p>Price: $$price</p>";
                echo "<p>Name: $name</p>";
                echo "<button class='cart-btn' onclick='addToCart(\"$imagePath\", \"$name\", $price)'>Add to Cart</button>";
                echo "<button class='order-btn'>Order Now</button>";
                echo "</div>";
                echo "</div>";
            }
        }
        echo "</div>";
    } else {
        echo "<p>No images found</p>";
    }

    $stmt->close();
    $conn->close();
    ?>

    <script>
        let cart = {};

        function toggleCart() {
            const cartOverlay = document.getElementById('cartOverlay');
            cartOverlay.style.display = cartOverlay.style.display === 'none' ? 'block' : 'none';
            updateCart();
        }

        function addToCart(imagePath, name, price) {
    fetch(`check_stock.php?name=${encodeURIComponent(name)}`)
        .then(response => response.json())
        .then(data => {
            if (data.stock > 0) {
                if (cart[name]) {
                    cart[name].quantity += 1;
                } else {
                    cart[name] = { imagePath: imagePath, name: name, price: price, quantity: 1 };
                }
                alert(name + " added to cart!");
                updateCart();
            } else {
                alert("Sorry, " + name + " is out of stock.");
            }
        })
        .catch(error => {
            alert("Error checking stock: " + error.message);
        });
}


        function incrementQuantity(name) {
            if (cart[name]) {
                cart[name].quantity += 1;
                updateCart();
            }
        }

        function decrementQuantity(name) {
            if (cart[name]) {
                if (cart[name].quantity > 1) {
                    cart[name].quantity -= 1;
                } else {
                    delete cart[name];
                }
                updateCart();
            }
        }

        function updateCart() {
    const cartItems = document.getElementById('cartItems');
    const totalQuantityElement = document.getElementById('totalQuantity');
    const totalPriceElement = document.getElementById('totalPrice');
    const cartCountElement = document.getElementById('cart-count');

    let totalQuantity = 0;
    let totalPrice = 0;

    cartItems.innerHTML = '';

    for (let key in cart) {
        if (cart.hasOwnProperty(key)) {
            const cartItem = cart[key];
            totalQuantity += cartItem.quantity;
            totalPrice += cartItem.price * cartItem.quantity;

            cartItems.innerHTML += `
                <div class="cart-item">
                    <img src="${cartItem.imagePath}" alt="${cartItem.name}" />
                    <div>
                        <p>${cartItem.name}</p>
                        <p>Price: $${cartItem.price.toFixed(2)}</p>
                        <div class="quantity-controls">
                            <button onclick="decrementQuantity('${cartItem.name}')">-</button>
                            <span>${cartItem.quantity}</span>
                            <button onclick="incrementQuantity('${cartItem.name}')">+</button>
                        </div>
                    </div>
                </div>
            `;
        }
    }

    totalQuantityElement.textContent = `Total Quantity: ${totalQuantity}`;
    totalPriceElement.textContent = `Total Price: $${totalPrice.toFixed(2)}`;

    // Update cart badge visibility
    if (totalQuantity > 0) {
        cartCountElement.textContent = totalQuantity;
        cartCountElement.style.visibility = 'visible';
    } else {
        cartCountElement.style.visibility = 'hidden';
    }

    if (totalQuantity === 0) {
        cartItems.innerHTML = '<p>Your cart is empty.</p>';
    }
}


        function placeOrder() {
    if (Object.keys(cart).length === 0) {
        alert("Your cart is empty. Please add items before placing an order.");
        return;
    }

    // Prepare cart data to send to the payments page
    const cartData = Object.values(cart);
    
    // Store cart details in localStorage (Alternative: use URL parameters or session storage)
    localStorage.setItem("cart", JSON.stringify(cartData));

    // Redirect to the payments page
    window.location.href = "payment.php";
}

        function searchMedicines() {
            const searchTerm = document.getElementById('searchInput').value.trim();
            if (searchTerm === '') {
                document.getElementById('searchResults').innerHTML = '<p>Please enter a search term.</p>';
                return;
            }

            fetch('search.php?query=' + encodeURIComponent(searchTerm))
                .then(response => response.json())
                .then(data => {
                    const resultsContainer = document.getElementById('searchResults');
                    resultsContainer.innerHTML = '';

                    if (data.length === 0) {
                        resultsContainer.innerHTML = '<p>No results found.</p>';
                    } else {
                        data.forEach(item => {
                            resultsContainer.innerHTML += `
                                <div class='image-item'>
                                    <img src='images/${item.images}' alt='${item.name}' style='width: 150px; height: 150px; object-fit: cover;' />
                                    <div class='image-info'>
                                        <p>Price: $${item.price}</p>
                                        <p>Name: ${item.name}</p>
                                        <button class='cart-btn' onclick='addToCart("images/${item.images}", "${item.name}", ${item.price})'>Add to Cart</button>
                                    </div>
                                </div>
                            `;
                        });
                    }
                })
                .catch(error => {
                    document.getElementById('searchResults').innerHTML = '<p>Error fetching search results.</p>';
                });
        }
    </script>
</body>
</html>
