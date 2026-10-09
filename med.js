let searchForm=document.querySelector('.search-form');

document.querySelector('#search-btn').onclick = () =>
{
    searchForm.classList.toggle('active');
  
    shoppingCart.classList.remove('active');
   uploadForm.classList.remove('active');
}


let shoppingCart=document.querySelector('.shopping-cart');

document.querySelector('#cart-btn').onclick = () =>
{
    shoppingCart.classList.toggle('active');
    searchForm.classList.remove('active');
    
   uploadForm.classList.remove('active');
}

let uploadForm = document.querySelector('.upload-form');
const defaultBtn = document.querySelector('.default-btn');
const customBtn = document.querySelector('.custom-btn');
const fileName = document.querySelector('.file-name');

let regExp = /[0-9a-zA-Z\^\&\'\@\{\}\[\]\,\$\=\|\-\#\(\)\.\%\+\~\_]+$/;
function active(){
    defaultBtn.click();
}
defaultBtn.addEventListener("change",function() {
    if (this.value){
        let nameValue = this.value.match(regExp);
        fileName.textContent = nameValue;
    }
});

 document.querySelector('#up-btn').onclick = () =>
    {
        uploadForm.classList.toggle('active');
searchForm.classList.remove('active');
       shoppingCart.classList.remove('active');
      
   }

window.onscroll = () =>
{
    searchForm.classList.remove('active');
    shoppingCart.classList.remove('active');
   uploadForm.classList.remove('active');
}



// adding items in cart
let cart = [];

const addToCartButtons = document.querySelectorAll('.add-to-cart');
const cartItemsContainer = document.getElementById('cart-items-container');

addToCartButtons.forEach(button => {
  button.addEventListener('click', addItemToCart);
});

function addItemToCart(event) {
  const button = event.target;
  const itemName = button.getAttribute('data-name');
  const itemPrice = button.getAttribute('data-price');
  const itemImage = button.getAttribute('data-image');
  


  const item = {
    name: itemName,
    price: itemPrice,
    image: itemImage,
    quantity: 1
  };

  cart.push(item);

  updateCartDisplay();
}

// remove 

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

  })

});



// update
//function updateCartDisplay() {
  //  cartItemsContainer.innerHTML = '';
    //cart.forEach((item, index) => {
      // const cartItemHTML = `
        //<div class="cart-item">
          //<img src="${item.image}" alt="${item.name}">
          //<span>${item.name}</span>
          //<span>Quantity: ${item.quantity}</span>
          //<span>Price: ${item.price}</span>
         
        //</div>
      //`;
      //cartItemsContainer.innerHTML += cartItemHTML;
    //});
 // }
//update final
//function updateCartDisplay() {
  //cartItemsContainer.innerHTML = '';
  //let totalPrice = 0;
  //let totalQuantity = 0;
  //cart.forEach((item, index) => {
    //const cartItemHTML = `
      //<div class="cart-item">
        //<img src="${item.image}" alt="${item.name}">
        //<span>${item.name}</span>
        //<span>Quantity: ${item.quantity}</span>
        //<span>Price: ${item.price}</span>
      //</div>
    //`;
    //cartItemsContainer.innerHTML += cartItemHTML;
    //totalPrice += item.price * item.quantity;
    //totalQuantity += item.quantity;
  //});
  //const totalHTML = `
    //<div class="cart-total">
      //<span>Total Quantity: ${totalQuantity}</span>&nbsp;&nbsp;
      //<span>Total Price: ${totalPrice.toFixed(2)}</span>
    //</div>
  //`;
  //cartItemsContainer.innerHTML += totalHTML;
//}
 
//update 3



