document.addEventListener("DOMContentLoaded", () => {

  const addToCartBtn = document.querySelector(".add-to-cart");

  if(addToCartBtn){

    addToCartBtn.addEventListener("click", () => {

      const product = document.querySelector(".single-pro-details");

      const name = product.getAttribute("data-name");
      const price = parseInt(product.getAttribute("data-price").replace(/[₹,]/g,""));
      const image = product.getAttribute("data-image");

      const size = product.querySelector("select").value;
      const quantity = parseInt(document.getElementById("quantity").value);

      if(size === "select size"){
        alert("Please select size");
        return;
      }

      let cart = JSON.parse(localStorage.getItem("cart")) || [];

      cart.push({
        name,
        price,
        image,
        size,
        quantity
      });

      localStorage.setItem("cart", JSON.stringify(cart));

      window.location.href = "../cart.html";

    });

  }

});