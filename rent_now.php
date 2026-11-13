<?php
session_start();

/* =========================================================
   LANGUAGE PERSISTENCE
   Keep the language selected in the renter/lender dashboard
   across all pages, including rent_now.php.
   Supported languages: English, Kannada, Hindi.
   ========================================================= */
$supported_languages = ['en', 'kn', 'hi'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $supported_languages, true)) {
    $_SESSION['lang'] = $_GET['lang'];
}

if (!isset($_SESSION['lang']) || !in_array($_SESSION['lang'], $supported_languages, true)) {
    $_SESSION['lang'] = 'en';
}

require_once 'includes/config.php';
require_once 'includes/lang.php';

/* =========================================================
   HELPER TRANSLATION FUNCTION WITH FALLBACK DICTIONARY
   ========================================================= */
if (!function_exists('lang_text')) {
    function lang_text($key, $default = '') {
        if (function_exists('__')) {
            $translated = __($key);
            if ($translated !== $key && !empty($translated)) {
                return $translated;
            }
        }
        $lang = $_SESSION['lang'] ?? 'en';
        $dict = [
            'kn' => [
                'sec_order_summary' => 'ಆರ್ಡರ್ ವಿವರಣೆ',
                'lbl_price_per_day' => 'ಪ್ರತಿ ದಿನದ ವೆಚ್ಚ',
                'lbl_total_rent' => 'ಒಟ್ಟು ಬಾಡಿಗೆ',
                'lbl_advance_deposit' => 'ಮುಂಗಡ / ಭದ್ರತಾ ಠೇವಣಿ',
                'lbl_remaining_cod' => 'ಉಳಿದ COD ಪಾವತಿ',
                'msg_not_charged_now' => 'ನಿಮ್ಮಿಂದ ಈಗ ಹಣ ಪಡೆಯಲಾಗುವುದಿಲ್ಲ',
                'btn_confirm_booking' => 'ಬುಕಿಂಗ್ ಖಚಿತಪಡಿಸಿ',
                'btn_cancel' => 'ರದ್ದುಗೊಳಿಸಿ',
                'msg_cod_only' => 'ನಗದು / COD ಪಾವತಿ ಮಾತ್ರ ಲಭ್ಯವಿದೆ.',
                'lbl_advance_payment' => 'ಮುಂಗಡ ಪಾವತಿ',
                'lbl_advance_desc' => 'ಸಾಲ ನೀಡುವವರು ನಿಗದಿಪಡಿಸಿದ ಭದ್ರತಾ ಠೇವಣಿ',
                'lbl_remaining_payment' => 'ಉಳಿದ ಪಾವತಿ',
                'lbl_remaining_desc' => 'ಒಟ್ಟು ಬಾಡಿಗೆಯಿಂದ ಮುಂಗಡ ಕಡಿತಗೊಳಿಸಿದ ಮೊತ್ತ',
                'lbl_total_rental_duration' => 'ಒಟ್ಟು ಬಾಡಿಗೆ ಅವಧಿ',
                'lbl_min_required' => 'ಕನಿಷ್ಠ ಅಗತ್ಯವಿದೆ',
                'lbl_max_allowed' => 'ಗರಿಷ್ಠ ಅನುಮತಿಸಲಾಗಿದೆ',
                'lbl_state' => 'ರಾಜ್ಯ',
                'lbl_district' => 'ಜಿಲ್ಲೆ',
                'lbl_area_taluk' => 'ಪ್ರದೇಶ / ತಾಲೂಕು',
                'lbl_pin_code' => 'ಪಿನ್ ಕೋಡ್',
                'lbl_day' => 'ದಿನ',
                'lbl_days' => 'ದಿನಗಳು',
                'lbl_unit' => 'ಯೂನಿಟ್',
                'lbl_units' => 'ಯೂನಿಟ್‌ಗಳು',
                'lbl_terms_conditions' => 'ನಿಯಮಗಳು ಮತ್ತು ಷರತ್ತುಗಳು',
                'lbl_full_address' => 'ಪೂರ್ಣ ವಿಳಾಸ'
            ],
            'hi' => [
                'sec_order_summary' => 'ऑर्डर सारांश',
                'lbl_price_per_day' => 'प्रति दिन मूल्य',
                'lbl_total_rent' => 'कुल किराया',
                'lbl_advance_deposit' => 'अग्रिम / सुरक्षा जमा',
                'lbl_remaining_cod' => 'शेष COD',
                'msg_not_charged_now' => 'आपसे अभी शुल्क नहीं लिया जाएगा',
                'btn_confirm_booking' => 'बुकिंग की पुष्टि करें',
                'btn_cancel' => 'रद्द करें',
                'msg_cod_only' => 'केवल नकद / COD भुगतान उपलब्ध है।',
                'lbl_advance_payment' => 'अग्रिम भुगतान',
                'lbl_advance_desc' => 'मालिक द्वारा निर्धारित सुरक्षा जमा',
                'lbl_remaining_payment' => 'शेष भुगतान',
                'lbl_remaining_desc' => 'कुल किराए में से अग्रिम घटाकर',
                'lbl_total_rental_duration' => 'कुल किराए की अवधि',
                'lbl_min_required' => 'न्यूनतम आवश्यकता',
                'lbl_max_allowed' => 'अधिकतम अनुमति',
                'lbl_state' => 'राज्य',
                'lbl_district' => 'ज़िला',
                'lbl_area_taluk' => 'क्षेत्र / तालुका',
                'lbl_pin_code' => 'पिन कोड',
                'lbl_day' => 'दिन',
                'lbl_days' => 'दिन',
                'lbl_unit' => 'यूनिट',
                'lbl_units' => 'यूनिट',
                'lbl_terms_conditions' => 'नियम और शर्तें',
                'lbl_full_address' => 'पूरा पता'
            ]
        ];
        return $dict[$lang][$key] ?? $default;
    }
}

/* =========================================================
   1. RENTER VALIDATION
   ========================================================= */
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'renter') {
    header("Location: login.php");
    exit();
}

$renter_id = intval($_SESSION['user_id']);
$equipment_id = 0;
if (isset($_GET['equipment_id'])) {
    $equipment_id = intval($_GET['equipment_id']);
} elseif (isset($_GET['id'])) {
    $equipment_id = intval($_GET['id']);
}

