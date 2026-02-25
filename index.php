<!DOCTYPE html>
<html>
<head>
    <title>Transaction Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 350px;
        }
        h2 {
            margin-top: 0;
            color: #333;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 8px;
            margin: 5px 0 15px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background: #ff0073;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }
        input[type="submit"]:hover {
            background:  #ea58a6;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Transaction Form</h2>
        
        <form method="POST" action="process.php">
            <label>Item Name:</label>
            <input type="text" name="item_name" required>
            
            <label>Price (₱):</label>
            <input type="number" name="price" step="0.01" min="0" required>
            
            <label>Quantity:</label>
            <input type="number" name="quantity" min="1" required>
            
            <input type="submit" value="Process Transaction">
        </form>
    </div>
</body>
</html>