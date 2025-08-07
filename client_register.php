<?php
include 'db_connect.php';

$registerError = '';
$registerSuccess = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register_submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $company = $_POST['company'] ?? null;
    $phone = $_POST['phone'] ?? null;

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM met_clients WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $registerError = "Email already registered. Please use a different email or login.";
    } else {
        $stmt->close();
        // Insert new client
        $stmt = $conn->prepare("INSERT INTO met_clients (name, email, password, company, phone) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $hashed_password, $company, $phone);

        if ($stmt->execute()) {
            $registerSuccess = "Registration successful! You can now login.";
        } else {
            $registerError = "Error registering: " . $stmt->error;
        }
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Registration - Metropolitan Studio</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body{font-family: 'Inter', sans-serif;}.logo-text{font-family: 'Playfair Display', serif;}</style>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full bg-white p-8 rounded-xl shadow-lg">
            <h1 class="logo-text text-3xl text-center text-[#f09359] mb-6">Client Registration</h1>
            <form method="POST" action="client_register.php" class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                    <input type="text" id="name" name="name" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" id="email" name="email" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" id="password" name="password" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                </div>
                <div>
                    <label for="company" class="block text-sm font-medium text-gray-700">Company (Optional)</label>
                    <input type="text" id="company" name="company" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700">Phone (Optional)</label>
                    <input type="tel" id="phone" name="phone" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                </div>
                <?php if ($registerError): ?>
                    <p class="text-red-500 text-xs italic"><?php echo $registerError; ?></p>
                <?php endif; ?>
                <?php if ($registerSuccess): ?>
                    <p class="text-green-500 text-xs italic"><?php echo $registerSuccess; ?></p>
                <?php endif; ?>
                <div>
                    <button type="submit" name="register_submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#f09359] hover:bg-[#d17855]">Register</button>
                </div>
                <div class="text-center">
                    <a href="client_portal.php" class="text-sm text-blue-600 hover:underline">Already have an account? Login here.</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>