if ($equipment_id <= 0) {
    header("Location: categories.php");
    exit();
}

/* =========================================================
   2. FETCH EQUIPMENT DETAILS
   ========================================================= */
$sql = "
    SELECT 
        e.*,
        u.full_name AS lender_name,
        u.phone AS lender_phone
    FROM equipment e
    INNER JOIN users u ON e.lender_id = u.user_id
    WHERE e.equipment_id = ?
      AND e.status = 'Available'
    LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Database error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $equipment_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$equipment = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$equipment) {
    echo "<script>
        alert('Equipment not found or is not available.');
        window.location.href='categories.php';
    </script>";
    exit();
}

/* =========================================================
   3. GET DATABASE VALUES
   ========================================================= */
$price_per_day = isset($equipment['price_per_day']) ? floatval($equipment['price_per_day']) : 0;
$security_deposit = isset($equipment['security_deposit']) ? floatval($equipment['security_deposit']) : 0;
$total_quantity = isset($equipment['total_quantity']) ? max(1, intval($equipment['total_quantity'])) : 1;

if (isset($equipment['min_rental_days'])) {
    $min_booking_days = intval($equipment['min_rental_days']);
} elseif (isset($equipment['min_booking_days'])) {
    $min_booking_days = intval($equipment['min_booking_days']);
} else {
    $min_booking_days = 1;
}

if (isset($equipment['max_rental_days'])) {
    $max_booking_days = intval($equipment['max_rental_days']);
} elseif (isset($equipment['max_booking_days'])) {
    $max_booking_days = intval($equipment['max_booking_days']);
} else {
    $max_booking_days = 30;
}

$min_booking_days = max(1, $min_booking_days);
$max_booking_days = max($min_booking_days, $max_booking_days);

/* =========================================================
   4. EQUIPMENT IMAGE
   ========================================================= */
$equipment_image_path = 'assets/img/default.png';

if (!empty($equipment['image'])) {
    $database_image = trim($equipment['image']);
    if (file_exists('uploads/' . $database_image)) {
        $equipment_image_path = 'uploads/' . $database_image;
    } elseif (file_exists($database_image)) {
        $equipment_image_path = $database_image;
    } elseif (file_exists('assets/img/' . $database_image)) {
        $equipment_image_path = 'assets/img/' . $database_image;
    }
}

/* =========================================================
   5. FETCH RENTER DETAILS
   ========================================================= */
$user_sql = "
    SELECT full_name, email, phone, address
    FROM users
    WHERE user_id = ?
    LIMIT 1
";

$stmt_user = mysqli_prepare($conn, $user_sql);
mysqli_stmt_bind_param($stmt_user, "i", $renter_id);
mysqli_stmt_execute($stmt_user);

$user_result = mysqli_stmt_get_result($stmt_user);
$renter_user = mysqli_fetch_assoc($user_result);
mysqli_stmt_close($stmt_user);

$renter_display_name = !empty($renter_user['full_name']) ? $renter_user['full_name'] : 'Renter';
$error_msg = "";
$success_msg = "";
$success_request_code = "";
$success_booking_id = 0;

