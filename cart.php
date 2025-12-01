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

           #cart{
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
           }

           .cart-box {
            background: white;
            border-radius: 8px;
            padding: 1rem;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
           }

        
           .cart-box img {
            width: 100%;
            height: 200px;
            object-fit: cover;
           }

           .cart-box h3 {
            margin: 1rem 0 0.5rem;
            color: #333;
           }

           .cart-box p {
            color: #666;
            margin-bottom: bold;
           }

           .price {
            font-size: 1.5rem;
            color: #27ae60;
            font-weight: bold;
           }

            button{
                background-color: #3498db;
                color: white;
                padding: 0.5rem 1rem;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                font-size: 1rem;
                transition: background-color 0.3s;
                margin-left: 20px;
            }

            #total-box{
                margin-left: 20px;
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

    <h2 style="text-align:center;">Items in your cart</h2>
    <div class="container">
    <div id="cart"></div>
        </div>

    <!-- TOTAL + CHECKOUT SECTION -->
    <div id="total-box">Total: 0 XAF</div>
    <button id="checkout-btn" onclick="checkout()">Checkout on WhatsApp</button>

    <script>
      // 1. Get cart from localStorage
      let cart = JSON.parse(localStorage.getItem("cart")) || [];

      let cartDiv = document.getElementById("cart");
      let totalBox = document.getElementById("total-box");

      // 2. Show cart items
      function showCart() {
        cartDiv.innerHTML = "";

        cart.forEach(function(item, index) {
            let priceNum = Number(item.price); // FIXED: Ensure price is number

            let box = document.createElement("div");
            box.className = "cart-box";
            box.innerHTML = `
                <img src="${item.image}">
                <h3>${item.name}</h3>
                <p>Price: ${priceNum.toLocaleString()} CFA</p>
                <button onclick="removeItem(${index})">Remove</button>
            `;
            
            cartDiv.appendChild(box);
        });

        updateTotal();
      }

      showCart();

      // 3. Remove item
      function removeItem(i) {
        cart.splice(i, 1);
        localStorage.setItem("cart", JSON.stringify(cart));
        showCart();
      }

      // 4. Show total SUM correctly
      function updateTotal() {
        let sum = 0;

        cart.forEach(function(item) {
            sum += Number(item.price); // FIXED
        });

        totalBox.innerHTML = `
            Total: <span style="color: green;">${sum.toLocaleString()} CFA</span>
        `;
      }

      // 5. Checkout to WhatsApp
      function checkout() {
        if (cart.length === 0) {
            alert("Cart is empty!");
            return;
        }

        let message = "Hello, I want to buy these items:%0A%0A";

        cart.forEach(function(item) {
            message += `📌 ${item.name}%0APrice: ${Number(item.price).toLocaleString()} %0AImageCFA: ${item.image}%0A%0A`;
        });

        // Total price
        let total = 0;
        cart.forEach(i => total += Number(i.price));

        message += `TOTAL: ${total.toLocaleString()} CFA`;

        window.open(`https://wa.me/237651469850?text=${message}`, "_blank");
      }

    </script>
</body>
</html>