function updateCartDisplay() {
  cartItemsContainer.innerHTML = '';
  let totalPrice = 0;
  let totalQuantity = 0;
  cart.forEach((item, index) => {
    const cartItemHTML = `
      <div class="cart-item">
        <button class="delete-btn" data-index="${index}">X</button>
        <img src="${item.image}" alt="${item.name}">
        <span>${item.name}</span>
        <span>Quantity: ${item.quantity}</span>
        <span>Price: ${item.price}</span>
      </div>
    `;
    cartItemsContainer.innerHTML += cartItemHTML;
    totalPrice += item.price * item.quantity;
    totalQuantity += item.quantity;
  });
  const totalHTML = `
    <div class="cart-total">
      <span>Total Quantity: ${totalQuantity}</span>&nbsp;&nbsp;
      <span>Total Price: ${totalPrice.toFixed(2)}</span>
    </div>
  `;
  cartItemsContainer.innerHTML += totalHTML;
}

// varification whether cart is empty or not

const orderNowBtn = document.getElementById('order-now-btn');
const orderMessageContainer = document.getElementById('order-message');

orderNowBtn.addEventListener('click', OrderNow);

function OrderNow() {
  if (cart.length === 0) {
    // Display an error message if the cart is empty
  //  this is not for pop message box // orderMessageContainer.innerHTML = '<p style="color: red;">Your cart is empty! Please add some items before ordering.</p>';
    alert('Your cart is empty! Please add some items before ordering.');
  } else {
    // Proceed with the order (e.g., send a request to the server)
    console.log('Ordering...');
    // ...
  }
}


// delete update






function deductStockQuantity(medicineName, quantity) {
  // Make an AJAX request to your server to deduct the stock quantity
  var xhr = new XMLHttpRequest();
  xhr.open('POST', 'deduct-stock.php', true);
  xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

  var data = 'medicineName=' + medicineName + '&quantity=' + quantity;
  xhr.send(data);

  xhr.onload = function() {
    var messageDiv = document.getElementById('response-message');

    if (xhr.status === 200) {
        try {
            var response = JSON.parse(xhr.responseText);
            if (response.success) {
                messageDiv.style.display = 'block';
                messageDiv.style.color = 'green';
                messageDiv.innerText = 'Stock quantity deducted successfully!';
            } else {
                messageDiv.style.display = 'block';
                messageDiv.style.color = 'red';
                messageDiv.innerText = 'Error in server response: ' + (response.message || 'Unknown error');
            }
        } catch (e) {
            messageDiv.style.display = 'block';
            messageDiv.style.color = 'red';
            messageDiv.innerText = 'Error parsing response: ' + e.message;
        }
    } else {
        messageDiv.style.display = 'block';
        messageDiv.style.color = 'red';
        messageDiv.innerText = 'Error deducting stock quantity. Status: ' + xhr.status + ', Message: ' + xhr.statusText;
    }
};

}

function orderNow(button) {
  var name = button.getAttribute('data-name');
  var price = button.getAttribute('data-price');
 // var image = button.getAttribute('data-image');
  var stockQuantity = parseInt(button.getAttribute('data-stock-quantity'));

  // Get the cart items from local storage
  var cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];

  // Check if the item is already in the cart
  var itemIndex = cartItems.findIndex(function(item) {
      return item.name === name;
  });

  if (itemIndex === -1) {
      // Add the item to the cart with quantity 1
      cartItems.push({
          name: name,
          price: price,
          image: image,
          quantity: 1
      });
   } else {
     // Get the current quantity of the item in the cart
      var currentQuantity = cartItems[itemIndex].quantity;

    // Check if there is enough stock before incrementing
    //  if (currentQuantity < stockQuantity) {
    //      cartItems[itemIndex].quantity++; // Increment by 1
    //  } else {
      // console.warn('Not enough stock available.');
       // return; // Exit the function if stock is not enough
       if (currentQuantity < stockQuantity) {
        cartItems[itemIndex].quantity--; // Increment by 1
    } else {
        alert('Not enough stock available.');
       // return; // Exit the function if stock is not enough
    }
    
  
  }

  // Update the cart items in local storage
  localStorage.setItem('cartItems', JSON.stringify(cartItems));

  // Deduct 1 from stock quantity (only 1 item is being added at a time)
  deductStockQuantity(name, 1);

   //Redirect to the checkout page if needed
  //  localStorage.setItem('cart', JSON.stringify(cart));
    // window.location.href = 'checkout.html';
}



































