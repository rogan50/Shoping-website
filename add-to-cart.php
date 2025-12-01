<!DOCTYPE html>
<html>
    <head>
        <title>Simple Amazon Cart</title>
        <style>

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: Arial, sans-serif;
                background-color: #f4f4f4;
                line-height: 1.6;
            }
            nav {
                background-color: #333;
                color: white;
                padding: 1rem;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            nav h1{
                font-size: 1.5rem;
            }

            nav a {
                color: white;
                text-decoration: none;
                margin-left: 20px;
                transition: color 0.3s;
            }

            .container{
                max-width: 1200px;
                margin: 2rem auto;
                padding: 0 20px;
            }

           .product-grid{
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
           }

           .product-card {
            background: white;
            border-radius: 8px;
            padding: 1rem;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
           }

        
           .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
           }

           .product-card h3 {
            margin: 1rem 0 0.5rem;
            color: #333;
           }

           .product-card p {
            color: #666;
            margin-bottom: bold;
           }

           .price {
            font-size: 1.5rem;
            color: #27ae60;
            font-weight: bold;
           }

            button, .btn{
                background-color: #3498db;
                color: white;
                padding: 0.5rem 1rem;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                font-size: 1rem;
                transition: background-color 0.3s;
            }

            button:hover, .btn:hover{
                background-color: #2980b9;
            }
            .cart-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 1rem;
                border-bottom: 1px solid #ddd;
            }

            .cart-total {
                text-align: right;
                margin-top: 1rem;
                font-size: 1.5rem;
                font-weight: bold;
            }
        </style>
    </head>
    <body>
        <nav>
            <h1>My Shop</h1>
            <div>
                <a href="add-to-cart.php">Home</a>
                <a href="cart.php" style="color: white; text-decoration: none;">&#128722; 
                (<span id="cart-count">0</span>)</a> <!--the <span> shows how many items your added-->
                    <a href="login.php">Login</a>
        </div>
        </nav>

        <div class="container">
        <h2>Featured Products</h2>
        <div id="products" class="product-grid"></div>
        </div>
        <script>
            //1.product list
           let products = [];

           //load from database using php
           fetch("getProducts.php")
           .then(res => res.json())
           .then(data => {
            products = data;
            showProducts();
           })

        

            
            //2. load existing cart or create empty one
            // Here cart stores inside the browser using localStorage. This means the cart will not disappear when
            // you go to another page. The cart page can read it. Real amazon uses database + session but for beginners
            // we use localStorage.
            let cart = JSON.parse(localStorage.getItem("cart")) || [];

            //3. show cart count in nav bar.
            // Clicking add to cart updates the number in the navbar.
            // Clicking cart icon opens cart.html where your items are displayed.
            document.getElementById("cart-count").innerText = cart.length;

            function showProducts() {
                let productsDiv = document.getElementById("products"); // This code is like am creating a container where my
                //  products will appear.
            

            //4. Display products on home page
             // This code is like am creating a container where my products will appear.
            products.forEach(function(item, index) { // item here is the current product object in the loop for example
                // {name: "laptop", price: 600}. index here is the position of this product in the array, starting from 0
                // laptop - index 0, phone - index 1. The purpose allows you to process each product individually and know
                // its position in the array , which is useful when adding it to the cart. In simple words: Take each product
                // one by one, and also remember its position, so we can use it later(like adding it to the card)

                let box = document.createElement("div");// This creates a new HTML div element in memory. it is not yet 
                // visible on the page. Think of it like making a blank box where you will put product details.
                // let box - stores this new div in a variable called box so we can work with it late
                //Why we do this inside the loop.
                //This is because the loop goes through each product, we need one box per product. If we created  the div 
                // outside the loop, all products would go into the same box, which we dont want. So creating it inside th loop
                // ensures every product gets its own container.
                // In simple: it  says for each product create a blank box where we will put its name, price and button.

                box.className = "product-card"; // box - This is the div we just created for a single product.
                // .className - this sets the css class of the div
                // "product-box" - the name of the class we are assigning.
                //Why we do this: Assigning a class allows us to style all the product boxes the same way using CSS.

                box.innerHTML = `
                <img src="${item.image}">
                <h3>${item.name}</h3>
                <p>Price: ${item.price}CFA</p>
                <button onclick = "addToCart(${index})">Add to Cart </button>`;
                productsDiv.appendChild(box);
                //box.innerHTML: This fills the div (our product box) with HTML content.
                //Template literals (`....`): The backticks allows us to write multiple lines of HTML. The also allow dynamic
                // insertion of variables using ${...}.

                //<h3>${item.name} : dynamically takes the name of the current product from the loop and same goes to price.

                //onclick="addToCart(${index})" : When the user clicks this button, it calls a function named addToCart and passes the
                //index of the product.
                //Why the index? : So the function knows which product to add to the cart
            });
        }

            //5. Add to cart function
            function addToCart(i) { // addToCart is a function you call and (i) i: is to let him knows that he expect something whe called
            // in this case, that value is the index of the product you clicked.
                cart.push(products[i]); // [i] is the index

                //save to localStorage so cart.html can read it
                localStorage.setItem("cart", JSON.stringify(cart)); // This converts the cart array into  string and saves it in
                // in the browser's localStorage. This makes sure the cart is remembered even if the user refreshes the page.

                //Why do we use JSON.stringify :  The  browser's localStorange can only store strings. you cannot store arrays or objects
                // directly.

                //What setItem does: setItem saves a value in localStorage. It always needs two things:
                //a. Key - a name you choose to identify the data ("cart" in this case)
                //b. Value - the data you want to store (here, JSON.stringify(cart))

                //Update count in nav
                document.getElementById("cart-count").innerText = cart.length;
            }
        </script>
    </body>
</html>