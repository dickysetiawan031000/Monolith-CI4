function openProductForm() {
    document.getElementById('formProductTitle').innerText = 'Add Product';
    document.getElementById('formProduct').reset();
    document.getElementById('productId').value = '';
    document.getElementById('productForm').classList.remove('hidden');
}

function closeProductForm() {
    document.getElementById('productForm').classList.add('hidden');
}

$(document).ready(function () {
    $('#productTable').DataTable({
        ajax: '/products/list',
        columns: [
            {
                data: null,
                render: function (data, type, row, meta) {
                    return meta.row + 1;
                },
                title: 'Number'
            },
            { data: 'name', title: 'Name' },
            { data: 'price', title: 'Price' },
            { data: 'stock', title: 'Stock' },
            { data: 'category_name', title: 'Category' },
            {
                data: null,
                render: function (data, type, row) {
                    return `
                        <button onclick="editProduct(${row.id})" class="text-blue-500">Edit</button>
                        <button onclick="deleteProduct(${row.id})" class="text-red-500 ml-2">Delete</button>
                    `;
                },
                orderable: false,
                searchable: false,
                title: 'Actions'
            }
        ]
    });
});

function editProduct(id) {
    $.get(`/products/edit/${id}`, function (data) {
        document.getElementById('formProductTitle').innerText = 'Edit Product';
        document.getElementById('productId').value = data.id;
        document.getElementById('productName').value = data.name;
        document.getElementById('productPrice').value = data.price;
        document.getElementById('productStock').value = data.stock;
        document.getElementById('productCategory').value = data.category_id;
        document.getElementById('productForm').classList.remove('hidden');
    });
}

function deleteProduct(id) {
    if (confirm('Are you sure you want to delete this product?')) {
        $.ajax({
            url: `/products/delete/${id}`,
            type: 'DELETE',
            success: function (res) {
                alert(res.message);
                if (res.status) {
                    $('#productTable').DataTable().ajax.reload();
                }
            },
            error: function () {
                alert('Error deleting product');
            }
        });
    }
}