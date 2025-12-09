<?php
// process.php - This file handles the form submission on the server

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect value of input field
    $firstname = htmlspecialchars($_POST['firstname']);
    $lastname = htmlspecialchars($_POST['lastname']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $course = htmlspecialchars($_POST['course']);
    $gender = htmlspecialchars($_POST['gender']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Success</title>
    <!-- Using the same Tailwind CSS for consistent styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
    </style>
</head>
<body class="flex items-center justify-center p-4">

    <div class="bg-white/95 backdrop-blur-md rounded-xl shadow-2xl w-full max-w-2xl p-8">
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">Application Received</h2>
            <p class="text-gray-600">Thank you for registering with us.</p>
        </div>

        <div class="bg-gray-50 rounded-lg p-6 border border-gray-200 space-y-3">
            <!-- PHP Dynamic Content Output -->
            <div class="flex justify-between border-b border-gray-200 py-2">
                <span class="font-semibold text-gray-600">Full Name:</span>
                <span class="text-gray-800"><?php echo $firstname . " " . $lastname; ?></span>
            </div>
            
            <div class="flex justify-between border-b border-gray-200 py-2">
                <span class="font-semibold text-gray-600">Email:</span>
                <span class="text-gray-800"><?php echo $email; ?></span>
            </div>

            <div class="flex justify-between border-b border-gray-200 py-2">
                <span class="font-semibold text-gray-600">Phone:</span>
                <span class="text-gray-800"><?php echo $phone; ?></span>
            </div>

            <div class="flex justify-between border-b border-gray-200 py-2">
                <span class="font-semibold text-gray-600">Selected Course:</span>
                <span class="text-blue-600 font-bold"><?php echo $course; ?></span>
            </div>

            <div class="flex justify-between py-2">
                <span class="font-semibold text-gray-600">Gender:</span>
                <span class="text-gray-800"><?php echo $gender; ?></span>
            </div>
        </div>

        <div class="mt-8 text-center">
            <a href="index.html" class="text-blue-600 hover:text-blue-800 font-medium">← Back to Registration</a>
        </div>
    </div>

</body>
</html>

<?php
} else {
    // If someone tries to access this file directly without submitting
    header("Location: index.html");
    exit();
}
?>
