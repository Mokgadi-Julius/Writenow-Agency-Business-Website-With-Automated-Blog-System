<?php
session_start();
require_once 'config.php';
header('Content-Type: application/json');

try {
    // Validate input
    if (empty($_POST['fullName']) || empty($_POST['email'])) {
        throw new Exception('Required fields are missing');
    }

    // Sanitize inputs using htmlspecialchars for extra safety
    $fullName = htmlspecialchars(strip_tags($_POST['fullName']));
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(strip_tags($_POST['phone'] ?? ''));
    $companySize = htmlspecialchars(strip_tags($_POST['companySize']));
    $serviceInterest = htmlspecialchars(strip_tags($_POST['serviceInterest']));
    $source = 'Black Friday Popup';

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email address');
    }

    // Begin transaction
    $pdo->beginTransaction();

    // Get active promotion
    $stmt = $pdo->prepare("
        SELECT promotion_id, discount_amount 
        FROM promotions 
        WHERE name = 'Black Friday 2024' 
        AND is_active = true 
        AND CURDATE() BETWEEN start_date AND end_date
        LIMIT 1
    ");
    $stmt->execute();
    $promotion = $stmt->fetch();

    if (!$promotion) {
        // Insert new promotion if none exists
        $stmt = $pdo->prepare("
            INSERT INTO promotions (
                name, 
                description, 
                discount_amount, 
                start_date, 
                end_date, 
                is_active
            ) VALUES (
                'Black Friday 2024',
                'Black Friday Special Offers - Up to 50% off all services',
                50.00,
                '2024-11-20',
                '2024-11-27',
                true
            )
        ");
        $stmt->execute();
        $promotionId = $pdo->lastInsertId();
        $discountAmount = 50.00;
    } else {
        $promotionId = $promotion['promotion_id'];
        $discountAmount = $promotion['discount_amount'];
    }

    // Check for existing lead with same email
    $stmt = $pdo->prepare("
        SELECT lead_id 
        FROM promotion_leads 
        WHERE email = ? 
        AND promotion_id = ?
    ");
    $stmt->execute([$email, $promotionId]);
    if ($stmt->fetch()) {
        throw new Exception('You have already claimed this offer');
    }

    // Insert lead
    $stmt = $pdo->prepare("
        INSERT INTO promotion_leads (
            promotion_id,
            full_name,
            email,
            phone,
            company_size,
            service_interest,
            source,
            status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, 'new')
    ");
    
    $stmt->execute([
        $promotionId,
        $fullName,
        $email,
        $phone,
        $companySize,
        $serviceInterest,
        $source
    ]);
    
    $leadId = $pdo->lastInsertId();

    // Insert service interest
    $stmt = $pdo->prepare("
        INSERT INTO service_interests (
            lead_id,
            service_name
        ) VALUES (?, ?)
    ");
    $stmt->execute([$leadId, $serviceInterest]);

    // Initialize conversion tracking
    $stmt = $pdo->prepare("
        INSERT INTO promotion_conversions (
            lead_id,
            promotion_id,
            services_purchased
        ) VALUES (?, ?, ?)
    ");
    $stmt->execute([
        $leadId,
        $promotionId,
        $serviceInterest
    ]);

    // Commit transaction
    $pdo->commit();

    // Get discount based on service
    $serviceDiscounts = [
        'web' => '30%',
        'business' => '40%',
        'creative' => '35%',
        'ai' => '50%'
    ];
    $discountText = $serviceDiscounts[$serviceInterest] ?? 'UP TO 50%';

    // Send confirmation email
    $to = $email;
    $subject = "Your WriteNow Agency Black Friday Discount Code";
    
    $message = "
    <html>
    <head>
        <title>Your Exclusive Discount</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #b1160b; color: white; padding: 20px; text-align: center; }
            .discount-code { background-color: #f8f8f8; padding: 15px; text-align: center; margin: 20px 0; font-size: 24px; }
            .button { background-color: #b1160b; color: white; padding: 12px 25px; text-decoration: none; display: inline-block; border-radius: 5px; }
            .footer { margin-top: 20px; font-size: 12px; color: #666; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>Thank you, $fullName!</h2>
            </div>
            
            <p>Congratulations on claiming your exclusive Black Friday discount of $discountText!</p>
            
            <div class='discount-code'>
                <strong>BF2024SPECIAL</strong>
            </div>
            
            <p>Your selected service: $serviceInterest</p>
            
            <h3>Available Discounts:</h3>
            <ul>
                <li>30% Off Web Development</li>
                <li>40% Off Business Solutions</li>
                <li>35% Off Creative Services</li>
                <li>50% Off AI Implementation</li>
            </ul>
            
            <p>This offer is valid until November 27, 2024.</p>
            
            <p>
                <a href='https://writenowagency.com/contact.php' class='button'>Contact Us Now</a>
            </p>
            
            <div class='footer'>
                <p>Terms and conditions apply. Limited time offer.</p>
                <p>WriteNow Agency<br>
                Email: info@writenowagency.com<br>
                Tel: +27 11 083 9898 (ZA) | +1 310 598 3399 (US)</p>
            </div>
        </div>
    </body>
    </html>";

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= 'From: WriteNow Agency <info@writenowagency.com>' . "\r\n";
    $headers .= 'Reply-To: info@writenowagency.com' . "\r\n";
    
    mail($to, $subject, $message, $headers);

    // Set session
    $_SESSION['promotionSubmitted'] = true;

    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'Thank you! Your discount code has been sent to your email.',
        'leadId' => $leadId,
        'discount' => $discountText
    ]);

} catch (Exception $e) {
    // Rollback transaction if active
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Log error with details
    error_log("Promotion submission error: " . $e->getMessage() . "\nPost data: " . print_r($_POST, true));

    // Return error response
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>