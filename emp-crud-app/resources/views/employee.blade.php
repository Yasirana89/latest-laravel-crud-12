<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Employee CRUD with Modals</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-5">
<div class="container">
  <h2 class="mb-4">Employee Management (AJAX)</h2>

  <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
    + Add Employee
  </button>

  <table class="table table-bordered">
    <thead>
      <tr><th>Name</th><th>Email</th><th>Department</th><th>Degree</th><th>Companies</th><th>Action</th></tr>
    </thead>
    <tbody id="empTable"></tbody>
  </table>

  <nav>
    <ul class="pagination" id="pagination"></ul>
  </nav>
</div>

<!-- ADD/EDIT EMPLOYEE MODAL -->
<div class="modal fade" id="addEmployeeModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Employee Form</h5></div>
      <div class="modal-body">
        <form id="empForm">
          <input type="hidden" id="emp_id">
          <div class="row g-2">
            <div class="col"><input type="text" id="emp_name" class="form-control" placeholder="Name"></div>
            <div class="col"><input type="email" id="emp_email" class="form-control" placeholder="Email"></div>
          </div>
          <div class="row g-2 mt-2">
            <div class="col"><input type="number" id="emp_salary" class="form-control" placeholder="Salary"></div>
            <div class="col"><input type="text" id="emp_department" class="form-control" placeholder="Department"></div>
          </div>
          <div class="row g-2 mt-2">
            <div class="col"><input type="number" id="emp_age" class="form-control" placeholder="Age"></div>
            <div class="col"><input type="text" id="emp_contact" class="form-control" placeholder="Contact"></div>
          </div>
          <div class="row g-2 mt-2">
            <div class="col"><input type="text" id="emp_degree" class="form-control" placeholder="Degree"></div>
            <div class="col"><input type="text" id="companies" class="form-control" placeholder="Companies"></div>
          </div>
          <div class="row g-2 mt-2">
            <div class="col"><input type="number" id="years_of_experience" class="form-control" placeholder="Years of Experience"></div>
            <div class="col"><input type="text" id="skills" class="form-control" placeholder="Skills"></div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary" id="saveBtn">Save</button>
      </div>
    </div>
  </div>
</div>

<!-- VIEW DETAILS MODAL -->
<div class="modal fade" id="viewEmployeeModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content p-3">
      <div class="modal-header"><h5 class="modal-title">Employee Details</h5></div>
      <div class="modal-body" id="empDetails"></div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
let currentPage = 1;

function fetchEmployees(page = 1) {
  $.get('/employees?page=' + page, function (response) {
    let data = response.data;
    $('#empTable').html('');
    data.forEach(emp => {
      $('#empTable').append(`
        <tr>
          <td>${emp.emp_name}</td>
          <td>${emp.emp_email}</td>
          <td>${emp.emp_department}</td>
          <td>${emp.emp_degree ?? ''}</td>
          <td>${emp.companies ?? ''}</td>
          <td>
            <button class="btn btn-sm btn-info" onclick="viewEmp(${emp.id})">View</button>
            <button class="btn btn-sm btn-warning" onclick="editEmp(${emp.id})">Edit</button>
            <button class="btn btn-sm btn-danger" onclick="deleteEmp(${emp.id})">Delete</button>
          </td>
        </tr>
      `);
    });

    // pagination
    let links = '';
    for (let i = 1; i <= response.last_page; i++) {
      links += `<li class="page-item ${i === response.current_page ? 'active' : ''}">
                  <a class="page-link" href="#" onclick="fetchEmployees(${i})">${i}</a>
                </li>`;
    }
    $('#pagination').html(links);
  });
}

// Save employee
$('#saveBtn').click(function(){
  const id = $('#emp_id').val();
  const data = {
    emp_name: $('#emp_name').val(),
    emp_email: $('#emp_email').val(),
    emp_salary: $('#emp_salary').val(),
    emp_department: $('#emp_department').val(),
    emp_age: $('#emp_age').val(),
    emp_contact: $('#emp_contact').val(),
    emp_degree: $('#emp_degree').val(),
    companies: $('#companies').val(),
    years_of_experience: $('#years_of_experience').val(),
    skills: $('#skills').val(),
    _token: $('meta[name="csrf-token"]').attr('content')
  };

  const method = id ? 'PUT' : 'POST';
  const url = id ? `/employees/${id}` : '/employees';

  $.ajax({
    url, method,
    data,
    success: function(){
      fetchEmployees();
      $('#addEmployeeModal').modal('hide');
      $('#empForm')[0].reset();
      $('#emp_id').val('');
    }
  });
});

// Edit
function editEmp(id){
  $.get(`/employees/${id}`, function(emp){
    $('#emp_id').val(emp.id);
    $('#emp_name').val(emp.emp_name);
    $('#emp_email').val(emp.emp_email);
    $('#emp_salary').val(emp.emp_salary);
    $('#emp_department').val(emp.emp_department);
    $('#emp_age').val(emp.emp_age);
    $('#emp_contact').val(emp.emp_contact);
    $('#emp_degree').val(emp.emp_degree);
    $('#companies').val(emp.companies);
    $('#years_of_experience').val(emp.years_of_experience);
    $('#skills').val(emp.skills);
    new bootstrap.Modal(document.getElementById('addEmployeeModal')).show();
  });
}

// Delete
function deleteEmp(id){
  $.ajax({
    url: '/employees/' + id,
    method: 'DELETE',
    data: { _token: $('meta[name="csrf-token"]').attr('content') },
    success: fetchEmployees
  });
}

// View
function viewEmp(id){
  $.get(`/employees/${id}`, function(emp){
    $('#empDetails').html(`
      <div class="card mb-3 p-3">
        <h5>Personal Info</h5>
        <p><strong>Name:</strong> ${emp.emp_name}</p>
        <p><strong>Email:</strong> ${emp.emp_email}</p>
        <p><strong>Department:</strong> ${emp.emp_department}</p>
        <p><strong>Salary:</strong> ${emp.emp_salary}</p>
        <p><strong>Age:</strong> ${emp.emp_age}</p>
        <p><strong>Contact:</strong> ${emp.emp_contact}</p>
      </div>
      <div class="card mb-3 p-3">
        <h5>Education</h5>
        <p><strong>Degree:</strong> ${emp.emp_degree}</p>
      </div>
      <div class="card p-3">
        <h5>Experience</h5>
        <p><strong>Companies:</strong> ${emp.companies}</p>
        <p><strong>Years:</strong> ${emp.years_of_experience}</p>
        <p><strong>Skills:</strong> ${emp.skills}</p>
      </div>
    `);
    new bootstrap.Modal(document.getElementById('viewEmployeeModal')).show();
  });
}

fetchEmployees();
</script>
</body>
</html>
