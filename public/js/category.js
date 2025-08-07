let table;

$(document).ready(function () {
    table = $('#categoryTable').DataTable({
        ajax: '/categories/list',
        columns: [
            {
                data: null,
                render: function (data, type, row, meta) {
                    return meta.row + 1;
                },
                title: 'Number'
            },
            { data: 'name', title: 'Name' },
            {
                data: null,
                render: function (data) {
                    return `
                        <button onclick="editCategory(${data.id})">Edit</button>
                        <button onclick="deleteCategory(${data.id})">Delete</button>
                    `;
                },
                orderable: false,
                searchable: false,
                title: 'Actions'
            }
        ]
    });

    $('#formCategory').on('submit', function (e) {
        e.preventDefault();
        let id = $('#categoryId').val();
        let url = id ? `/categories/update/${id}` : '/categories/store';

        $.post(url, $(this).serialize(), function (res) {
            alert(res.message);
            if (res.status) {
                table.ajax.reload();
                closeForm();
            }
        });
    });
});

function openCreateForm() {
    $('#formTitle').text('Add Category');
    $('#categoryId').val('');
    $('#categoryName').val('');
    $('#categoryForm').show();
}

function editCategory(id) {
    $.get(`/categories/edit/${id}`, function (data) {
        $('#formTitle').text('Edit Category');
        $('#categoryId').val(data.id);
        $('#categoryName').val(data.name);
        $('#categoryForm').show();
    });
}

function deleteCategory(id) {
    if (confirm('Are you sure you want to delete this category?')) {
        $.ajax({
            url: `/categories/delete/${id}`,
            type: 'DELETE',
            success: function (res) {
                alert(res.message);
                if (res.status) {
                    table.ajax.reload();
                }
            }
        });
    }
}

function closeForm() {
    $('#categoryForm').hide();
}
