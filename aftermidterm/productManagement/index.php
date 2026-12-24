<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-3">
    <h2 class="mb-3"><i class="fa-solid fa-box"></i> Manage Products</h2>
    <div id="alertMessage"></div>

    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white py-3" id="formTitle">Add Product</div>
        <div class="card-body py-4">
            <form id="productForm">
                <input type="hidden" name="id" id="id">
                <div class="row g-4">
                    <div class="col-md-4">
                        <label for="name">Product Name</label>
                        <input type="text" class="form-control form-control-lg fs-6" id="name" name="name" maxlength="150" required>
                    </div>
                    <div class="col-md-4">
                        <label for="category">Category</label>
                        <select class="form-select form-select-lg fs-6" id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option>Electronics</option>
                            <option>Furniture</option>
                            <option>Stationery</option>
                            <option>Clothing</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="date">Date</label>
                        <input type="date" class="form-control form-control-lg fs-6" id="date" name="date" required>
                    </div>
                    <div class="col-md-3">
                        <label for="purchase_price">Purchase Price</label>
                        <input type="number" step="0.01" min="0" class="form-control form-control-lg fs-6" id="purchase_price" name="purchase_price" required>
                    </div>
                    <div class="col-md-3">
                        <label for="selling_price">Selling Price</label>
                        <input type="number" step="0.01" min="0" class="form-control form-control-lg fs-6" id="selling_price" name="selling_price" required>
                    </div>
                    <div class="col-md-3">
                        <label for="quantity">Quantity</label>
                        <input type="number" step="1" min="0" class="form-control form-control-lg fs-6" id="quantity" name="quantity" required>
                    </div>
                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-success btn-lg fs-6"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                        <button type="reset" class="btn btn-secondary btn-lg fs-6"><i class="fa-solid fa-rotate"></i> Reset</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow">

        <div class="card-header bg-dark text-white py-3">Product List</div>
        <div class="card-body">
        <input type="search" id="search" class="form-control mb-3" placeholder="Search product by name or category...">

            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center mb-0">
                    <thead class="table-secondary">
                        <tr><th>ID</th><th>Name</th><th>Category</th><th>Buy</th><th>Sell</th><th>Qty</th><th>Status</th><th>Actions</th></tr>
                    </thead>
                    <tbody id="productRows"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(function () {
    const LOW_STOCK = 5;

    const esc = text => $("<div>").text(text).html();

    function showAlert(type, message) {
        $("#alertMessage").html(`<div class="alert alert-${type}">${esc(message)}</div>`);
    }

    function send(data, done) {
        $.ajax({ url: "products.php", method: "post", data: data, dataType: "json" })
            .done(res => res.status ? done(res) : showAlert("danger", res.message))
            .fail(xhr => showAlert("danger", "Server error: " + xhr.status));
    }

    function badge(qty) {
        if (qty == 0) return '<span class="badge text-bg-danger">Out of Stock</span>';
        if (qty <= LOW_STOCK) return '<span class="badge text-bg-warning">Low Stock</span>';
        return '<span class="badge text-bg-success">Available</span>';
    }
    //search
    function filterRows() {
        const text = $("#search").val().trim().toLowerCase();
        $("#productRows tr").each(function () {
            const cells = $(this).children();
            const value = (cells.eq(1).text() + " " + cells.eq(2).text()).toLowerCase();
            $(this).toggle(value.includes(text));
        });
    }

    $("#search").on("input", filterRows);

    function loadProducts() {
        send({ action: "readAll" }, res => {
            $("#productRows").html(res.data.map(p => `<tr>
                <td>${p.id}</td>
                <td>${esc(p.name)}</td>
                <td>${esc(p.category)}</td>
                <td>$${Number(p.purchase_price).toFixed(2)}</td>
                <td>$${Number(p.selling_price).toFixed(2)}</td>
                <td>${p.quantity}</td>
                <td>${badge(Number(p.quantity))}</td>
                <td>
                    <button class="btn btn-warning edit" data-id="${p.id}" title="Edit"><i class="fa-solid fa-pencil"></i></button>
                    <button class="btn btn-danger delete" data-id="${p.id}" title="Delete"><i class="fa-solid fa-trash"></i></button>
                </td>
            </tr>`).join(""));
            filterRows();
        });
    }

    $("#productForm").on("submit", function (e) {
        e.preventDefault();
        const action = $("#id").val() ? "update" : "create";
        send($(this).serialize() + "&action=" + action, res => {
            showAlert("success", res.message);
            this.reset();
            loadProducts();
        });
    });

    // reset does not clear hidden inputs, so clear the id here
    $("#productForm").on("reset", function () {
        $("#id").val("");
        $("#formTitle").text("Add Product");
    });

    $(document).on("click", ".edit", function () {
        send({ action: "read", id: $(this).data("id") }, res => {
            $.each(res.data, (key, value) => $("#" + key).val(value));
            $("#formTitle").text("Edit Product");
            window.scrollTo(0, 0);
        });
    });

    $(document).on("click", ".delete", function () {
        const id = $(this).data("id");
        if (!confirm("Are you sure you want to delete product " + id + "?")) return;
        send({ action: "delete", id: id }, res => {
            showAlert("success", res.message);
            $("#productForm")[0].reset();
            loadProducts();
        });
    });

    loadProducts();
});
</script>
</body>
</html>
