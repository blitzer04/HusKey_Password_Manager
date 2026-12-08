<?php include './components/authenticate.php';?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UW HusKey Manager</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <!-- Bootstrap JS and other scripts -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    <style>
        .footer-custom {
            background-color: #4b2e83 !important;
        }
    </style>
</head>
<body>

<!-- Navigation Bar -->
<?php include './components/nav-bar.php'?>

<!-- Main Content Area -->
<div class="container mt-4">
    
    <h2>HusKey Manager</h2>

    <p>This local demo uses synthetic vault entries to show what owners, editors and viewers can do.</p>
    <p>Open the vault list to see the records available to your account. Do not enter real passwords or upload private files.</p>
</div>

<!-- Footer -->
<footer class="footer mt-5 py-3 bg-dark text-white footer-custom">
    <div class="container text-center">
        <span>HusKey Manager | Local demo</span>
    </div>
</footer>

</body>
</html>
