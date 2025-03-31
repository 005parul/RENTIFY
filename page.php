<?php
session_start();
ob_start(); 
include("connect.php");
include("register.php");
if(isset($_GET["id"])){
    $user_id=$_SESSION['id'];
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books - Rentify</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            padding: 20px;
        }
        .container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 250px;
        }
        .card img {
            width: 100px;
            height: 150px;
            object-fit: cover;
        }
        .button {
            margin-top: 10px;
            padding: 10px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .button.disabled {
            background-color: gray;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <h1>Category: Books</h1>
    <div class="container" id="books-container">
        <!-- Books will be added dynamically -->
    </div>
    <button id="checkout" class="button" onclick="goToCheckout()" disabled>Go to Checkout</button>

    <script>
        const books = [
            { id: 1, name: "The Alchemist", rent: "30 Rs/day", duration: "7 days", image: "images/the-alchemist.jpeg" },
            { id: 2, name: "The Kite Runner", rent: "40 Rs/day", duration: "5 days", image: "images/the-kite-runner.jpg" },
            { id: 3, name: "Better Than Movies", rent: "40 Rs/day", duration: "10 days", image: "images/better-than-movies.jpeg" }
        ];

        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        
        function updateCartUI() {
            document.querySelectorAll('.button').forEach(btn => btn.classList.remove('disabled'));
            if (cart.length >= 3) {
                document.querySelectorAll('.button').forEach(btn => {
                    if (!cart.some(item => item.id == btn.dataset.id)) {
                        btn.classList.add('disabled');
                    }
                });
            }
            document.getElementById('checkout').disabled = cart.length === 0;
        }

        function addToCart(id) {
            let book = books.find(b => b.id === id);
            let exists = cart.some(item => item.id === id);

            if (exists) {
                cart = cart.filter(item => item.id !== id);
            } else if (cart.length < 2) {
                cart.push(book);
            }
            
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartUI();
            renderBooks();
        }

        function renderBooks() {
            const container = document.getElementById("books-container");
            container.innerHTML = "";
            books.forEach(book => {
                let btnText = cart.some(item => item.id === book.id) ? "Remove from Cart" : "Add to Cart";
                let isDisabled = cart.length >= 2 && !cart.some(item => item.id === book.id);
                
                container.innerHTML += `
                    <div class="card">
                        <img src="${book.image}" alt="${book.name}">
                        <h3>${book.name}</h3>
                        <p><strong>Rent:</strong> ${book.rent}</p>
                        <p><strong>Duration:</strong> ${book.duration}</p>
                        <button class="button ${isDisabled ? 'disabled' : ''}" data-id="${book.id}" onclick="addToCart(${book.id})">${btnText}</button>
                    </div>
                `;
            });
        }

        function goToCheckout() {
            window.location.href = "checkout.php";
        }

        renderBooks();
        updateCartUI();
    </script>
</body>
</html>
