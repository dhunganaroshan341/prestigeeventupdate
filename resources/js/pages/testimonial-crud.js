// /*
// Template Name: Skote - Admin & Dashboard Template
// Author: Roshan
// File: testimonial list Js File
// */

// var url = "/admin/testimonials"; // Laravel route returning JSON DataTables format
// var allTestimonialList = '';
// var editTestimonial = false;

// // Load JSON via AJAX
// function getTestimonials(jsonurl, callback) {
//     $.ajax({
//         url: jsonurl,
//         type: 'GET',
//         success: function (data) { callback(null, data); },
//         error: function (err) { callback(err, null); }
//     });
// }

// // fetch all testimonials
// getTestimonials(url, function (err, data) {
//     if (err) {
//         console.log("Something went wrong: " + err);
//     } else {
//         allTestimonialList = data.data || data; // dataTables format has `data` key
//         loadTestimonialTable(allTestimonialList);
//     }
// });

// function loadItemTable(datas) {
//     $('#data-table').DataTable({
//         data: datas,
//         bLengthChange: false,
//         order: [[1, 'desc']],
//         columns: [
//             { data: "id" },
//             { data: "name" },
//             { data: "designation" },
//             { data: "message" },
//             {
//                 data: "status",
//                 render: function (data, type, full) {
//                     return '<span class="badge rounded-pill badge-soft-' +
//                         (data === 'Approved' ? 'success' : 'warning') +
//                         ' font-size-12">' + data + '</span>';
//                 }
//             },
//             {
//                 data: null,
//                 bSortable: false,
//                 // render: function (data, type, full) {
//                 //     return '<div class="d-flex gap-3">\
//                 //         <a href="#newcrudModal" data-bs-toggle="modal" class="text-success edit-list" data-edit-id="'+ full.id + '"><i class="mdi mdi-pencil font-size-18"></i></a>\
//                 //         <a href="#removeItemModal" data-bs-toggle="modal" class="text-danger remove-list" data-remove-id="'+ full.id + '"><i class="mdi mdi-delete font-size-18"></i></a>\
//                 //     </div>';
//                 // }
//             }
//         ],
//         drawCallback: function () {
//             editTestimonialList();
//             removeTestimonial();
//         }
//     });

//     $('#searchTableList').keyup(function () {
//         $('#data-table').DataTable().search($(this).val()).draw();
//     });
// }

// Array.from(document.querySelectorAll(".addTestimonial-modal")).forEach(function (elem) {
//     elem.addEventListener('click', function (event) {
//         editTestimonial = false;
//         var form = document.getElementById("createTestimonialForm");
//         form.classList.remove('was-validated');
//         form.reset();
//         document.getElementById("newcrudModalLabel").innerHTML = "Add New Testimonial";
//     });
// });

// function editItemList() {
//     Array.from(document.querySelectorAll(".edit-list")).forEach(function (elem) {
//         elem.addEventListener('click', function () {
//             var editId = elem.getAttribute('data-edit-id');
//             editTestimonial = true;
//             var form = document.getElementById("createTestimonialForm");
//             form.classList.remove('was-validated');

//             var item = allTestimonialList.find(x => x.id == editId);
//             if (item) {
//                 document.getElementById("newcrudModalLabel").innerHTML = "Edit Testimonial";
//                 document.getElementById("name").value = item.name;
//                 document.getElementById("designation").value = item.designation;
//                 document.getElementById("message").value = item.message;
//                 document.getElementById("status").value = item.status;
//                 form.setAttribute("data-edit-id", item.id);
//             }
//         });
//     });
// }

// function removeItem() {
//     Array.from(document.querySelectorAll(".remove-list")).forEach(function (item) {
//         item.addEventListener('click', function () {
//             var removeId = item.getAttribute('data-remove-id');
//             document.getElementById("remove-item").onclick = function () {
//                 $.ajax({
//                     url: url + '/' + removeId,
//                     type: 'DELETE',
//                     headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
//                     success: function (res) {
//                         allTestimonialList = allTestimonialList.filter(x => x.id != removeId);
//                         $('#data-table').DataTable().destroy();
//                         loadTestimonialTable(allTestimonialList);
//                         $('#close-removeOrderModal').click();
//                     }
//                 });
//             };
//         });
//     });
// }

// // Submit form
// document.getElementById("createTestimonialForm").addEventListener('submit', function (e) {
//     e.preventDefault();
//     var form = this;
//     if (!form.checkValidity()) { form.classList.add('was-validated'); return; }

//     var data = {
//         name: document.getElementById("name").value,
//         designation: document.getElementById("designation").value,
//         message: document.getElementById("message").value,
//         status: document.getElementById("status").value
//     };

//     var editId = form.getAttribute("data-edit-id");
//     var method = editId ? 'PUT' : 'POST';
//     var ajaxUrl = editId ? url + '/' + editId : url;

//     $.ajax({
//         url: ajaxUrl,
//         type: method,
//         data: data,
//         headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
//         success: function (res) {
//             form.reset();
//             $('#newcrudModal').modal('hide');
//             getTestimonials(url, function (err, data) { allTestimonialList = data.data || data; $('#data-table').DataTable().destroy(); loadTestimonialTable(allTestimonialList); });
//         }
//     });
// });
