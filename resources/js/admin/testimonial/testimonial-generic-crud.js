import CrudManager from '../generic-crud';

$(document).ready(function () {
    new CrudManager({
        table: '#crud-table',
        modal: '#crudModal',
        form: '#crudForm',

        routes: {
            index: '/admin/testimonials',
            store: '/admin/testimonials',
            update: '/admin/testimonials/{id}',
            delete: '/admin/testimonials/{id}',
        },

        fields: ['name', 'designation', 'message', 'status'],

        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex' },
            { data: 'name', name: 'name' },
            { data: 'designation', name: 'designation' },
            { data: 'message', name: 'message' },
            { data: 'status_badge', name: 'status', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ]
    });
});
