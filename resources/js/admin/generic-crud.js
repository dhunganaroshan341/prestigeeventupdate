/*
|--------------------------------------------------------------------------
| Generic CRUD JS (Skote Style + Laravel)
|--------------------------------------------------------------------------
| Usage:
| new CrudManager({
|   table: '#crud-table',
|   modal: '#crudModal',
|   form: '#crudForm',
|   routes: {
|       index: '/admin/testimonials',
|       store: '/admin/testimonials',
|       update: '/admin/testimonials/{id}',
|       delete: '/admin/testimonials/{id}',
|   },
|   fields: ['name', 'designation', 'message', 'status']
| });
|--------------------------------------------------------------------------
*/

export default function CrudManager(config) {

    let table;
    let editId = null;

    this.initTable = function () {
        table = $(config.table).DataTable({
            processing: true,
            serverSide: true,
            ajax: config.routes.index,
            order: [[0, 'desc']],
            language: {
                oPaginate: {
                    sNext: '<i class="mdi mdi-chevron-right"></i>',
                    sPrevious: '<i class="mdi mdi-chevron-left"></i>',
                }
            },
            columns: config.columns,
            drawCallback: function () {
                bindEdit();
                bindDelete();
            }
        });

        $('#searchTableList').keyup(function () {
            table.search($(this).val()).draw();
        });
    };

    function resetForm() {
        editId = null;
        $(config.form)[0].reset();
        $(config.form).removeClass('was-validated');
        $('#crudModalLabel').text('Add New Item');
        $('#crudSubmitBtn').text('Save');
    }

    function bindEdit() {
        $('.edit-item').on('click', function () {
            editId = $(this).data('id');
            let data = $(this).data('item');

            $('#crudModalLabel').text('Edit Item');
            $('#crudSubmitBtn').text('Update');

            config.fields.forEach(field => {
                $('#' + field).val(data[field]);
            });

            $(config.modal).modal('show');
        });
    }

    function bindDelete() {
        $('.delete-item').on('click', function () {
            let id = $(this).data('id');

            if (!confirm('Are you sure?')) return;

            $.ajax({
                url: config.routes.delete.replace('{id}', id),
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function () {
                    table.ajax.reload(null, false);
                }
            });
        });
    }

    $(config.form).on('submit', function (e) {
        e.preventDefault();

        if (!this.checkValidity()) {
            $(this).addClass('was-validated');
            return;
        }

        let formData = {};
        config.fields.forEach(field => {
            formData[field] = $('#' + field).val();
        });

        formData._token = $('meta[name="csrf-token"]').attr('content');

        let url = editId
            ? config.routes.update.replace('{id}', editId)
            : config.routes.store;

        let method = editId ? 'PUT' : 'POST';

        $.ajax({
            url: url,
            type: method,
            data: formData,
            success: function () {
                $(config.modal).modal('hide');
                table.ajax.reload(null, false);
                resetForm();
            }
        });
    });

    $('.add-item').on('click', resetForm);

    this.initTable();
}
