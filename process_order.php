<?php
header('Content-Type: application/json');

$orderData = json_decode(file_get_contents('php://input'), true);

if ($orderData) {
    // Process the order data (e.g., save to database, send email, etc.)
    // This is a placeholder for the actual processing logic
    // For demonstration, we just return a success response

    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'No order data received']);
}
?>

function removeItemFromCart(itemIndex) {
    console.log(`Removing item at index ${itemIndex} from cart`);
    console.log(`Before removal:`, cart);
    cart.splice(itemIndex, 1);
    console.log(`After removal:`, cart);
    updateCartDisplay();
  }
  // Add event listeners to remove buttons
  const removeButtons = document.querySelectorAll('.remove-from-cart');
removeButtons.forEach((button) => {
  button.addEventListener('click', (e) => {
    let itemIndex = parseInt(e.target.dataset.index);
    console.log(`Remove button clicked, itemIndex: ${itemIndex}`);
    removeItemFromCart(itemIndex);
  });
});