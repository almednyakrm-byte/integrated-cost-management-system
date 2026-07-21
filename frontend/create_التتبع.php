**create_التتبع.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include_once 'header.php';
include_once 'nav.php';
?>

<!-- Main content -->
<div class="container mx-auto p-4 pt-6 md:p-6 lg:px-12">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8">
        <h2 class="text-slate-900 text-lg font-bold mb-4">Create New التتبع</h2>
        <form id="create-form" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-slate-900 text-sm font-bold mb-2">Name</label>
                    <input type="text" id="name" name="name" class="block w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" required>
                </div>
                <div>
                    <label for="description" class="block text-slate-900 text-sm font-bold mb-2">Description</label>
                    <textarea id="description" name="description" class="block w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" required></textarea>
                </div>
            </div>
            <div>
                <label for="status" class="block text-slate-900 text-sm font-bold mb-2">Status</label>
                <select id="status" name="status" class="block w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" required>
                    <option value="">Select Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Create</button>
        </form>
    </div>
</div>

<!-- JavaScript for AJAX form submission -->
<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/التتبع.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_التتبع.php';
                    } else {
                        alert('Error creating record');
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include_once 'footer.php';
?>


**backend/التتبع.php**

<?php
// Database connection
include_once 'db.php';

// Check if form data is submitted
if (isset($_POST['name']) && isset($_POST['description']) && isset($_POST['status'])) {
    // Prepare SQL query
    $query = "INSERT INTO التتبع (name, description, status) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $_POST['name'], $_POST['description'], $_POST['status']);
    $stmt->execute();
    $stmt->close();
    echo 'success';
} else {
    echo 'Error creating record';
}
?>