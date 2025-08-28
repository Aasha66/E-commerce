




// document.addEventListener('DOMContentLoaded', function() {
//     const categoryDropdown = document.getElementById('categoryDropdown');
//     const productContainer = document.getElementById('productContainer');

//     const products = [
//         { id: 1, name: 'White set', category: 'women', image: 'assets/imgcat/for women/White set.jpeg', price: 'Rs.4450' },
//         { id: 2, name: 'sandow', category: 'men', image: 'assets/imgcat/for men/sandow.jpeg', price: 'Rs.2000' },
//         { id: 3, name: 'half_set', category: 'child', image: 'assets/imgcat/for child/half_set.jpeg', price: 'Rs.1500' },
//         // Add more products here
//     ];

//     function displayProducts(category) {
//         productContainer.innerHTML = '';
//         const filteredProducts = category === 'all' ? products : products.filter(product => product.category === category);

//         filteredProducts.forEach(product => {
//             const productDiv = document.createElement('div');
//             productDiv.classList.add('product');
//             productDiv.innerHTML = `
//                 <img src="${product.image}" alt="${product.name}" class="product-image">
//                 <h3 class="product-name">${product.name}</h3>
//                 <p class="product-price">${product.price}</p>
//                 <button class="add-to-cart" data-product-id="${product.id}">Add to Cart</button>
//                 <button class="buy-now" data-product-id="${product.id}">Buy Now</button>
//             `;

//             // Style buttons
//             const addToCartButton = productDiv.querySelector('.add-to-cart');
//             const buyNowButton = productDiv.querySelector('.buy-now');

//             addToCartButton.style.backgroundColor = 'green';
//             addToCartButton.style.color = 'white';
//             addToCartButton.style.border = 'none';
//             addToCartButton.style.padding = '10px 20px';
//             addToCartButton.style.borderRadius = '5px';
//             addToCartButton.style.cursor = 'pointer';
//             addToCartButton.style.transition = 'background-color 0.3s ease';

//             buyNowButton.style.backgroundColor = 'blue';
//             buyNowButton.style.color = 'white';
//             buyNowButton.style.border = 'none';
//             buyNowButton.style.padding = '10px 20px';
//             buyNowButton.style.borderRadius = '5px';
//             buyNowButton.style.cursor = 'pointer';
//             buyNowButton.style.transition = 'background-color 0.3s ease';

//             // Add hover effects
//             addToCartButton.addEventListener('mouseover', function() {
//                 addToCartButton.style.backgroundColor = 'darkgreen';
//             });

//             addToCartButton.addEventListener('mouseout', function() {
//                 addToCartButton.style.backgroundColor = 'green';
//             });

//             buyNowButton.addEventListener('mouseover', function() {
//                 buyNowButton.style.backgroundColor = 'darkblue';
//             });

//             buyNowButton.addEventListener('mouseout', function() {
//                 buyNowButton.style.backgroundColor = 'blue';
//             });

//             // Add click event listeners for redirection
//             addToCartButton.addEventListener('click', function() {
//                 window.location.href = 'products.php';
//             });

//             buyNowButton.addEventListener('click', function() {
//                 window.location.href = 'items.php';
//             });

//             productContainer.appendChild(productDiv);
//         });
//     }

//     categoryDropdown.addEventListener('change', function() {
//         const selectedCategory = this.value;
//         displayProducts(selectedCategory);
//     });

//     // Initialize with all products
//     displayProducts('all');

// cart

let menu = document.querySelector('#menu-btn');
let navbar = document.querySelector('.header .navbar');

menu.onclick = () =>{
   menu.classList.toggle('fa-times');
   navbar.classList.toggle('active');
};

window.onscroll = () =>{
   menu.classList.remove('fa-times');
   navbar.classList.remove('active');
};


document.querySelector('#close-edit').onclick = () =>{
   document.querySelector('.edit-form-container').style.display = 'none';
   window.location.href = 'products.php';
};



