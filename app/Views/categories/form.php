<div id="categoryForm" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-lg p-6 shadow-lg">
        <h3 id="formTitle" class="text-xl font-semibold mb-4 text-center">Add Category</h3>
        <form id="formCategory" class="space-y-4">
            <input type="hidden" name="id" id="categoryId">

            <div>
                <label for="categoryName" class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" name="name" id="categoryName"
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
                              focus:outline-none focus:ring focus:ring-green-500 focus:border-green-500"
                       placeholder="Enter category name">
            </div>

            <div class="flex justify-end space-x-2">
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                    Save
                </button>
                <button type="button" onclick="closeForm()" class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>
