// script.js
// Array of medicine objects
const medicines = [
    { id: 1, name: "Medicine 1", price: 10.99 },
    { id: 2, name: "Medicine 2", price: 5.99 },
    { id: 3, name: "Medicine 3", price: 7.99 },
];

// Get the medicine list and cart list elements
const medicineList = document.getElementById("medicine-list");
const cartList = document.getElementById("cart-list");

// Function to generate medicine list HTML
function generateMedicineList() {
    // Clear the medicine list
    medicineList.innerHTML = "";
    // Loop through the medicines array
    for (const medicine of medicines) {
        // Create a new medicine item element
        const medicineItem = document.createElement("li");
        // Create a container for the medicine details
        const medicineDetails = document.createElement("div");
        medicineDetails.textContent = `${medicine.name} - $${medicine.price}`;
        // Create an "Add to Cart" button
        const addToCartBtn = document.createElement("button");
        addToCartBtn.textContent = "Add to Cart";
        // Add an event listener to the "Add to Cart" button
        addToCartBtn.addEventListener("click", () => {
            addMedicineToCart(medicine);
        });
        // Add the medicine details and "Add to Cart" button to the medicine item
        medicineItem.appendChild(medicineDetails);
        medicineItem.appendChild(addToCartBtn);
        // Add the medicine item to the medicine list
        medicineList.appendChild(medicineItem);
    }
}

// Function to add medicine to cart
function addMedicineToCart(medicine) {
    // Create a new cart item element
    const cartItem = document.createElement("li");
    cartItem.textContent = `${medicine.name} - $${medicine.price}`;
    // Add the cart item to the cart list
    cartList.appendChild(cartItem);
}

// Function to place order
function placeOrder() {
    // Get the cart items
    const cartItems = cartList.children;
    // Create an order summary
    let orderSummary = "";
    for (const cartItem of cartItems) {
        orderSummary += cartItem.textContent + "\n";
    }
    // Alert the order summary
    alert("Order Summary:\n" + orderSummary);
}

// Generate the medicine list
generateMedicineList();

// Add an event listener to the place order button
document.getElementById("place-order-btn").addEventListener("click", placeOrder);