/* =========================================================
   6. FORM SUBMISSION
   ========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $start_date = trim($_POST['start_date'] ?? '');
    $end_date = trim($_POST['end_date'] ?? '');
    $quantity = intval($_POST['quantity'] ?? 1);
    $phone_number = trim($_POST['phone_number'] ?? '');
    $id_number = trim($_POST['id_number'] ?? '');
    $use_registered_address = isset($_POST['use_registered_address']);
    $terms_accepted = isset($_POST['terms']) && $_POST['terms'] === '1';

    if (!$terms_accepted) {
        $error_msg = "Please agree to the Terms and Conditions before confirming the booking.";
    }

    if ($error_msg === '' && $use_registered_address) {
        $delivery_address = trim($renter_user['address'] ?? '');
        if ($delivery_address === '') {
            $error_msg = "Your registered address is not available. Please enter a delivery address.";
        }
    } elseif ($error_msg === '') {
        $state = trim($_POST['address_state'] ?? '');
        $district = trim($_POST['address_district'] ?? '');
        $taluk = trim($_POST['address_taluk'] ?? '');
        $street = trim($_POST['address_full'] ?? '');
        $pincode = trim($_POST['address_pincode'] ?? '');

        if ($state === '' || $district === '' || $taluk === '' || $street === '' || $pincode === '') {
            $error_msg = "Please complete all delivery address fields.";
        } else {
            $delivery_address = "State: " . $state . ", District: " . $district . ", Area/Taluk: " . $taluk . ", Address: " . $street . ", PIN: " . $pincode;
        }
    }

    $today = date('Y-m-d');

    if ($error_msg === '') {
        if (empty($start_date) || empty($end_date) || empty($phone_number) || empty($id_number)) {
            $error_msg = "Please fill all required fields.";
        } elseif ($start_date < $today) {
            $error_msg = "Rental start date cannot be in the past.";
        } elseif ($end_date < $start_date) {
            $error_msg = "End date cannot be before start date.";
        } elseif ($quantity < 1) {
            $error_msg = "Quantity must be at least 1.";
        } else {
            try {
                $datetime1 = new DateTime($start_date);
                $datetime2 = new DateTime($end_date);
                $interval = $datetime1->diff($datetime2);
                $total_days = $interval->days + 1;
            } catch (Exception $e) {
                $total_days = 0;
            }

            if ($total_days < $min_booking_days) {
                $error_msg = "Rental duration must be at least " . $min_booking_days . " days.";
            } elseif ($total_days > $max_booking_days) {
                $error_msg = "Rental duration cannot exceed " . $max_booking_days . " days.";
            } else {
                $check_sql = "
                    SELECT COALESCE(SUM(quantity), 0) AS booked_quantity
                    FROM bookings
                    WHERE equipment_id = ?
                      AND status IN ('Pending', 'Accepted', 'Delivered')
                      AND NOT (end_date < ? OR start_date > ?)
                ";

                $check_avail = mysqli_prepare($conn, $check_sql);
                mysqli_stmt_bind_param($check_avail, "iss", $equipment_id, $start_date, $end_date);
                mysqli_stmt_execute($check_avail);
                $check_result = mysqli_stmt_get_result($check_avail);
                $check_data = mysqli_fetch_assoc($check_result);
                mysqli_stmt_close($check_avail);

                $booked_quantity = intval($check_data['booked_quantity'] ?? 0);
                $available_quantity = max(0, $total_quantity - $booked_quantity);

                if ($quantity > $available_quantity) {
                    $error_msg = "Only " . $available_quantity . " unit(s) are available for the selected dates.";
                } else {
                    if (!isset($_FILES['id_proof_doc']) || $_FILES['id_proof_doc']['error'] === UPLOAD_ERR_NO_FILE) {
                        $error_msg = "Please upload your identity proof.";
                    } else {
                        $file = $_FILES['id_proof_doc'];
                        $max_size = 5 * 1024 * 1024;
                        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];

                        $finfo = finfo_open(FILEINFO_MIME_TYPE);
                        $mime_type = finfo_file($finfo, $file['tmp_name']);
                        finfo_close($finfo);

                        if ($file['size'] > $max_size) {
                            $error_msg = "Identity document must be 5 MB or smaller.";
                        } elseif (!in_array($mime_type, $allowed_types, true)) {
                            $error_msg = "Invalid identity document format.";
                        } else {
                            $upload_dir = 'uploads/id_proofs/';
                            if (!is_dir($upload_dir)) {
                                mkdir($upload_dir, 0755, true);
                            }

                            $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                            $secure_filename = 'ID_' . $renter_id . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $file_ext;
                            $destination = $upload_dir . $secure_filename;

                            if (move_uploaded_file($file['tmp_name'], $destination)) {
                                $total_rent = $price_per_day * $total_days * $quantity;
                                $advance_amount = $security_deposit;
                                $remaining_cod = max(0, $total_rent - $advance_amount);
                                $request_code = 'REQ-' . strtoupper(substr(uniqid(), -6));

                                $insert_sql = "
                                    INSERT INTO bookings
                                    (
                                        request_code, renter_id, equipment_id, start_date, end_date,
                                        total_days, quantity, total_amount, advance_amount, remaining_cod,
                                        phone_number, id_number, id_proof_doc, delivery_address, status, created_at
                                    )
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', NOW())
                                ";

                                $insert_stmt = mysqli_prepare($conn, $insert_sql);
                                if (!$insert_stmt) {
                                    $error_msg = "Database error while preparing booking.";
                                } else {
                                    mysqli_stmt_bind_param(
                                        $insert_stmt,
                                        "siissiidddssss",
                                        $request_code, $renter_id, $equipment_id, $start_date, $end_date,
                                        $total_days, $quantity, $total_rent, $advance_amount, $remaining_cod,
                                        $phone_number, $id_number, $secure_filename, $delivery_address
                                    );

                                    if (mysqli_stmt_execute($insert_stmt)) {
                                        $booking_id = mysqli_insert_id($conn);
                                        mysqli_stmt_close($insert_stmt);

                                        /* -----------------------------------------
                                           SEND REQUEST TO THE LENDER
                                           ----------------------------------------- */
                                        $lender_id = intval($equipment['lender_id'] ?? 0);

                                        if ($lender_id > 0) {
                                            $notification_title = 'New Rental Request';
                                            $notification_message =
                                                $renter_display_name .
                                                ' has sent a rental request for ' .
                                                ($equipment['title'] ?? 'your equipment') .
                                                '. Request Code: ' . $request_code . '.';

                                            $notification_stmt = mysqli_prepare(
                                                $conn,
                                                "INSERT INTO notifications (user_id, title, message, is_read) VALUES (?, ?, ?, 0)"
                                            );

                                            if ($notification_stmt) {
                                                mysqli_stmt_bind_param(
                                                    $notification_stmt,
                                                    "iss",
                                                    $lender_id,
                                                    $notification_title,
                                                    $notification_message
                                                );
                                                mysqli_stmt_execute($notification_stmt);
                                                mysqli_stmt_close($notification_stmt);
                                            }
                                        }

                                        /* Keep the user on the booking page and show a success message here. */
                                        $success_booking_id = $booking_id;
                                        $success_request_code = $request_code;
                                        $success_msg = "Booking request submitted successfully! Your rental request has been sent to the lender.";

                                    } else {
                                        $db_error = mysqli_stmt_error($insert_stmt);
                                        mysqli_stmt_close($insert_stmt);

                                        /* Remove uploaded file if the booking could not be saved. */
                                        if (isset($destination) && is_file($destination)) {
                                            @unlink($destination);
                                        }

                                        $error_msg = "Booking could not be saved: " . $db_error;
                                    }
                                }
                            } else {
                                $error_msg = "Failed to upload identity document.";
                            }
                        }
                    }
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($_SESSION['lang'] ?? 'en'); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= __('book_equipment_title'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .top-navbar {
            height: 70px;
            background: #ffffff;
            border-bottom: 1px solid #dee2e6;
            position: fixed;
            top: 0;
            left: 250px;
            right: 0;
            z-index: 1030;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 25px;
        }

        .brand-logo {
            color: #2e7d32;
            font-weight: 700;
            font-size: 1.2rem;
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        .brand-logo small {
            font-size: 10px;
            color: #6c757d;
            letter-spacing: 0.5px;
            display: block;
            font-weight: 500;
        }

        .main-content {
            margin-left: 250px;
            margin-top: 70px;
            padding: 30px;
        }

        .card-custom {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            background: #ffffff;
        }

        .upload-box {
            border: 2px dashed #ced4da;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            background: #fafafa;
            cursor: pointer;
            transition: 0.2s;
        }

        .upload-box:hover {
            border-color: #2e7d32;
            background: #f4fbf4;
        }

        .btn-agro {
            background-color: #2e7d32;
            color: #fff;
            border: none;
            font-weight: 600;
            padding: 12px;
            border-radius: 8px;
        }

        .btn-agro:hover {
            background-color: #1b5e20;
            color: #fff;
        }

        .btn-agro:disabled {
            background-color: #9e9e9e;
            cursor: not-allowed;
        }

        .payment-box {
            border-radius: 10px;
            border: 1px solid #dee2e6;
            background: #f8f9fa;
            padding: 15px;
        }

        @media (max-width: 992px) {
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
        }
    

        /* Screenshot-matched renter interface theme: mint + warm cream */
        :root {
            --renter-ink: #173b2b;
            --renter-green: #236b45;
            --renter-green-dark: #155333;
            --renter-mint: #dcefe0;
            --renter-border: rgba(255,255,255,.88);
            --renter-shadow: 0 12px 30px rgba(37,82,52,.10);
        }
        html { min-height: 100%; }
        body {
            background: linear-gradient(125deg,#dcebd5 0%,#f4f0d9 48%,#dcebdc 100%) !important;
            color: var(--renter-ink) !important;
            min-height: 100vh;
        }
        .main-content { color: var(--renter-ink); }
        .top-nav-bar, .top-navbar, .details-container, .content-card,
        .card-custom, .payment-box, .spec-box, .detail-item, .meta-item,
        .info-pill, .review-item, .empty-state, .upload-box {
            background: rgba(255,255,255,.68) !important;
            border: 1px solid var(--renter-border) !important;
            box-shadow: var(--renter-shadow), inset 0 1px 0 rgba(255,255,255,.92) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 18px !important;
        }
        .top-nav-bar, .top-navbar {
            background: rgba(255,255,255,.62) !important;
        }
        .page-title, .page-header, .page-head h1, .equipment-title,
        .card-title, .card-title-custom, .lender-name, .details-container h1,
        .details-container h2, .details-container h3, .main-content h1,
        .main-content h2, .main-content h3, .main-content h4, .main-content h5 {
            color: #173b2b !important;
        }
        .page-subtitle, .breadcrumb-nav, .detail-label, .spec-label,
        .review-date, .text-muted { color: #668071 !important; }
        .detail-value, .spec-value, .meta-item span, .reviewer-name,
        .review-text, .equipment-title, .card-title-custom { color: #244b35 !important; }
        .detail-item, .spec-box, .meta-item, .info-pill {
            background: rgba(245,251,244,.72) !important;
            border-color: rgba(76,130,91,.13) !important;
        }
        input:not([type=checkbox]):not([type=radio]), select, textarea,
        .form-control, .form-select, .lang-select {
            background: rgba(255,255,255,.82) !important;
            border: 1px solid rgba(45,106,79,.18) !important;
            color: #244b35 !important;
            border-radius: 11px !important;
            box-shadow: none !important;
        }
        input:focus, select:focus, textarea:focus, .form-control:focus,
        .form-select:focus {
            border-color: #79b88b !important;
            box-shadow: 0 0 0 3px rgba(45,106,79,.12) !important;
        }
        .btn-agro, .btn-primary, .btn-success, .btn-rent-now,
        .top-nav-bar .btn-success, .top-navbar .btn-success {
            background: linear-gradient(135deg,#438b5c,#236b45) !important;
            border-color: transparent !important;
            color: #fff !important;
            border-radius: 11px !important;
            box-shadow: 0 6px 14px rgba(35,107,69,.16);
        }
        .btn-agro:hover, .btn-primary:hover, .btn-success:hover,
        .btn-rent-now:hover { background: #155333 !important; color:#fff !important; }
        .btn-back, .btn-outline-success {
            color: #236b45 !important;
            border-color: rgba(35,107,69,.35) !important;
            background: rgba(255,255,255,.7) !important;
            border-radius: 10px !important;
        }
        .btn-back:hover, .btn-outline-success:hover {
            color:#fff !important; background:#236b45 !important;
        }
        .top-banner {
            background: linear-gradient(115deg,#397c50,#1e5939) !important;
            color:#fff !important;
        }
        .img-preview-container, .equipment-image, .equipment-placeholder,
        .equipment-img, .card-img-container {
            background: rgba(236,247,235,.82) !important;
            border-color: rgba(45,106,79,.12) !important;
        }
        .action-footer {
            background: rgba(239,248,237,.78) !important;
            border-color: rgba(45,106,79,.12) !important;
        }
        .step.active .step-circle, .step.completed .step-circle {
            background: #398454 !important;
        }
        .step { background: transparent !important; }
        .stepper::before, .timeline-list::before { background: rgba(45,106,79,.20) !important; }
        .timeline-item.active::before { background:#398454 !important; }
        .upload-box:hover { border-color:#438b5c !important; background:rgba(232,247,234,.88) !important; }
        .price-highlight, .price-tag, .brand-logo { color:#236b45 !important; }
        .table, .table td, .table th { color:#244b35; }
        .table thead th { background:rgba(224,241,225,.8) !important; color:#214b32 !important; }
        .table tbody tr { background:rgba(255,255,255,.45); }
        .alert { border-radius:14px !important; }
        @media (max-width: 768px) {
            .main-content { padding:16px !important; }
            .content-card, .card-custom { border-radius:16px !important; }
        }

        /* Keep Rent Now aligned with the shared 250px renter sidebar.
           Sidebar owns the brand logo; navbar contains language/profile only. */
        .top-navbar {
            left: 250px !important;
            justify-content: flex-end !important;
        }
        .top-navbar > .brand-logo {
            display: none !important;
        }
        .main-content {
            margin-left: 250px !important;
        }

        @media (max-width: 768px) {
            .top-navbar {
                left: 0 !important;
                padding: 0 15px !important;
            }
            .main-content {
                margin-left: 0 !important;
                padding: 16px !important;
            }
        }

    </style>
</head>

<body>

<!-- =====================================================
     TOP NAVBAR
     ===================================================== -->
<nav class="top-navbar">
    <a href="renter_dashboard.php" class="brand-logo">
        <i class="fa-solid fa-tractor fa-lg me-2 text-success"></i>
        <div>
            AGRICULTURE
            <small><?= __('eq_rental_system'); ?></small>
        </div>
    </a>

    <div class="d-flex align-items-center gap-3">
        <div class="dropdown">
            <button class="btn btn-light btn-sm rounded-pill border dropdown-toggle px-3" type="button" data-bs-toggle="dropdown">
                <i class="fa-solid fa-globe me-1 text-muted"></i>
                <?php
                $lang = $_SESSION['lang'] ?? 'en';
                if ($lang === 'kn') echo 'Kannada (ಕನ್ನಡ)';
                elseif ($lang === 'hi') echo 'Hindi (हिन्दी)';
                else echo 'English';
                ?>
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item <?= ($_SESSION['lang'] ?? 'en') === 'en' ? 'active' : ''; ?>" href="rent_now.php?equipment_id=<?= (int)$equipment_id; ?>&lang=en">English</a></li>
                <li><a class="dropdown-item <?= ($_SESSION['lang'] ?? 'en') === 'kn' ? 'active' : ''; ?>" href="rent_now.php?equipment_id=<?= (int)$equipment_id; ?>&lang=kn">Kannada (ಕನ್ನಡ)</a></li>
                <li><a class="dropdown-item <?= ($_SESSION['lang'] ?? 'en') === 'hi' ? 'active' : ''; ?>" href="rent_now.php?equipment_id=<?= (int)$equipment_id; ?>&lang=hi">Hindi (हिन्दी)</a></li>
            </ul>
        </div>

        <a href="profile.php" class="d-flex align-items-center text-decoration-none border-start ps-3">
            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width:36px;height:36px;font-weight:bold;">
                <?= strtoupper(substr($renter_display_name, 0, 1)); ?>
            </div>
            <div>
                <span class="fw-bold d-block lh-1 text-dark" style="font-size:13px;"><?= htmlspecialchars($renter_display_name); ?></span>
                <small class="text-muted" style="font-size:11px;"><?= __('renter_role'); ?></small>
            </div>
        </a>
    </div>
</nav>

<!-- =====================================================
     COMMON RENTER SIDEBAR
     ===================================================== -->

<?php include 'renter_sidebar.php'; ?>

<!-- =====================================================
     MAIN CONTENT
     ===================================================== -->
<div class="main-content">
    <div class="container-fluid">

        <div class="text-muted small mb-2">
            <a href="renter_dashboard.php" class="text-decoration-none text-muted"><?= __('nav_dashboard'); ?></a>
            <i class="fa-solid fa-chevron-right mx-1" style="font-size:10px;"></i>
            <span class="text-dark fw-semibold"><?= __('book_equipment_title'); ?></span>
        </div>

        <h2 class="mb-1 text-success fw-bold"><?= __('book_equipment_title'); ?></h2>
        <p class="text-muted mb-4" style="font-size:14px;"><?= __('book_subtitle'); ?></p>

        <?php if (!empty($success_msg)): ?>
            <div class="alert alert-success border-success alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-start">
                    <i class="fa-solid fa-circle-check fa-lg me-2 mt-1"></i>
                    <div>
                        <div class="fw-bold"><?= htmlspecialchars($success_msg); ?></div>
                        <?php if (!empty($success_request_code)): ?>
                            <div class="small mt-1">Request Code: <strong><?= htmlspecialchars($success_request_code); ?></strong></div>
                        <?php endif; ?>
                        <div class="small mt-1">You can view this request anytime from <a href="my_bookings.php" class="fw-semibold text-success">My Bookings</a>.</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($error_msg)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($error_msg); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data" id="bookingForm">
            <div class="row">

                <!-- LEFT COLUMN -->
                <div class="col-lg-8">

                    <!-- EQUIPMENT -->
                    <div class="card card-custom p-4 mb-4">
                        <div class="row align-items-center">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <img src="<?= htmlspecialchars($equipment_image_path); ?>" alt="<?= htmlspecialchars($equipment['title']); ?>" class="img-fluid rounded border" style="height:140px;width:100%;object-fit:cover;">
                            </div>
                            <div class="col-md-8">
                                <h5 class="fw-bold mb-2"><?= htmlspecialchars($equipment['title']); ?></h5>
                                <p class="text-muted mb-2 small">
                                    <i class="fa-solid fa-tractor me-1"></i><?= __('lbl_category'); ?>: <?= htmlspecialchars($equipment['category'] ?? 'Agriculture'); ?>
                                    &nbsp; | &nbsp;
                                    <i class="fa-solid fa-user me-1"></i><?= __('lbl_owner'); ?>: <?= htmlspecialchars($equipment['lender_name']); ?>
                                </p>
                                <p class="text-muted mb-2 small">
                                    <i class="fa-solid fa-location-dot me-1"></i><?= htmlspecialchars($equipment['service_areas'] ?? $equipment['service_location'] ?? 'Location Available'); ?>
                                </p>
                                <h4 class="text-success fw-bold mb-0">
                                    ₹<?= number_format($price_per_day, 2); ?>
                                    <span class="text-muted fw-normal" style="font-size:13px;">/ <?= lang_text('lbl_day', 'day'); ?></span>
                                </h4>
                            </div>
                        </div>
                    </div>

                    <!-- RENTAL DETAILS -->
                    <div class="card card-custom p-4 mb-4">
                        <h5 class="fw-bold mb-3 text-success"><?= __('sec_rental_details'); ?></h5>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-muted" style="font-size:12px;"><?= __('lbl_start_date'); ?></label>
                                <input type="date" class="form-control shadow-none" id="start_date" name="start_date" min="<?= date('Y-m-d'); ?>" required value="<?= htmlspecialchars($_POST['start_date'] ?? date('Y-m-d')); ?>">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label text-muted" style="font-size:12px;"><?= __('lbl_end_date'); ?></label>
                                <input type="date" class="form-control shadow-none" id="end_date" name="end_date" min="<?= date('Y-m-d'); ?>" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label text-muted" style="font-size:12px;"><?= __('lbl_quantity'); ?></label>
                                <select class="form-select shadow-none" id="quantity" name="quantity">
                                    <?php for ($qty = 1; $qty <= $total_quantity; $qty++): ?>
                                        <option value="<?= $qty; ?>"><?= $qty; ?> <?= $qty === 1 ? lang_text('lbl_unit', 'Unit') : lang_text('lbl_units', 'Units'); ?></option>
                                    <?php endfor; ?>
                                </select>
                                <small class="text-muted">Available quantity: <?= $total_quantity; ?></small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <label class="form-label text-muted" style="font-size:12px;"><?= __('lbl_total_days'); ?></label>
                                <input type="text" class="form-control bg-light fw-semibold shadow-none" id="display_total_days_input" value="1 <?= lang_text('lbl_day', 'Day'); ?>" readonly>
                            </div>
                        </div>

                        <div id="duration_feedback" class="small mt-2 text-success">
                            <i class="fa-regular fa-circle-check me-1"></i>
                            <?= lang_text('lbl_total_rental_duration', 'Total Rental Duration'); ?>:
                            <strong id="display_total_days_text">1 <?= lang_text('lbl_day', 'Day'); ?></strong>
                            (<?= lang_text('lbl_min_required', 'Minimum required'); ?>: <strong><?= $min_booking_days; ?> <?= lang_text('lbl_days', 'Days'); ?></strong>,
                            <?= lang_text('lbl_max_allowed', 'Maximum allowed'); ?>: <strong><?= $max_booking_days; ?> <?= lang_text('lbl_days', 'Days'); ?></strong>)
                        </div>
                    </div>

                    <!-- DELIVERY ADDRESS -->
                    <div class="card card-custom p-4 mb-4">
                        <h5 class="fw-bold mb-3 text-success"><?= __('sec_delivery_address'); ?></h5>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="use_registered_address" name="use_registered_address" checked>
                            <label class="form-check-label fw-semibold" for="use_registered_address" style="font-size:14px;">
                                <?= __('lbl_use_reg_address'); ?>
                            </label>
                        </div>

                        <div id="registered_address_display">
                            <label class="form-label text-muted" style="font-size:12px;"><?= __('lbl_full_address'); ?></label>
                            <input type="text" class="form-control bg-light" value="<?= !empty($renter_user['address']) ? htmlspecialchars($renter_user['address']) : 'Registered address not set in profile'; ?>" readonly>
                        </div>

                        <div id="manual_address_wrapper" style="display:none;">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted" style="font-size:12px;"><?= lang_text('lbl_state', 'State'); ?></label>
                                    <input type="text" class="form-control" name="address_state" placeholder="Karnataka">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted" style="font-size:12px;"><?= lang_text('lbl_district', 'District'); ?></label>
                                    <input type="text" class="form-control" name="address_district" placeholder="Bengaluru Rural">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted" style="font-size:12px;"><?= lang_text('lbl_area_taluk', 'Area / Taluk'); ?></label>
                                    <input type="text" class="form-control" name="address_taluk" placeholder="Devanahalli">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted" style="font-size:12px;"><?= lang_text('lbl_pin_code', 'PIN Code'); ?></label>
                                    <input type="text" class="form-control" name="address_pincode" maxlength="6" placeholder="562110">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted" style="font-size:12px;"><?= lang_text('lbl_full_address', 'Full Address'); ?></label>
                                <textarea class="form-control" name="address_full" rows="2" placeholder="Door No, Street name, Landmark"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- IDENTITY VERIFICATION -->
                    <div class="card card-custom p-4 mb-4">
                        <h5 class="fw-bold mb-3 text-success"><?= __('sec_identity_verification'); ?></h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted" style="font-size:12px;">
                                    <?= __('lbl_gov_id'); ?> <span class="text-danger fw-bold" title="Required">*</span>
                                </label>
                                <div class="upload-box" onclick="document.getElementById('id_proof_doc').click()">
                                    <i class="fa-solid fa-cloud-arrow-up text-success fa-2x mb-1"></i>
                                    <p class="mb-0 fw-semibold" style="font-size:13px;"><?= __('lbl_click_upload'); ?></p>
                                    <small class="text-muted" style="font-size:11px;"><?= __('lbl_file_specs'); ?></small>
                                    <input type="file" id="id_proof_doc" name="id_proof_doc" class="d-none" accept=".jpg,.jpeg,.png,.pdf" required>
                                    <div id="file_name_display" class="text-success small mt-1 fw-bold"></div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted" style="font-size:12px;">
                                    <?= __('lbl_id_number'); ?> <span class="text-danger fw-bold" title="Required">*</span>
                                </label>
                                <input type="text" class="form-control" name="id_number" required value="<?= htmlspecialchars($_POST['id_number'] ?? ''); ?>">

                                <label class="form-label text-muted mt-3" style="font-size:12px;">
                                    <?= __('lbl_phone_number'); ?> <span class="text-danger fw-bold" title="Required">*</span>
                                </label>
                                <input type="text" class="form-control" name="phone_number" required value="<?= htmlspecialchars($_POST['phone_number'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>

                    <!-- PAYMENT INFORMATION -->
                    <div class="card card-custom p-4 mb-4">
                        <h5 class="fw-bold mb-3 text-success"><?= __('sec_payment_info'); ?></h5>

                        <div class="alert alert-info py-2">
                            <i class="fa-solid fa-circle-info me-1"></i>
                            <strong><?= lang_text('msg_cod_only', 'Only cash / COD payment is available.'); ?></strong>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="payment-box h-100">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fa-solid fa-wallet text-success fa-lg me-2"></i>
                                        <span class="fw-bold"><?= lang_text('lbl_advance_payment', 'Advance Payment'); ?></span>
                                    </div>
                                    <p class="text-muted mb-1" style="font-size:12px;"><?= lang_text('lbl_advance_desc', 'Security deposit specified by lender'); ?></p>
                                    <h5 class="text-success fw-bold">₹<span id="payment_sec_dep_val"><?= number_format($security_deposit, 2); ?></span></h5>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="payment-box h-100">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fa-solid fa-money-bill-transfer text-primary fa-lg me-2"></i>
                                        <span class="fw-bold"><?= lang_text('lbl_remaining_payment', 'Remaining Payment'); ?></span>
                                    </div>
                                    <p class="text-muted mb-1" style="font-size:12px;"><?= lang_text('lbl_remaining_desc', 'Total rent minus advance/security deposit'); ?></p>
                                    <h5 class="text-primary fw-bold">₹<span id="payment_remaining_val">0.00</span></h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TERMS -->
                    <div class="form-check mb-4 p-3 border rounded bg-light">
                        <input class="form-check-input"
                               type="checkbox"
                               id="terms"
                               name="terms"
                               value="1"
                               required>
                        <label class="form-check-label" for="terms">
                            I have read and agree to the
                            <a href="terms_privacy.php?lang=<?= urlencode($_SESSION['lang'] ?? 'en'); ?>&from=rent_now&equipment_id=<?= intval($equipment_id); ?>"
                               target="_blank"
                               class="text-success fw-semibold text-decoration-none">
                                <?= lang_text('lbl_terms_conditions', 'Terms and Conditions'); ?>
                            </a>
                            <span class="text-danger fw-bold" title="Required">*</span>
                        </label>
                        <div class="small text-muted mt-1 ms-4">
                            <?= __('lbl_agree_terms'); ?>
                        </div>
                    </div>

                </div>

                <!-- RIGHT COLUMN - ORDER SUMMARY -->
                <div class="col-lg-4">
                    <div class="card card-custom p-4 sticky-top" style="top:90px;">
                        <h5 class="fw-bold mb-3 text-dark border-bottom pb-2"><?= lang_text('sec_order_summary', 'Order Summary'); ?></h5>

                        <ul class="list-unstyled mb-3" style="font-size:14px;">
                            <li class="d-flex justify-content-between mb-2">
                                <span class="text-muted"><?= lang_text('lbl_price_per_day', 'Price Per Day'); ?></span>
                                <span class="fw-semibold">₹<?= number_format($price_per_day, 2); ?></span>
                            </li>
                            <li class="d-flex justify-content-between mb-2">
                                <span class="text-muted"><?= lang_text('lbl_total_days', 'Total Days'); ?></span>
                                <span class="fw-semibold" id="summary_rental_days">1 <?= lang_text('lbl_day', 'Day'); ?></span>
                            </li>
                            <li class="d-flex justify-content-between mb-2">
                                <span class="text-muted"><?= lang_text('lbl_quantity', 'Quantity'); ?></span>
                                <span class="fw-semibold" id="summary_quantity">1 <?= lang_text('lbl_unit', 'Unit'); ?></span>
                            </li>
                            <hr class="my-2">
                            <li class="d-flex justify-content-between mb-2">
                                <span class="fw-bold"><?= lang_text('lbl_total_rent', 'Total Rent'); ?></span>
                                <span class="fw-bold text-success">₹<span id="summary_total_rent">0.00</span></span>
                            </li>
                            <li class="d-flex justify-content-between mb-2 text-secondary" style="font-size:13px;">
                                <span><?= lang_text('lbl_advance_deposit', 'Advance / Security Deposit'); ?></span>
                                <span class="fw-semibold">₹<span id="summary_advance"><?= number_format($security_deposit, 2); ?></span></span>
                            </li>
                            <li class="d-flex justify-content-between mb-3 bg-light p-2 rounded">
                                <span class="fw-bold"><?= lang_text('lbl_remaining_cod', 'Remaining COD'); ?></span>
                                <span class="fw-bold text-primary">₹<span id="summary_remaining">0.00</span></span>
                            </li>
                        </ul>

                        <div class="text-center text-muted mb-3" style="font-size:12px;">
                            <i class="fa-solid fa-lock me-1"></i>
                            <?= lang_text('msg_not_charged_now', "You won't be charged now"); ?>
                        </div>

                        <button type="submit" id="submitBtn" class="btn btn-agro w-100 mb-2 d-flex align-items-center justify-content-center gap-2" <?= !empty($success_msg) ? 'disabled' : ''; ?>>
                            <span><?= !empty($success_msg) ? 'Request Submitted' : lang_text('btn_confirm_booking', 'Confirm Booking'); ?></span>
                            <i class="fa-solid <?= !empty($success_msg) ? 'fa-circle-check' : 'fa-arrow-right'; ?>"></i>
                        </button>

                        <a href="categories.php" class="btn btn-outline-secondary w-100" style="font-size:13px;">
                            <?= lang_text('btn_cancel', 'Cancel'); ?>
                        </a>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>

<!-- =====================================================
     JAVASCRIPT
     ===================================================== -->
<script>
const pricePerDay = Number(<?php echo json_encode($price_per_day); ?>);
const securityDeposit = Number(<?php echo json_encode($security_deposit); ?>);
const minBookingDays = Number(<?php echo json_encode($min_booking_days); ?>);
const maxBookingDays = Number(<?php echo json_encode($max_booking_days); ?>);
const totalQuantity = Number(<?php echo json_encode($total_quantity); ?>);

const langLabels = {
    day: <?php echo json_encode(lang_text('lbl_day', 'Day')); ?>,
    days: <?php echo json_encode(lang_text('lbl_days', 'Days')); ?>,
    unit: <?php echo json_encode(lang_text('lbl_unit', 'Unit')); ?>,
    units: <?php echo json_encode(lang_text('lbl_units', 'Units')); ?>,
    totalDuration: <?php echo json_encode(lang_text('lbl_total_rental_duration', 'Total Rental Duration')); ?>,
    minReq: <?php echo json_encode(lang_text('lbl_min_required', 'Minimum required')); ?>,
    maxAllow: <?php echo json_encode(lang_text('lbl_max_allowed', 'Maximum allowed')); ?>
};

function formatCurrency(value) {
    return (Number(value) || 0).toLocaleString('en-IN', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

function parseLocalDate(value) {
    if (!value) return null;
    const parts = value.split('-').map(Number);
    if (parts.length !== 3 || parts.some(Number.isNaN)) return null;

    const date = new Date(parts[0], parts[1] - 1, parts[2]);
    return Number.isNaN(date.getTime()) ? null : date;
}

function formatDate(date) {
    return date.getFullYear() + '-' +
        String(date.getMonth() + 1).padStart(2, '0') + '-' +
        String(date.getDate()).padStart(2, '0');
}

function getRentalDays(startValue, endValue) {
    const start = parseLocalDate(startValue);
    const end = parseLocalDate(endValue);
    if (!start || !end || end < start) return 0;
    return Math.round((end - start) / (24 * 60 * 60 * 1000)) + 1;
}

function updateDateLimits() {
    const startInput = document.getElementById('start_date');
    const endInput = document.getElementById('end_date');
    if (!startInput || !endInput || !startInput.value) return;

    const start = parseLocalDate(startInput.value);
    if (!start) return;

    const minimumEnd = new Date(start);
    minimumEnd.setDate(minimumEnd.getDate() + minBookingDays - 1);

    const maximumEnd = new Date(start);
    maximumEnd.setDate(maximumEnd.getDate() + maxBookingDays - 1);

    endInput.min = formatDate(minimumEnd);
    endInput.max = formatDate(maximumEnd);

    if (!endInput.value || endInput.value < endInput.min || endInput.value > endInput.max) {
        endInput.value = endInput.min;
    }
}

function calculateSummary() {
    const startInput = document.getElementById('start_date');
    const endInput = document.getElementById('end_date');
    const quantityInput = document.getElementById('quantity');

    const displayTotalDays = document.getElementById('display_total_days_input');
    const displayTotalDaysText = document.getElementById('display_total_days_text');
    const summaryRentalDays = document.getElementById('summary_rental_days');
    const summaryQuantity = document.getElementById('summary_quantity');

    const summaryTotalRent = document.getElementById('summary_total_rent');
    const summaryAdvance = document.getElementById('summary_advance');
    const summaryRemaining = document.getElementById('summary_remaining');

    const paymentSecurityDeposit = document.getElementById('payment_sec_dep_val');
    const paymentRemaining = document.getElementById('payment_remaining_val');

    const feedback = document.getElementById('duration_feedback');
    const submitButton = document.getElementById('submitBtn');

    if (!startInput || !endInput || !quantityInput) return;

    const totalDays = getRentalDays(startInput.value, endInput.value);
    let quantity = parseInt(quantityInput.value, 10);
    if (!Number.isFinite(quantity) || quantity < 1) {
        quantity = 1;
        quantityInput.value = '1';
    }

    const dayText = totalDays > 0 ? `${totalDays} ${totalDays === 1 ? langLabels.day : langLabels.days}` : 'Select dates';
    const quantityText = `${quantity} ${quantity === 1 ? langLabels.unit : langLabels.units}`;

    if (displayTotalDays) displayTotalDays.value = dayText;
    if (displayTotalDaysText) displayTotalDaysText.innerText = dayText;
    if (summaryRentalDays) summaryRentalDays.innerText = dayText;
    if (summaryQuantity) summaryQuantity.innerText = quantityText;

    if (totalDays <= 0) {
        if (summaryTotalRent) summaryTotalRent.innerText = '0.00';
        if (summaryAdvance) summaryAdvance.innerText = formatCurrency(securityDeposit);
        if (summaryRemaining) summaryRemaining.innerText = '0.00';
        if (paymentSecurityDeposit) paymentSecurityDeposit.innerText = formatCurrency(securityDeposit);
        if (paymentRemaining) paymentRemaining.innerText = '0.00';

        if (feedback) {
            feedback.className = 'small mt-2 text-danger';
            feedback.innerHTML = '<i class="fa-solid fa-circle-exclamation me-1"></i>Please select valid rental dates.';
        }
        if (submitButton) submitButton.disabled = true;
        return;
    }

    const validDuration = totalDays >= minBookingDays && totalDays <= maxBookingDays;

    if (feedback) {
        if (totalDays < minBookingDays) {
            feedback.className = 'small mt-2 text-danger';
            feedback.innerHTML = `<i class="fa-solid fa-circle-exclamation me-1"></i>Rental duration is less than the minimum required ${minBookingDays} ${langLabels.days}.`;
        } else if (totalDays > maxBookingDays) {
            feedback.className = 'small mt-2 text-danger';
            feedback.innerHTML = `<i class="fa-solid fa-circle-exclamation me-1"></i>Rental duration cannot exceed ${maxBookingDays} ${langLabels.days}.`;
        } else {
            feedback.className = 'small mt-2 text-success';
            feedback.innerHTML = `<i class="fa-regular fa-circle-check me-1"></i>${langLabels.totalDuration}: <strong>${dayText}</strong> (${langLabels.minReq}: <strong>${minBookingDays} ${langLabels.days}</strong>, ${langLabels.maxAllow}: <strong>${maxBookingDays} ${langLabels.days}</strong>)`;
        }
    }

    if (submitButton) submitButton.disabled = !validDuration;

    const totalRent = pricePerDay * totalDays * quantity;
    const advancePayment = Math.max(0, securityDeposit);
    const remainingPayment = Math.max(0, totalRent - advancePayment);

    if (summaryTotalRent) summaryTotalRent.innerText = formatCurrency(totalRent);
    if (summaryAdvance) summaryAdvance.innerText = formatCurrency(advancePayment);
    if (summaryRemaining) summaryRemaining.innerText = formatCurrency(remainingPayment);
    if (paymentSecurityDeposit) paymentSecurityDeposit.innerText = formatCurrency(advancePayment);
    if (paymentRemaining) paymentRemaining.innerText = formatCurrency(remainingPayment);
}

function toggleAddressFields() {
    const checkbox = document.getElementById('use_registered_address');
    const registered = document.getElementById('registered_address_display');
    const manual = document.getElementById('manual_address_wrapper');

    if (!checkbox || !registered || !manual) return;
    registered.style.display = checkbox.checked ? 'block' : 'none';
    manual.style.display = checkbox.checked ? 'none' : 'block';
}

document.addEventListener('DOMContentLoaded', function() {
    const startInput = document.getElementById('start_date');
    const endInput = document.getElementById('end_date');
    const quantityInput = document.getElementById('quantity');
    const addressCheckbox = document.getElementById('use_registered_address');
    const idProofInput = document.getElementById('id_proof_doc');

    if (addressCheckbox) {
        addressCheckbox.addEventListener('change', toggleAddressFields);
        toggleAddressFields();
    }

    if (startInput) {
        startInput.addEventListener('change', function() { updateDateLimits(); calculateSummary(); });
        startInput.addEventListener('input', function() { updateDateLimits(); calculateSummary(); });
    }

    if (endInput) {
        endInput.addEventListener('change', calculateSummary);
        endInput.addEventListener('input', calculateSummary);
    }

    if (quantityInput) {
        quantityInput.addEventListener('change', calculateSummary);
        quantityInput.addEventListener('input', calculateSummary);
    }

    if (idProofInput) {
        idProofInput.addEventListener('change', function() {
            const display = document.getElementById('file_name_display');
            if (!display) return;
            display.innerText = this.files && this.files.length ? 'Selected: ' + this.files[0].name : '';
        });
    }

    if (startInput && startInput.value) {
        updateDateLimits();
    }

    calculateSummary();

    const bookingForm = document.getElementById('bookingForm');
    const termsCheckbox = document.getElementById('terms');

    if (bookingForm && termsCheckbox) {
        bookingForm.addEventListener('submit', function(event) {
            if (!termsCheckbox.checked) {
                event.preventDefault();
                termsCheckbox.focus();
                alert('Please read and agree to the Terms and Conditions before confirming the booking.');
                return false;
            }

            const submitButton = document.getElementById('submitBtn');
            if (submitButton) {
                submitButton.disabled = true;
                const buttonText = submitButton.querySelector('span');
                if (buttonText) {
                    buttonText.innerText = 'Submitting...';
                }
            }
        });
    }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>