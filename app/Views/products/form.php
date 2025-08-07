<div id="productForm" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-lg p-6 shadow-lg">
        <h3 id="formProductTitle" class="text-xl font-semibold mb-4 text-center">Add Product</h3>
        <form id="formProduct" action="/products/store" method="post" class="space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="productId">

            <div>
                <label for="productName" class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" name="name" id="productName"
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring focus:ring-green-500 focus:border-green-500"
                       placeholder="Enter product name">
            </div>

            <div>
                <label for="productPrice" class="block text-sm font-medium text-gray-700">Price</label>
                <input type="number" step="0.01" name="price" id="productPrice"
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring focus:ring-green-500 focus:border-green-500"
                       placeholder="Enter price">
            </div>

            <div>
                <label for="productStock" class="block text-sm font-medium text-gray-700">Stock</label>
                <input type="number" name="stock" id="productStock"
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring focus:ring-green-500 focus:border-green-500"
                       placeholder="Enter stock">
            </div>

            <div>
                <label for="productCategory" class="block text-sm font-medium text-gray-700">Category</label>
                <select name="category_id" id="productCategory"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring focus:ring-green-500 focus:border-green-500">
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= esc($category['id']) ?>"><?= esc($category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex justify-end space-x-2">
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                    Save
                </button>
                <button type="button" onclick="closeProductForm()" class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>
