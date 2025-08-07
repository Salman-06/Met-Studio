<?php
ob_clean();
include 'db_connect.php';

header('Content-Type: application/json');

// PHPMailer for sending emails
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    // --- Product Management Actions ---
    case 'getProducts':
        $search = $_GET['search'] ?? '';
        if ($search) {
            $sql = "SELECT id, product_id, description, price, image_paths FROM met_products WHERE product_id LIKE ?";
            $stmt = $conn->prepare($sql);
            $searchTerm = "%{$search}%";
            $stmt->bind_param("s", $searchTerm);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $sql = "SELECT id, product_id, description, price, image_paths FROM met_products";
            $result = $conn->query($sql);
        }

        $products = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $row['image_paths'] = json_decode($row['image_paths'], true);
                if (!is_array($row['image_paths'])) {
                    $row['image_paths'] = [];
                }
                $products[] = $row;
            }
        }
        echo json_encode(['success' => true, 'products' => $products]);
        exit();
        break;

    case 'getProductById':
        $id = $_GET['id'] ?? '';
        if ($id) {
            $stmt = $conn->prepare("SELECT id, product_id, description, price, image_paths FROM met_products WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $product = $result->fetch_assoc();

            if ($product) {
                $product['image_paths'] = json_decode($product['image_paths'], true);
                if (!is_array($product['image_paths'])) {
                    $product['image_paths'] = [];
                }
                echo json_encode(['success' => true, 'product' => $product]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Product not found.']);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Product ID is required.']);
        }
        break;

    case 'addProduct':
        $product_id = $_POST['product_id'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price'] ?? '';
        $image_paths = [];

        if (isset($_FILES['image_files'])) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            foreach ($_FILES['image_files']['error'] as $key => $error) {
                if ($error == UPLOAD_ERR_OK) {
                    $tmp_name = $_FILES['image_files']['tmp_name'][$key];
                    $name = basename($_FILES['image_files']['name'][$key]);
                    $target_file = $upload_dir . uniqid() . '_' . $name;

                    if (move_uploaded_file($tmp_name, $target_file)) {
                        $image_paths[] = $target_file;
                    } else {
                        echo json_encode(['success' => false, 'message' => 'Failed to move uploaded file.']);
                        exit();
                    }
                }
            }
        }

        if ($product_id && $price && !empty($image_paths)) {
            $image_paths_json = json_encode($image_paths);

            $stmt = $conn->prepare("INSERT INTO met_products (product_id, description, price, image_paths) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssds", $product_id, $description, $price, $image_paths_json);

            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Product added successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add product: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Product ID, price, and at least one image are required.']);
        }
        break;

    case 'updateProduct':
        $id = $_POST['id'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price'] ?? '';
        $existing_image_paths = json_decode($_POST['existing_image_paths'] ?? '[]', true);
        $new_image_paths = [];

        if (isset($_FILES['image_files'])) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            foreach ($_FILES['image_files']['error'] as $key => $error) {
                if ($error == UPLOAD_ERR_OK) {
                    $tmp_name = $_FILES['image_files']['tmp_name'][$key];
                    $name = basename($_FILES['image_files']['name'][$key]);
                    $target_file = $upload_dir . uniqid() . '_' . $name;

                    if (move_uploaded_file($tmp_name, $target_file)) {
                        $new_image_paths[] = $target_file;
                    } else {
                        echo json_encode(['success' => false, 'message' => 'Failed to move new uploaded file.']);
                        exit();
                    }
                }
            }
        }

        $final_image_paths = !empty($new_image_paths) ? $new_image_paths : $existing_image_paths;


        if ($id && $price && !empty($final_image_paths)) {
            $image_paths_json = json_encode($final_image_paths);

            $stmt = $conn->prepare("UPDATE met_products SET description = ?, price = ?, image_paths = ? WHERE id = ?");
            $stmt->bind_param("sdsi", $description, $price, $image_paths_json, $id);

            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Product updated successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update product: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Product ID, price, and image paths are required for update.']);
        }
        break;

    case 'deleteProduct':
        $id = $_POST['id'] ?? '';
        if ($id) {
            $stmt = $conn->prepare("SELECT image_paths FROM met_products WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $product = $result->fetch_assoc();
            $stmt->close();

            if ($product && !empty($product['image_paths'])) {
                $images_to_delete = json_decode($product['image_paths'], true);
                foreach ($images_to_delete as $image_path) {
                    if (file_exists($image_path)) {
                        unlink($image_path);
                    }
                }
            }

            $stmt = $conn->prepare("DELETE FROM met_products WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Product deleted successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete product: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Product ID is required for deletion.']);
        }
        break;

    // --- Employee Management Actions ---
    case 'getEmployees':
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $employees_per_page = 10;
        $offset = ($page - 1) * $employees_per_page;

        $total_employees_query = $conn->query("SELECT COUNT(*) as total FROM met_employees");
        $total_employees = $total_employees_query->fetch_assoc()['total'];
        $total_pages = ceil($total_employees / $employees_per_page);

        $stmt = $conn->prepare("SELECT id, name, phone, email, address1, address2, state, pincode, hire_date, terminate_date FROM met_employees LIMIT ? OFFSET ?");
        $stmt->bind_param("ii", $employees_per_page, $offset);
        $stmt->execute();
        $result = $stmt->get_result();

        $employees = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $employees[] = $row;
            }
        }

        echo json_encode([
            'success' => true, 
            'employees' => $employees,
            'pagination' => [
                'page' => $page,
                'total_pages' => $total_pages,
                'total_employees' => (int)$total_employees
            ]
        ]);
        $stmt->close();
        break;

    case 'getEmployeeById':
        $id = $_GET['id'] ?? '';
        if ($id) {
            $stmt = $conn->prepare("SELECT id, name, phone, email, address1, address2, state, pincode, hire_date, terminate_date FROM met_employees WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $employee = $result->fetch_assoc();

            if ($employee) {
                echo json_encode(['success' => true, 'employee' => $employee]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Employee not found.']);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Employee ID is required.']);
        }
        break;

    case 'addEmployee':
        $name = $_POST['name'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $email = $_POST['email'] ?? '';
        $address1 = $_POST['address1'] ?? '';
        $address2 = $_POST['address2'] ?? '';
        $state = $_POST['state'] ?? '';
        $pincode = $_POST['pincode'] ?? '';
        $gmail_password = $_POST['gmail_password'] ?? '';
        $hire_date = $_POST['hire_date'] ?? '';
        $terminate_date = $_POST['terminate_date'] ?? null;

        if (empty($terminate_date)) {
            $terminate_date = null;
        }

        if ($name && $phone && $email && $address1 && $state && $pincode && $gmail_password && $hire_date) {
            $hashed_password = password_hash($gmail_password, PASSWORD_BCRYPT);

            $stmt = $conn->prepare("INSERT INTO met_employees (name, phone, email, address1, address2, state, pincode, gmail_password, hire_date, terminate_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssssss", $name, $phone, $email, $address1, $address2, $state, $pincode, $hashed_password, $hire_date, $terminate_date);

            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Employee added successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add employee: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'All required employee fields must be provided.']);
        }
        break;

    case 'updateEmployee':
        $id = $_POST['id'] ?? '';
        $name = $_POST['name'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $email = $_POST['email'] ?? '';
        $address1 = $_POST['address1'] ?? '';
        $address2 = $_POST['address2'] ?? '';
        $state = $_POST['state'] ?? '';
        $pincode = $_POST['pincode'] ?? '';
        $gmail_password = $_POST['gmail_password'] ?? '';
        $hire_date = $_POST['hire_date'] ?? '';
        $terminate_date = $_POST['terminate_date'] ?? null;

        if (empty($terminate_date)) {
            $terminate_date = null;
        }

        if ($id && $name && $phone && $email && $address1 && $state && $pincode && $hire_date) {
            if (!empty($gmail_password)) {
                $hashed_password = password_hash($gmail_password, PASSWORD_BCRYPT);
                $stmt = $conn->prepare("UPDATE met_employees SET name = ?, phone = ?, email = ?, address1 = ?, address2 = ?, state = ?, pincode = ?, gmail_password = ?, hire_date = ?, terminate_date = ? WHERE id = ?");
                $stmt->bind_param("ssssssssssi", $name, $phone, $email, $address1, $address2, $state, $pincode, $hashed_password, $hire_date, $terminate_date, $id);
            } else {
                $stmt = $conn->prepare("UPDATE met_employees SET name = ?, phone = ?, email = ?, address1 = ?, address2 = ?, state = ?, pincode = ?, hire_date = ?, terminate_date = ? WHERE id = ?");
                $stmt->bind_param("sssssssssi", $name, $phone, $email, $address1, $address2, $state, $pincode, $hire_date, $terminate_date, $id);
            }

            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Employee updated successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update employee: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'All required employee fields and ID must be provided for update.']);
        }
        break;

    case 'deleteEmployee':
        $id = $_POST['id'] ?? '';
        if ($id) {
            $stmt = $conn->prepare("DELETE FROM met_employees WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Employee terminated successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to terminate employee: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Employee ID is required for termination.']);
        }
        break;

    case 'sendQuotationEmail':
        $name = $_POST['name'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $email = $_POST['email'] ?? '';
        $productId = $_POST['productId'] ?? '';
        $productName = $_POST['product_name'] ?? '';
        $productPrice = $_POST['product_price'] ?? '';
        $productDescription = $_POST['product_description'] ?? '';
        $message = $_POST['message'] ?? '';

        // Save quotation to database
        $stmt = $conn->prepare("INSERT INTO met_quotations (name, phone, email, product_id, product_name, product_price, product_description, message) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $productId_int = (int)$productId;
        $productPrice_double = (double)$productPrice;
        $stmt->bind_param("sssisdss", $name, $phone, $email, $productId_int, $productName, $productPrice_double, $productDescription, $message);
        if (!$stmt->execute()) {
            echo json_encode(['success' => false, 'message' => 'Failed to save quotation to database: ' . $stmt->error]);
            $stmt->close();
            exit();
        }
        $stmt->close();

        // --- SMTP Configuration ---
        // **IMPORTANT**: Replace with your Gmail credentials.
        $smtpUsername = 'salmanprojects16@gmail.com'; // <-- REPLACE WITH YOUR GMAIL EMAIL
        $smtpPassword = 'gzkn fqhf vumi ylws';      // <-- REPLACE WITH YOUR GOOGLE APP PASSWORD
        $adminEmail = 'salmanprojects16@gmail.com'; // <-- REPLACE WITH THE EMAIL THAT RECEIVES QUOTATIONS

        $mail = new PHPMailer(true);

        try {
            //Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $smtpUsername;
            $mail->Password   = $smtpPassword;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;

            //Recipients
            $mail->setFrom($smtpUsername, 'Metropolitan Studio Quotations');
            $mail->addAddress($adminEmail); // Add a recipient
            $mail->addReplyTo($email, $name);

            // Content
            $mail->isHTML(true); // Set email format to HTML
            $mail->Subject = 'New Quotation Request for Product: ' . $productName;
            $mail->Body    = "<h2 style=\"color: #333;\">New Quotation Request</h2><p>A new quotation request has been submitted with the following details:</p><table cellpadding=\"5\" cellspacing=\"0\" style=\"border-collapse: collapse; width: 100%;\"><tr style=\"background-color: #f2f2f2;\"><td style=\"border: 1px solid #ddd; padding: 8px;\"><strong>Customer Name:</strong></td><td style=\"border: 1px solid #ddd; padding: 8px;\">" . htmlspecialchars($name) . "</td></tr><tr><td style=\"border: 1px solid #ddd; padding: 8px;\"><strong>Phone Number:</strong></td><td style=\"border: 1px solid #ddd; padding: 8px;\">" . htmlspecialchars($phone) . "</td></tr><tr style=\"background-color: #f2f2f2;\"><td style=\"border: 1px solid #ddd; padding: 8px;\"><strong>Email:</strong></td><td style=\"border: 1px solid #ddd; padding: 8px;\">" . htmlspecialchars($email) . "</td></tr></table><h3 style=\"color: #333; margin-top: 20px;\">Product Details</h3><table cellpadding=\"5\" cellspacing=\"0\" style=\"border-collapse: collapse; width: 100%;\"><tr style=\"background-color: #f2f2f2;\"><td style=\"border: 1px solid #ddd; padding: 8px;\"><strong>Product ID:</strong></td><td style=\"border: 1px solid #ddd; padding: 8px;\">" . htmlspecialchars($productId) . "</td></tr><tr><td style=\"border: 1px solid #ddd; padding: 8px;\"><strong>Product Name:</strong></td><td style=\"border: 1px solid #ddd; padding: 8px;\">" . htmlspecialchars($productName) . "</td></tr><tr style=\"background-color: #f2f2f2;\"><td style=\"border: 1px solid #ddd; padding: 8px;\"><strong>Price:</strong></td><td style=\"border: 1px solid #ddd; padding: 8px;\">" . htmlspecialchars($productPrice) . "</td></tr><tr><td style=\"border: 1px solid #ddd; padding: 8px;\"><strong>Description:</strong></td><td style=\"border: 1px solid #ddd; padding: 8px;\">" . nl2br(htmlspecialchars($productDescription)) . "</td></tr></table><h3 style=\"color: #333; margin-top: 20px;\">Additional Message</h3><p style=\"border: 1px solid #ddd; padding: 8px; background-color: #f9f9f9;\">" . (empty($message) ? 'N/A' : nl2br(htmlspecialchars($message))) . "</p>";
            $mail->AltBody = 'A new quotation request has been submitted. Please view the HTML version of this email to see the details.';

            $mail->send();
            echo json_encode(['success' => true, 'message' => 'Quotation request sent successfully.']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => "Message could not be sent. Mailer Error: {$e->getMessage()}"]);
        }
        break;

    // --- Client Management Actions ---
    case 'addClient':
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $company = $_POST['company'] ?? null;
        $phone = $_POST['phone'] ?? null;

        if ($name && $email && $password) {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("INSERT INTO met_clients (name, email, password, company, phone) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $name, $email, $hashed_password, $company, $phone);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Client added successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add client: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'All required client fields must be provided.']);
        }
        break;

    case 'updateClient':
        $id = $_POST['id'] ?? '';
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $company = $_POST['company'] ?? null;
        $phone = $_POST['phone'] ?? null;

        if ($id && $name && $email) {
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $conn->prepare("UPDATE met_clients SET name = ?, email = ?, password = ?, company = ?, phone = ? WHERE id = ?");
                $stmt->bind_param("sssssi", $name, $email, $hashed_password, $company, $phone, $id);
            } else {
                $stmt = $conn->prepare("UPDATE met_clients SET name = ?, email = ?, company = ?, phone = ? WHERE id = ?");
                $stmt->bind_param("ssssi", $name, $email, $company, $phone, $id);
            }
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Client updated successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update client: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'All required client fields and ID must be provided for update.']);
        }
        break;

    case 'deleteClient':
        $id = $_POST['id'] ?? '';
        if ($id) {
            $stmt = $conn->prepare("DELETE FROM met_clients WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Client deleted successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete client: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Client ID is required for deletion.']);
        }
        break;

    case 'getClients':
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $clients_per_page = 10;
        $offset = ($page - 1) * $clients_per_page;

        $total_clients_query = $conn->query("SELECT COUNT(*) as total FROM met_clients");
        $total_clients = $total_clients_query->fetch_assoc()['total'];
        $total_pages = ceil($total_clients / $clients_per_page);

        $stmt = $conn->prepare("SELECT id, name, email, phone, company FROM met_clients LIMIT ? OFFSET ?");
        $stmt->bind_param("ii", $clients_per_page, $offset);
        $stmt->execute();
        $result = $stmt->get_result();

        $clients = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $clients[] = $row;
            }
        }

        echo json_encode([
            'success' => true, 
            'clients' => $clients,
            'pagination' => [
                'page' => $page,
                'total_pages' => $total_pages,
                'total_clients' => (int)$total_clients
            ]
        ]);
        $stmt->close();
        break;

    case 'getClientById':
        $id = $_GET['id'] ?? '';
        if ($id) {
            $stmt = $conn->prepare("SELECT id, name, email, phone, company FROM met_clients WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $client = $result->fetch_assoc();

            if ($client) {
                echo json_encode(['success' => true, 'client' => $client]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Client not found.']);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Client ID is required.']);
        }
        break;

    // --- Project Management Actions ---
    case 'addProject':
        $project_name = $_POST['project_name'] ?? '';
        $project_description = $_POST['project_description'] ?? null;
        $client_id = $_POST['client_id'] ?? '';
        $employee_id = $_POST['employee_id'] ?? null;
        $status = $_POST['status'] ?? 'Not Started';
        $progress = $_POST['progress'] ?? 0;
        $start_date = $_POST['start_date'] ?? null;
        $end_date = $_POST['end_date'] ?? null;

        // Convert empty strings to null for optional fields
        $project_description = empty($project_description) ? null : $project_description;
        $employee_id = empty($employee_id) ? null : (int)$employee_id; // Cast to int if not empty
        $start_date = empty($start_date) ? null : $start_date;
        $end_date = empty($end_date) ? null : $end_date;

        if ($project_name && $client_id) {
            $client_id_int = (int)$client_id;
            $progress_int = (int)$progress;
            $employee_id_for_bind = ($employee_id === null || $employee_id === '') ? null : (int)$employee_id; // Handle null for employee_id
            $stmt = $conn->prepare("INSERT INTO met_projects (project_name, project_description, client_id, employee_id, status, progress, start_date, end_date) VALUES (?, NULLIF(?, ''), ?, NULLIF(?, ''), ?, ?, NULLIF(?, ''), NULLIF(?, ''))");
            $project_description_for_bind = ($project_description === null) ? '' : $project_description;
            $employee_id_for_bind = ($employee_id === null) ? '' : (string)$employee_id; // Cast to string for binding
            $start_date_for_bind = ($start_date === null) ? '' : $start_date;
            $end_date_for_bind = ($end_date === null) ? '' : $end_date;
            $stmt->bind_param("sssisiss", $project_name, $project_description_for_bind, $client_id_int, $employee_id_for_bind, $status, $progress_int, $start_date_for_bind, $end_date_for_bind);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Project added successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add project: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Project name and client are required.']);
        }
        break;

    case 'updateProject':
        $id = $_POST['id'] ?? '';
        $project_name = $_POST['project_name'] ?? '';
        $project_description = $_POST['project_description'] ?? null;
        $client_id = $_POST['client_id'] ?? '';
        $employee_id = $_POST['employee_id'] ?? null;
        $status = $_POST['status'] ?? 'Not Started';
        $progress = $_POST['progress'] ?? 0;
        $start_date = $_POST['start_date'] ?? null;
        $end_date = $_POST['end_date'] ?? null;

        // Convert empty strings to null for optional fields
        $project_description = empty($project_description) ? null : $project_description;
        $employee_id = empty($employee_id) ? null : (int)$employee_id; // Cast to int if not empty
        $start_date = empty($start_date) ? null : $start_date;
        $end_date = empty($end_date) ? null : $end_date;

        if ($id && $project_name && $client_id) {
            $stmt = $conn->prepare("UPDATE met_projects SET project_name = ?, project_description = NULLIF(?, ''), client_id = ?, employee_id = NULLIF(?, ''), status = ?, progress = ?, start_date = NULLIF(?, ''), end_date = NULLIF(?, '') WHERE id = ?");
            $client_id_int = (int)$client_id;
            $progress_int = (int)$progress;
            $id_int = (int)$id;

            $project_description_for_bind = ($project_description === null) ? '' : $project_description;
            $employee_id_for_bind = ($employee_id === null) ? '' : (string)$employee_id; // Cast to string for binding
            $start_date_for_bind = ($start_date === null) ? '' : $start_date;
            $end_date_for_bind = ($end_date === null) ? '' : $end_date;

            $stmt->bind_param("sssisissi", $project_name, $project_description_for_bind, $client_id_int, $employee_id_for_bind, $status, $progress_int, $start_date_for_bind, $end_date_for_bind, $id_int);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Project updated successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update project: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Project ID, name, and client are required for update.']);
        }
        break;

    case 'deleteProject':
        $id = $_POST['id'] ?? '';
        if ($id) {
            $stmt = $conn->prepare("DELETE FROM met_projects WHERE id = ?");
            if ($stmt === false) {
                echo json_encode(['success' => false, 'message' => 'Failed to prepare statement: ' . $conn->error]);
                exit();
            }
            $id_int = (int)$id;
            $stmt->bind_param("i", $id_int);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Project deleted successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete project: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Project ID is required for deletion.']);
        }
        break;

    case 'getProjects':
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $projects_per_page = 10;
        $offset = ($page - 1) * $projects_per_page;

        $total_projects_query = $conn->query("SELECT COUNT(*) as total FROM met_projects");
        $total_projects = $total_projects_query->fetch_assoc()['total'];
        $total_pages = ceil($total_projects / $projects_per_page);

        $sql = "SELECT p.*, c.name as client_name, e.name as employee_name FROM met_projects p JOIN met_clients c ON p.client_id = c.id LEFT JOIN met_employees e ON p.employee_id = e.id ORDER BY p.created_at DESC LIMIT ? OFFSET ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $projects_per_page, $offset);
        $stmt->execute();
        $result = $stmt->get_result();

        $projects = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $projects[] = $row;
            }
        }

        echo json_encode([
            'success' => true, 
            'projects' => $projects,
            'pagination' => [
                'page' => $page,
                'total_pages' => $total_pages,
                'total_projects' => (int)$total_projects
            ]
        ]);
        $stmt->close();
        break;

    case 'getProjectById':
        $id = $_GET['id'] ?? '';
        if ($id) {
            $sql = "SELECT p.*, c.name as client_name, e.name as employee_name FROM met_projects p JOIN met_clients c ON p.client_id = c.id LEFT JOIN met_employees e ON p.employee_id = e.id WHERE p.id = ?";
            $stmt = $conn->prepare($sql);
            if ($stmt === false) {
                echo json_encode(['success' => false, 'message' => 'Failed to prepare statement: ' . $conn->error]);
                exit();
            }
            $id_int = (int)$id;
            $stmt->bind_param("i", $id_int);
            $stmt->execute();
            $result = $stmt->get_result();
            $project = $result->fetch_assoc();

            if ($project) {
                echo json_encode(['success' => true, 'project' => $project]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Project not found.']);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Project ID is required.']);
        }
        break;

    case 'updateProjectStatus':
        $id = $_POST['id'] ?? '';
        $status = $_POST['status'] ?? '';
        $progress = $_POST['progress'] ?? '';

        if ($id && $status && $progress !== '') {
            $stmt = $conn->prepare("UPDATE met_projects SET status = ?, progress = ? WHERE id = ?");
            if ($stmt === false) {
                echo json_encode(['success' => false, 'message' => 'Failed to prepare statement: ' . $conn->error]);
                exit();
            }
            $progress_int = (int)$progress;
            $id_int = (int)$id;
            $stmt->bind_param("sii", $status, $progress_int, $id_int);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Project status updated successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update project status: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Project ID, status, and progress are required.']);
        }
        break;

    case 'getEmployeeProjects':
        $employee_id = $_GET['employee_id'] ?? '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $projects_per_page = 10;
        $offset = ($page - 1) * $projects_per_page;

        if ($employee_id) {
            $employee_id_int = (int)$employee_id;

            $total_projects_query = $conn->prepare("SELECT COUNT(*) as total FROM met_projects WHERE employee_id = ?");
            if ($total_projects_query === false) {
                echo json_encode(['success' => false, 'message' => 'Failed to prepare total projects query: ' . $conn->error]);
                exit();
            }
            $total_projects_query->bind_param("i", $employee_id_int);
            if (!$total_projects_query->execute()) {
                echo json_encode(['success' => false, 'message' => 'Failed to execute total projects query: ' . $total_projects_query->error]);
                exit();
            }
            $total_projects_result = $total_projects_query->get_result();
            $total_projects_row = $total_projects_result->fetch_assoc();
            $total_projects = $total_projects_row ? (int)$total_projects_row['total'] : 0;
            $total_pages = ceil($total_projects / $projects_per_page);
            $total_projects_query->close();

            $sql = "SELECT p.*, c.name as client_name FROM met_projects p JOIN met_clients c ON p.client_id = c.id WHERE p.employee_id = ? ORDER BY p.created_at DESC LIMIT ? OFFSET ?";
            $stmt = $conn->prepare($sql);
            if ($stmt === false) {
                echo json_encode(['success' => false, 'message' => 'Failed to prepare projects query: ' . $conn->error]);
                exit();
            }
            $bind_projects_per_page = $projects_per_page;
            $bind_offset = $offset;
            $stmt->bind_param("iii", $employee_id_int, $bind_projects_per_page, $bind_offset);
            if (!$stmt->execute()) {
                echo json_encode(['success' => false, 'message' => 'Failed to execute projects query: ' . $stmt->error]);
                exit();
            }
            $result = $stmt->get_result();

            $projects = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $projects[] = $row;
                }
            }

            echo json_encode([
                'success' => true, 
                'projects' => $projects,
                'pagination' => [
                    'page' => $page,
                    'total_pages' => $total_pages,
                    'total_projects' => (int)$total_projects
                ]
            ]);
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Employee ID is required.']);
        }
        break;

    case 'getClientProjects':
        $client_id = $_GET['client_id'] ?? '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $projects_per_page = 10;
        $offset = ($page - 1) * $projects_per_page;

        if ($client_id) {
            $client_id_int = (int)$client_id;

            $total_projects_query = $conn->prepare("SELECT COUNT(*) as total FROM met_projects WHERE client_id = ?");
            if ($total_projects_query === false) {
                echo json_encode(['success' => false, 'message' => 'Failed to prepare total projects query: ' . $conn->error]);
                exit();
            }
            $total_projects_query->bind_param("i", $client_id_int);
            if (!$total_projects_query->execute()) {
                echo json_encode(['success' => false, 'message' => 'Failed to execute total projects query: ' . $total_projects_query->error]);
                exit();
            }
            $total_projects_result = $total_projects_query->get_result();
            $total_projects_row = $total_projects_result->fetch_assoc();
            $total_projects = $total_projects_row ? (int)$total_projects_row['total'] : 0;
            $total_pages = ceil($total_projects / $projects_per_page);
            $total_projects_query->close();

            $sql = "SELECT p.*, e.name as employee_name FROM met_projects p LEFT JOIN met_employees e ON p.employee_id = e.id WHERE p.client_id = ? ORDER BY p.created_at DESC LIMIT ? OFFSET ?";
            $stmt = $conn->prepare($sql);
            if ($stmt === false) {
                echo json_encode(['success' => false, 'message' => 'Failed to prepare projects query: ' . $conn->error]);
                exit();
            }
            $bind_projects_per_page = $projects_per_page;
            $bind_offset = $offset;
            $stmt->bind_param("iii", $client_id_int, $bind_projects_per_page, $bind_offset);
            if (!$stmt->execute()) {
                echo json_encode(['success' => false, 'message' => 'Failed to execute projects query: ' . $stmt->error]);
                exit();
            }
            $result = $stmt->get_result();

            $projects = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $projects[] = $row;
                }
            }

            echo json_encode([
                'success' => true, 
                'projects' => $projects,
                'pagination' => [
                    'page' => $page,
                    'total_pages' => $total_pages,
                    'total_projects' => (int)$total_projects
                ]
            ]);
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Client ID is required.']);
        }
        break;

    

    

    case 'getClientQuotations':
        $client_email = $_GET['client_email'] ?? '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $quotations_per_page = 10;
        $offset = ($page - 1) * $quotations_per_page;

        if ($client_email) {
            $total_quotations_query = $conn->prepare("SELECT COUNT(*) as total FROM met_quotations WHERE email = ?");
            $total_quotations_query->bind_param("s", $client_email);
            $total_quotations_query->execute();
            $total_quotations = $total_quotations_query->get_result()->fetch_assoc()['total'];
            $total_quotations_query->close();

            $sql = "SELECT * FROM met_quotations WHERE email = ? ORDER BY created_at DESC LIMIT ? OFFSET ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sii", $client_email, $quotations_per_page, $offset);
            $stmt->execute();
            $result = $stmt->get_result();

            $quotations = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $quotations[] = $row;
                }
            }
            $stmt->close();

            echo json_encode([
                'success' => true, 
                'quotations' => $quotations,
                'pagination' => [
                    'page' => $page,
                    'total_pages' => ceil($total_quotations / $quotations_per_page),
                    'total_quotations' => (int)$total_quotations
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Client email is required.']);
        }
        break;

    case 'getQuotations':
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $quotations_per_page = 10;
        $offset = ($page - 1) * $quotations_per_page;

        $total_quotations_query = $conn->query("SELECT COUNT(*) as total FROM met_quotations");
        $total_quotations = $total_quotations_query->fetch_assoc()['total'];
        $total_pages = ceil($total_quotations / $quotations_per_page);

        $sql = "SELECT mq.*, mc.name, mc.email FROM met_quotations mq JOIN met_clients mc ON mq.email = mc.email ORDER BY mq.created_at DESC LIMIT ? OFFSET ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $quotations_per_page, $offset);
        $stmt->execute();
        $result = $stmt->get_result();

        $quotations = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $quotations[] = $row;
            }
        }
        $stmt->close();

        echo json_encode([
            'success' => true, 
            'quotations' => $quotations,
            'pagination' => [
                'page' => $page,
                'total_pages' => $total_pages,
                'total_quotations' => (int)$total_quotations
            ]
        ]);
        break;

    case 'updateQuotationStatus':
        $id = $_POST['id'] ?? '';
        $status = $_POST['status'] ?? '';

        if ($id && $status) {
            $id_int = (int)$id;
            $status_val = $status; // Assign to a new variable
            $stmt = $conn->prepare("UPDATE met_quotations SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $status_val, $id_int);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Quotation status updated successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update quotation status: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Quotation ID and status are required.']);
        }
        break;

    case 'deleteQuotation':
        $id = $_POST['id'] ?? '';
        if ($id) {
            $id_int = (int)$id;
            $stmt = $conn->prepare("DELETE FROM met_quotations WHERE id = ?");
            $stmt->bind_param("i", $id_int);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Quotation deleted successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete quotation: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Quotation ID is required for deletion.']);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action.']);
        break;
}

