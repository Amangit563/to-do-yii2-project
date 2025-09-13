<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Todo App with Categories</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <h1 class="text-center mb-5 fw-bold text-primary">📝 To-do List Application</h1>

  <!-- Category Section -->
  <div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white fw-bold">
      ➕ Add New Category
    </div>
    <div class="card-body">
      <div class="row g-2">
        <div class="col-md-8">
          <input type="text" id="categoryName" class="form-control" placeholder="Enter category name">
        </div>
        <div class="col-md-4 d-grid">
          <button id="addCategory" class="btn btn-success">Add Category</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Todo Section -->
  <div class="card shadow-sm">
    <div class="card-header bg-success text-white fw-bold">
      📌 Add To-do Item
    </div>
    <div class="card-body">
      <div class="row g-2 mb-3">
        <div class="col-md-4">
          <select id="category" class="form-select"></select>
        </div>
        <div class="col-md-6">
          <input type="text" id="itemName" class="form-control" placeholder="Plese Enter Item Name">
        </div>
        <div class="col-md-2 d-grid">
          <button id="addTodo" class="btn btn-primary">Add</button>
        </div>
      </div>

      <!-- Todo Table -->
      <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-center">
          <thead class="table-dark">
            <tr>
              <th>Item</th>
              <th>Category</th>
              <th>Created_at</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="todoTable"></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- jQuery + Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
const ITEM_URL = "http://localhost:8081/api-todo"; 
const CATEGORY_URL = "http://localhost:8081/api-category"; 

// Load categories
function loadCategories() {
    $.get(CATEGORY_URL, function(data) {
        let categories = data.items || data;
        $("#category").empty();
        categories.forEach(cat => {
            $("#category").append(`<option value="${cat.id}">${cat.name}</option>`);
        });
    }).fail(err => console.error("❌ Category fetch error", err.responseText));
}


// ****************  Date Formate *********************
function formatDate(dateStr) {
    const date = new Date(dateStr);

    const day = date.getDate();
    let suffix = "th";
    if (day === 1 || day === 21 || day === 31) suffix = "st";
    else if (day === 2 || day === 22) suffix = "nd";
    else if (day === 3 || day === 23) suffix = "rd";

    const month = date.toLocaleString("default", { month: "long" });

    return `${day}${suffix} ${month}`;
}


//***********************  Show Products  ************************** */
function productShow() {
    $.get(ITEM_URL + "?expand=category", function(data) {
        let todos = data.items || data;
        console.log(todos);
        $("#todoTable").empty();
        todos.forEach(todo => {
            $("#todoTable").append(`
                <tr>
                    <td>${todo.name}</td>
                    <td>${todo.category ? todo.category.name : ""}</td>
                    <td>${formatDate(todo.timestamp)}</td>
                    <td>
                        <button class="btn btn-sm btn-danger" onclick="deleteTodo(${todo.id})">Delete</button>
                    </td>
                </tr>
            `);
        });
    }).fail(err => console.error("❌ Todo fetch error", err.responseText));
}

// Add todo
$("#addTodo").click(function() {
    let name = $("#itemName").val().trim();
    if (!name) return alert("⚠️ Please enter todo name");

    $.ajax({
        url: ITEM_URL,
        type: "POST",
        contentType: "application/json",
        data: JSON.stringify({ name: name, category_id: $("#category").val() }),
        success: function() {
            productShow();
            $("#itemName").val("");
        },
        error: err => console.error("❌ Add todo error", err.responseText)
    });
});

// Delete todo
function deleteTodo(id) {
    $.ajax({
        url: ITEM_URL + "/" + id,
        type: "DELETE",
        success: () => productShow(),
        error: err => console.error("❌ Delete error", err.responseText)
    });
}

// Add category
$("#addCategory").click(function() {
    let catName = $("#categoryName").val().trim();
    if (!catName) return alert("⚠️ Please enter category name");

    $.ajax({
        url: CATEGORY_URL,
        type: "POST",
        contentType: "application/json",
        data: JSON.stringify({ name: catName }),
        success: function(response) {
            alert("✅ Category added: " + response.name);
            $("#categoryName").val("");
            loadCategories();
        },
        error: err => console.error("❌ Add category error", err.responseText)
    });
});

// Initial load
loadCategories();
productShow();
</script>
</body>
</html>
