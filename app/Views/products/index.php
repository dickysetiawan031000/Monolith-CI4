<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product CRUD</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

<div class="container mx-auto p-4">
    <h2 class="text-2xl font-bold mb-4">Product CRUD with AJAX</h2>
    <button onclick="openProductForm()" class="mb-4 px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
        + Add Product
    </button>

    <div class="overflow-x-auto">
        <table id="productTable" class="display w-full text-sm">
            <thead>
            <tr>
                <th class="text-left">Number</th>
                <th class="text-left">Name</th>
                <th class="text-left">Price</th>
                <th class="text-left">Stock</th>
                <th class="text-left">Category</th>
                <th class="text-left">Actions</th>
            </tr>
            </thead>
        </table>
    </div>
</div>

<?= view('products/form') ?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="/js/product.js"></script>
</body>
</html>
