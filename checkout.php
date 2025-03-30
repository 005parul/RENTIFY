<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Rentify</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            margin: auto;
        }
        .item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .item img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 5px;
        }
        .checkout-btn, .back-btn {
            margin-top: 20px;
            padding: 10px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        .back-btn {
            background-color: #007bff;
        }
        .popup {
            display: none;
            position: fixed;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .popup button {
            margin-top: 10px;
            padding: 10px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h1>Checkout</h1>
    <div class="container">
        <h3>Selected Items</h3>
        <div id="cart-items"></div>
        <h3>Delivery Details</h3>
        <input type="text" id="address" placeholder="Enter delivery address" style="width: 100%; padding: 8px; margin: 10px 0;" required>
        <h3>Select Delivery Option</h3>
        <select id="delivery-option" style="width: 100%; padding: 8px; margin: 10px 0;">
            <option value="standard">Standard (3-5 days)</option>
            <option value="express">Express (1-2 days)</option>
        </select>
        <button class="checkout-btn" onclick="selectPaymentMethod()">Proceed with Payment</button>
        <button class="back-btn" onclick="goBack()">Go Back</button>
    </div>
    <div id="popup" class="popup">
        <p id="popup-message"></p>
        <div id="order-summary"></div>
        <button onclick="closePopup()">OK</button>
    </div>
    <script>
        let totalAmount = 0;
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        
        function loadCart() {
            const cartContainer = document.getElementById('cart-items');
            cartContainer.innerHTML = "";
            totalAmount = 0;
            
            if (cart.length === 0) {
                cartContainer.innerHTML = "<p>No items in cart</p>";
            } else {
                cart.forEach((item) => {
                    let div = document.createElement('div');
                    div.className = 'item';
                    div.innerHTML = `
                        <img src="${item.image}" alt="${item.name}">
                        <div>
                            <p>${item.name}</p>
                            <p>${item.rent} for ${item.duration}</p>
                        </div>
                    `;
                    cartContainer.appendChild(div);
                    totalAmount += parseInt(item.rent.replace(/\D/g, '')) * parseInt(item.duration.replace(/\D/g, ''));
                });
            }
        }

        function selectPaymentMethod() {
            if (cart.length === 0) {
                showPopup("Your cart is empty. Add items before proceeding.");
                return;
            }
            
            const address = document.getElementById('address').value;
            const deliveryOption = document.getElementById('delivery-option').value;
            if (!address) {
                showPopup("Please enter a delivery address.");
                return;
            }
            let paymentMethod = confirm("Click OK for Online Payment or Cancel for Cash on Delivery");
            if (paymentMethod) {
                processOnlinePayment(deliveryOption, address);
            } else {
                processCOD(deliveryOption, address);
            }
        }

        function processOnlinePayment(deliveryOption, address) {
            var options = {
                "key": "YOUR_RAZORPAY_KEY", 
                "amount": totalAmount * 100, 
                "currency": "INR",
                "name": "Rentify",
                "description": "Rental Payment",
                "handler": function () {
                    saveOrder(deliveryOption, address, "Online Payment");
                },
                "theme": { "color": "#28a745" }
            };
            var rzp1 = new Razorpay(options);
            rzp1.open();
        }

        function processCOD(deliveryOption, address) {
            saveOrder(deliveryOption, address, "Cash on Delivery");
        }
        
        function saveOrder(deliveryOption, address, paymentMethod) {
            let orderDetails = { cart, totalAmount, deliveryOption, address, paymentMethod };
            fetch('save_order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(orderDetails)
            });
            showPopup(`Order confirmed! Payment: ${paymentMethod}. Expected delivery: ${deliveryOption === 'express' ? '1-2' : '3-5'} days.`);
            localStorage.removeItem('cart');
        }
        
        function showPopup(message) {
            document.getElementById("popup-message").innerText = message;
            document.getElementById("popup").style.display = "block";
        }
        
        function closePopup() {
            document.getElementById("popup").style.display = "none";
        }
        
        function goBack() {
            window.history.back();
        }

        loadCart();
    </script>
</body>
</html>
