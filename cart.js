// item.html -> store in localStorage
document.addEventListener("DOMContentLoaded", () => {
  const addToCartBtn = document.querySelector(".add-to-cart");
  if (addToCartBtn) {
    addToCartBtn.addEventListener("click", () => {
      const product = addToCartBtn.closest(".single-pro-details");

      let name = product.getAttribute("data-name");
      let price = parseInt(product.getAttribute("data-price")); // no ₹
      let image = product.getAttribute("data-image");
      let quantity = parseInt(document.getElementById("quantity").value);

      if (!name || !price || !image) {
        alert("Product data missing!");
        return;
      }

      let cart = JSON.parse(localStorage.getItem("cart")) || [];

      // If already in cart, just increase qty
      let existing = cart.find(item => item.name === name);
      if (existing) {
        existing.quantity += quantity;
      } else {
        cart.push({ name, price, image, quantity });
      }

      localStorage.setItem("cart", JSON.stringify(cart));
      updateCartCount();
      alert("Item added to cart!");
      window.location.href = "../cart.html"; // redirect
    });
  }
});
function updateCartCount() {
  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  let total = 0;

  cart.forEach(item => {
    total += item.quantity;
  });

  const cartCount = document.getElementById("cart-count");
  if (cartCount) {
    cartCount.innerText = total;
  }
}
document.getElementById("buy-now").addEventListener("click", function () {

  let cart = JSON.parse(localStorage.getItem("cart")) || [];

  if (cart.length === 0) {
    alert("Your cart is empty!");
    return;
  }

  // Save cart items for checkout
  localStorage.setItem("orderItems", JSON.stringify(cart));

  // Redirect to Buy Now page
  window.location.href = "../buynow.html";
});