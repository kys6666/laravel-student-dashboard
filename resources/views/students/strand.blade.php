<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Strand View</title>
    <style>
        body { 
            font-family: 'Segoe UI', sans-serif; 
            background: #f0f2f5; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .card { 
            background: white; 
            padding: 2rem; 
            border-radius: 15px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
            text-align: center;
            border-top: 5px solid #3498db;
        }
        h1 { color: #7f8c8d; font-size: 1rem; text-transform: uppercase; letter-spacing: 2px; }
        .strand-text { 
            color: #2c3e50; 
            font-size: 3.5rem; 
            font-weight: 800; 
            margin: 10px 0; 
        }
        .back-btn {
            margin-top: 20px;
            display: inline-block;
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
        }
        .back-btn:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Selected Strand</h1>
        <p class="strand-text">{{ $strand }}</p>
        <a href="/students" class="back-btn">← Back to Student List</a>
    </div>
</body>
</html>